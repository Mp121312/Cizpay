
<?php

namespace App\Services;

use App\Models\MerchantGmailConnection;
use App\Models\MerchantMobileDevice;
use App\Models\MerchantMobileNotification;
use App\Models\User;
use Carbon\Carbon;
use DateTimeZone;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class GmailMailboxReader
{
    private const GMAIL_API = 'https://gmail.googleapis.com/gmail/v1/users/me';

    private const SYNC_COOLDOWN_SECONDS = 15;
    private const SYNC_LOCK_SECONDS = 1200;

    private const MAX_MESSAGES = 300;
    private const PAGE_SIZE = 100;
    private const MAX_PAGES = 3;
    private const BATCH_SIZE = 5;

    private const CONNECT_TIMEOUT = 5;
    private const TOKEN_TIMEOUT = 12;
    private const LIST_TIMEOUT = 12;
    private const MESSAGE_TIMEOUT = 15;

    public function sync(User $user, MerchantMobileDevice $device): array
    {
        $startedAt = microtime(true);

        $lock = Cache::lock(
            'paybridge-gmail-sync:'.$user->id.':'.$device->id,
            self::SYNC_LOCK_SECONDS
        );

        if (! $lock->get()) {
            return $this->skipped(
                'in_progress',
                self::SYNC_COOLDOWN_SECONDS,
                'A Gmail sync is already in progress.'
            );
        }

        try {
            $result = $this->syncMailbox($user, $device);

            $result['duration_ms'] = (int) round(
                (microtime(true) - $startedAt) * 1000
            );

            return $result;
        } finally {
            $lock->release();
        }
    }

    private function syncMailbox(
        User $user,
        MerchantMobileDevice $device
    ): array {
        $connection = MerchantGmailConnection::query()
            ->where('user_id', $user->id)
            ->where('device_id', $device->id)
            ->first();

        if (! $connection) {
            throw new RuntimeException(
                'Connect Gmail before syncing the mailbox.'
            );
        }

        if ($connection->last_synced_at) {
            $nextSyncAt = $connection->last_synced_at
                ->copy()
                ->addSeconds(self::SYNC_COOLDOWN_SECONDS);

            $now = now();

            if ($nextSyncAt->gt($now)) {
                return $this->skipped(
                    'cooldown',
                    max(1, $nextSyncAt->getTimestamp() - $now->getTimestamp()),
                    'A recent Gmail sync already completed.'
                );
            }
        }

        $storageTimezone = $this->storageTimezone();

        $accessToken = $this->refreshAccessToken($connection);

        $listedIds = $this->listMessageIds($accessToken);

        $messageIds = $this->excludePreviouslyProcessed(
            $listedIds,
            $user,
            $device
        );

        $result = $this->emptyResult();

        foreach (array_chunk($messageIds, self::BATCH_SIZE) as $batch) {
            $result['messages_checked'] += count($batch);

            try {
                $responses = Http::pool(
                    function (Pool $pool) use ($batch, $accessToken) {
                        $requests = [];

                        foreach ($batch as $id) {
                            $requests[] = $pool
                                ->as('message_'.$id)
                                ->withToken($accessToken)
                                ->acceptJson()
                                ->connectTimeout(self::CONNECT_TIMEOUT)
                                ->timeout(self::MESSAGE_TIMEOUT)
                                ->get(
                                    self::GMAIL_API.'/messages/'.rawurlencode($id),
                                    ['format' => 'full']
                                );
                        }

                        return $requests;
                    }
                );
            } catch (Throwable $error) {
                $result['messages_failed'] += count($batch);
                continue;
            }

            foreach ($batch as $messageId) {
                $response = $responses['message_'.$messageId] ?? null;

                if (! $response instanceof Response || ! $response->successful()) {
                    $result['messages_failed']++;
                    continue;
                }

                try {
                    $message = $response->json();

                    if (
                        ! is_array($message)
                        || ! is_array($message['payload'] ?? null)
                    ) {
                        $result['messages_failed']++;
                        continue;
                    }

                    $status = $this->processMessage(
                        $messageId,
                        $message,
                        $user,
                        $device,
                        $storageTimezone
                    );

                    if ($status === 'parse_rejected') {
                        $result['parse_rejected']++;
                    } elseif ($status === null) {
                        $result['messages_skipped']++;
                    } else {
                        $result['payment_matches_saved']++;

                        if (in_array(
                            $status,
                            ['auto_verified', 'already_verified'],
                            true
                        )) {
                            $result['auto_verified']++;
                        } else {
                            $result['review_items']++;
                        }
                    }
                } catch (Throwable $error) {
                    $result['messages_failed']++;
                }
            }
        }

        if (
            $result['messages_checked'] > 0
            && $result['messages_failed'] === $result['messages_checked']
        ) {
            throw new RuntimeException(
                'Gmail messages could not be processed. Please try again.'
            );
        }

        $connection->forceFill([
            'last_synced_at' => now(),
        ])->save();

        return $result;
    }

    private function emptyResult(): array
    {
        return [
            'messages_checked' => 0,
            'payment_matches_saved' => 0,
            'auto_verified' => 0,
            'review_items' => 0,
            'parse_rejected' => 0,
            'messages_failed' => 0,
            'messages_skipped' => 0,
        ];
    }

    private function skipped(
        string $reason,
        int $retryAfter,
        string $message
    ): array {
        return $this->emptyResult() + [
            'skipped' => true,
            'skip_reason' => $reason,
            'retry_after_seconds' => $retryAfter,
            'message' => $message,
        ];
    }

    private function storageTimezone(): ?DateTimeZone
    {
        $value = trim((string) config('gmail.order_storage_timezone', ''));

        if ($value === '') {
            return null;
        }

        try {
            return new DateTimeZone($value);
        } catch (Throwable $error) {
            throw new RuntimeException(
                'The Gmail order storage timezone is invalid.',
                0,
                $error
            );
        }
    }

    private function refreshAccessToken(
        MerchantGmailConnection $connection
    ): string {
        $clientId = (string) config('gmail.client_id');
        $clientSecret = (string) config('gmail.client_secret');

        if ($clientId === '' || $clientSecret === '') {
            throw new RuntimeException(
                'Gmail OAuth client is not configured on the Grow97 server.'
            );
        }

        try {
            $response = Http::asForm()
                ->connectTimeout(self::CONNECT_TIMEOUT)
                ->timeout(self::TOKEN_TIMEOUT)
                ->post('https://oauth2.googleapis.com/token', [
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'refresh_token' => $connection->refresh_token,
                    'grant_type' => 'refresh_token',
                ]);
        } catch (Throwable $error) {
            throw new RuntimeException(
                'Could not reach Google token service. Please try again.',
                0,
                $error
            );
        }

        $token = $response->json('access_token');

        if (! $response->successful() || ! is_string($token) || $token === '') {
            throw new RuntimeException(
                'Google could not refresh Gmail access. Reconnect Gmail from PayBridge.'
            );
        }

        return $token;
    }

    private function listMessageIds(string $accessToken): array
    {
        $query = 'newer_than:2d {UPI credit credited received deposit deposited "credit transaction alert" "account credited" "amount credited" "credit alert" "payment received" "amount received" "money received" "funds received" "transaction successful" "payment successful" "you received" "settlement received"}';

        $ids = [];
        $pageToken = null;

        for ($page = 0; $page < self::MAX_PAGES; $page++) {
            $params = [
                'q' => $query,
                'maxResults' => self::PAGE_SIZE,
                'includeSpamTrash' => false,
            ];

            if ($pageToken !== null) {
                $params['pageToken'] = $pageToken;
            }

            try {
                $response = Http::withToken($accessToken)
                    ->acceptJson()
                    ->connectTimeout(self::CONNECT_TIMEOUT)
                    ->timeout(self::LIST_TIMEOUT)
                    ->get(self::GMAIL_API.'/messages', $params);
            } catch (Throwable $error) {
                throw new RuntimeException(
                    'Could not reach Gmail message search. Please try again.',
                    0,
                    $error
                );
            }

            if (! $response->successful()) {
                if (in_array($response->status(), [401, 403], true)) {
                    throw new RuntimeException(
                        'Google denied Gmail access. Reconnect Gmail from PayBridge.'
                    );
                }

                throw new RuntimeException(
                    'Gmail message search failed (HTTP '.$response->status().'). Please try again.'
                );
            }

            $list = $response->json();

            if (
                ! is_array($list)
                || ! is_array($list['messages'] ?? [])
            ) {
                throw new RuntimeException(
                    'Gmail message search returned an invalid response.'
                );
            }

            foreach (($list['messages'] ?? []) as $item) {
                $id = is_array($item) ? ($item['id'] ?? null) : null;

                if (is_string($id) && $id !== '') {
                    $ids[] = $id;
                }
            }

            $pageToken = $list['nextPageToken'] ?? null;

            if (! is_string($pageToken) || $pageToken === '') {
                break;
            }
        }

        return array_slice(
            array_values(array_unique($ids)),
            0,
            self::MAX_MESSAGES
        );
    }

    private function excludePreviouslyProcessed(
        array $ids,
        User $user,
        MerchantMobileDevice $device
    ): array {
        if ($ids === []) {
            return [];
        }

        $eventIds = array_map(
            fn (string $id) => $this->eventId($user, $id),
            $ids
        );

        $rows = MerchantMobileNotification::query()
            ->where('user_id', $user->id)
            ->where('device_id', $device->id)
            ->whereIn('event_id', $eventIds)
            ->get(['event_id', 'match_status', 'received_at'])
            ->keyBy('event_id');

        $recheckAfter = now()->subMinutes(
            max(
                35,
                (int) config('gmail.match_window_minutes_before', 30) + 5
            )
        );

        return array_values(array_filter(
            $ids,
            function (string $id) use ($rows, $user, $recheckAfter): bool {
                $row = $rows->get($this->eventId($user, $id));

                if (! $row) {
                    return true;
                }

                if (in_array(
                    $row->match_status,
                    ['auto_verified', 'already_verified'],
                    true
                )) {
                    return false;
                }

                return ! $row->received_at
                    || Carbon::parse($row->received_at)
                        ->greaterThanOrEqualTo($recheckAfter);
            }
        ));
    }

    private function processMessage(
        string $messageId,
        array $message,
        User $user,
        MerchantMobileDevice $device,
        ?DateTimeZone $storageTimezone
    ): ?string {
        $payload = $message['payload'];

        $headers = $this->headers($payload['headers'] ?? []);

        $subject = trim($headers['subject'] ?? '');

        $body = $this->extractText($payload);

        $emailText = $subject.' '.$body;

        if ($body === '') {
            return 'parse_rejected';
        }

        $parsed = $this->parsePaymentEmail($emailText);

        if (isset($parsed['rejection'])) {
            return 'parse_rejected';
        }

        $eventId = $this->eventId($user, $messageId);

        $existing = MerchantMobileNotification::query()
            ->where('user_id', $user->id)
            ->where('device_id', $device->id)
            ->where('event_id', $eventId)
            ->first();

        if (
            $existing
            && in_array(
                $existing->match_status,
                ['auto_verified', 'already_verified'],
                true
            )
        ) {
            return null;
        }

        [$messageTime] = $this->messageDate(
            $message,
            $headers,
            $emailText
        );

        $receivedAt = $storageTimezone === null
            ? $messageTime
            : $messageTime->copy()->setTimezone($storageTimezone);

        $senderDomain = $this->senderDomain($headers['from'] ?? '');

        $trusted = $this->trustedAuthentication(
            $headers,
            $senderDomain
        );

        $serverAuto = (bool) config('gmail.auto_verify_enabled', false);

        $deviceAuto = (bool) $device->auto_verify_enabled;

        $minutesBefore = max(
            1,
            min(60, (int) config('gmail.match_window_minutes_before', 30))
        );

        $minutesAfter = max(
            0,
            min(10, (int) config('gmail.match_window_minutes_after', 2))
        );

        $gate = null;

        $match = [
            'status' => 'review_only',
        ];

        if (! $serverAuto) {
            $gate = 'server_auto_verify_disabled';

            $match['message'] =
                'Gmail auto-verification is disabled in server configuration.';
        } elseif (! $deviceAuto) {
            $gate = 'device_auto_verify_disabled';

            $match['message'] =
                'Safe Auto Verify is OFF for this paired device.';
        } elseif (! $trusted) {
            $gate = 'sender_authentication_not_aligned';

            $match['message'] =
                'Gmail did not confirm an authenticated sender domain aligned with the message From address.';
        } else {
            try {
                $match = app(OrderService::class)->autoVerifyFromBankEmail(
                    $user,
                    $parsed['reference'],
                    $parsed['amount'],
                    $receivedAt
                );
            } catch (Throwable $error) {
                throw $error;
            }
        }

        $status = $match['status'] ?? 'review_only';

        $normalized = 'Gmail bank-credit email INR '.$parsed['amount'];

        if ($parsed['reference'] !== null) {
            $normalized .= ' UPI UTR ending '.substr(
                $parsed['reference'],
                -4
            );
        }

        if ($senderDomain !== '') {
            $normalized .= ' sender-domain '.$senderDomain;
        }

        $normalized .= ' auth='.($trusted ? 'pass' : 'not_verified');

        $notification = $existing ?: new MerchantMobileNotification();

        $notification->forceFill([
            'user_id' => $user->id,
            'device_id' => $device->id,
            'event_id' => $eventId,
            'source_package' => 'gmail.api',
            'source_app' => 'Gmail API',
            'title' => mb_substr(
                $subject !== '' ? $subject : 'Payment email',
                0,
                300
            ),
            'body' => mb_substr($normalized, 0, 500),
            'received_at' => $receivedAt,
            'source_type' => 'gmail_full',
            'direction' => 'credit',
            'amount' => $parsed['amount'],
            'transaction_reference' => $parsed['reference'],
            'payer_name' => null,
            'match_status' => $status,
            'matched_order_no' => $match['order_id'] ?? null,
            'match_note' => $match['message']
                ?? 'Gmail payment email requires manual review.',
        ])->save();

        return $status;
    }

    private function messageDate(
        array $message,
        array $headers,
        string $body
    ): array {
        $dateHeader = null;

        if (! empty($headers['date'])) {
            try {
                $dateHeader = Carbon::parse($headers['date']);
            } catch (Throwable $ignored) {
                // Gmail internal timestamp is used as fallback.
            }
        }

        if (
            isset($message['internalDate'])
            && is_numeric($message['internalDate'])
            && (int) $message['internalDate'] > 0
        ) {
            $fallback = Carbon::createFromTimestampMs(
                (int) $message['internalDate'],
                'UTC'
            );

            $source = 'gmail_internal_date';
        } elseif ($dateHeader !== null) {
            $fallback = $dateHeader;
            $source = 'date_header';
        } else {
            throw new RuntimeException(
                'Gmail message timestamp is missing or invalid.'
            );
        }

        $bodyTimezone = $dateHeader?->getTimezone()
            ?? $fallback->getTimezone();

        $text = $this->normalizePaymentText($body);

        $patterns = [
            '/\b(\d{4}-\d{2}-\d{2})[T ]+(\d{2}:\d{2}(?::\d{2})?(?:Z|[+-]\d{2}:?\d{2})?)(?!\d)/i',
            '/\b(\d{1,2}[-\/ ]\d{1,2}[-\/ ]\d{2,4})\s*(?:at|,)?\s*(\d{1,2}:\d{2}(?::\d{2})?\s*(?:AM|PM)?)\b/i',
            '/\b(\d{1,2}\s+[A-Za-z]{3,9}\s+\d{4})\s*(?:at|,)?\s*(\d{1,2}:\d{2}(?::\d{2})?\s*(?:AM|PM))\b/i',
            '/\b(\d{1,2}\s+[A-Za-z]{3,9})\s*(?:at|,)?\s*(\d{1,2}:\d{2}(?::\d{2})?\s*(?:AM|PM))\b/i',
        ];

        $formats = [
            '!d-m-Y h:i A',
            '!d/m/Y h:i A',
            '!d F Y h:i A',
            '!d M Y h:i A',
            '!d-m-Y H:i',
            '!d/m/Y H:i',
            '!d F Y H:i',
            '!d M Y H:i',
            '!d-m-Y H:i:s',
            '!d/m/Y H:i:s',
            '!d F Y H:i:s',
            '!d M Y H:i:s',
        ];

        foreach ($patterns as $pattern) {
            if (! preg_match($pattern, $text, $match)) {
                continue;
            }

            $date = trim($match[1]);

            $time = strtoupper(trim($match[2]));

            if (preg_match('/^\d{1,2}\s+[A-Za-z]{3,9}$/', $date)) {
                $date .= ' '.$fallback
                    ->copy()
                    ->setTimezone($bodyTimezone)
                    ->format('Y');
            }

            $dateTime = $date.' '.$time;

            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                try {
                    return [
                        Carbon::parse($dateTime, $bodyTimezone),
                        'email_body',
                    ];
                } catch (Throwable $ignored) {
                    continue;
                }
            }

            foreach ($formats as $format) {
                try {
                    $parsed = Carbon::createFromFormat(
                        $format,
                        $dateTime,
                        $bodyTimezone
                    );

                    if ($parsed instanceof Carbon) {
                        return [$parsed, 'email_body'];
                    }
                } catch (Throwable $ignored) {
                    // Try the next supported date format.
                }
            }
        }

        return [$fallback, $source];
    }

    private function parsePaymentEmail(string $text): array
    {
        $text = $this->normalizePaymentText($text);

        $credentialText = preg_replace(
            '/\bnever share your card number,\s*cvv,\s*pin,\s*otp,\s*internet banking user id,\s*password or urn with anyone\b/iu',
            ' ',
            $text
        ) ?? $text;

        if (preg_match(
            '/\b(otp|one[- ]?time password|verification code|login code|passcode|password|pin|cvv|security code)\b|ओटीपी|पासवर्ड|पिन/iu',
            $credentialText
        )) {
            return [
                'rejection' => 'credential_or_security_content',
            ];
        }

        if (preg_match(
            '/\b(debited|debit|sent to|paid to|you paid|payment sent|money sent|transfer to|withdrawn|withdrawal|purchase|refund(?:ed)?|reversal|reversed|failed|declined|cancelled|canceled|unsuccessful)\b|राशि भेजी|भुगतान किया|विफल|असफल/iu',
            $text
        )) {
            return [
                'rejection' => 'debit_refund_or_failed_transaction',
            ];
        }

        if (! preg_match(
            '/\b(received|receive|credited|deposited|deposit|payment received|received a payment|money received|funds received|incoming credit|incoming payment|credited to|credit alert|credit transaction alert|account credit|account credited|amount credited|amount received|credited with|has been credited|added to your account|settlement received|payment settled|collection received)\b|जमा|प्राप्त|क्रेडिट|पैसे आए|खाते में जमा/iu',
            $text
        )) {
            return [
                'rejection' => 'incoming_credit_wording_missing',
            ];
        }

        if (! preg_match(
            '/(?:₹|\bINR\b|\bRs\.?)[\s\p{Zs}]*(?:[:：-]\s*)?([0-9][0-9,]*(?:\.[0-9]{1,2})?)/iu',
            $text,
            $amountMatch
        )) {
            return [
                'rejection' => 'currency_marked_amount_missing',
            ];
        }

        $amount = number_format(
            (float) str_replace(',', '', $amountMatch[1]),
            2,
            '.',
            ''
        );

        if ((float) $amount <= 0 || (float) $amount > 10000000) {
            return [
                'rejection' => 'amount_outside_valid_range',
            ];
        }

        $reference = null;

        if (preg_match(
            '/\bUPI\/(?:P2P|CR|CREDIT)\/(\d{12})\b/i',
            $text,
            $match
        )) {
            $reference = $match[1];
        } elseif (preg_match(
            '/\b(?:UTR|RRN|UPI\s*(?:Ref(?:erence)?|Txn(?:\s*ID)?)|Transaction\s*(?:ID|Ref(?:erence)?))\s*(?:No\.?|Number)?\s*[:#-]?\s*(\d{12})\b/i',
            $text,
            $match
        )) {
            $reference = $match[1];
        }

        return [
            'amount' => $amount,
            'reference' => $reference,
        ];
    }

    private function trustedAuthentication(
        array $headers,
        string $senderDomain
    ): bool {
        $senderDomain = strtolower(
            trim($senderDomain, ". \t\n\r\0\x0B")
        );

        $auth = strtolower(
            $headers['authentication-results'] ?? ''
        );

        if (
            $senderDomain === ''
            || preg_match('/^\s*mx\.google\.com\s*;/i', $auth) !== 1
        ) {
            return false;
        }

        $patterns = [
            '/\bdkim=pass\b[^;]*\bheader\.(?:d|i)=@?([a-z0-9.-]+)/i',
            '/\bspf=pass\b[^;]*\bsmtp\.mailfrom=(?:[^@; ]+@)?([a-z0-9.-]+)/i',
            '/\bdmarc=pass\b[^;]*\bheader\.from=([a-z0-9.-]+)/i',
        ];

        foreach ($patterns as $pattern) {
            if (! preg_match($pattern, $auth, $match)) {
                continue;
            }

            $domain = strtolower(rtrim($match[1], '.'));

            if (
                $domain !== ''
                && (
                    $domain === $senderDomain
                    || str_ends_with($domain, '.'.$senderDomain)
                    || str_ends_with($senderDomain, '.'.$domain)
                )
            ) {
                return true;
            }
        }

        return false;
    }

    private function headers(array $headers): array
    {
        $result = [];

        foreach ($headers as $header) {
            if (! is_array($header)) {
                continue;
            }

            $name = strtolower(
                (string) ($header['name'] ?? '')
            );

            if (
                $name === ''
                || (
                    $name === 'authentication-results'
                    && isset($result[$name])
                )
            ) {
                continue;
            }

            $result[$name] = (string) ($header['value'] ?? '');
        }

        return $result;
    }

    private function extractText(array $part): string
    {
        $chunks = [];

        $this->collectParts($part, $chunks);

        return $this->normalizePaymentText(
            implode(' ', $chunks)
        );
    }

    private function collectParts(
        array $part,
        array &$chunks
    ): void {
        $mime = strtolower(
            (string) ($part['mimeType'] ?? '')
        );

        $data = $part['body']['data'] ?? null;

        if (
            is_string($data)
            && $data !== ''
            && in_array($mime, ['text/plain', 'text/html'], true)
        ) {
            $base64 = strtr($data, '-_', '+/');

            $base64 .= str_repeat(
                '=',
                (4 - strlen($base64) % 4) % 4
            );

            $decoded = base64_decode($base64, true);

            if (is_string($decoded)) {
                if ($mime === 'text/html') {
                    $decoded = preg_replace(
                        '/<(script|style)\b[^>]*>.*?<\/\1>/is',
                        ' ',
                        $decoded
                    ) ?? $decoded;

                    $decoded = preg_replace(
                        '/<(br|\/p|\/div|\/tr|\/li|\/table|\/h[1-6])\b[^>]*>/i',
                        "\n",
                        $decoded
                    ) ?? $decoded;

                    $decoded = strip_tags($decoded);
                }

                $chunks[] = html_entity_decode(
                    $decoded,
                    ENT_QUOTES | ENT_HTML5,
                    'UTF-8'
                );
            }
        }

        foreach (($part['parts'] ?? []) as $child) {
            if (is_array($child)) {
                $this->collectParts($child, $chunks);
            }
        }
    }

    private function normalizePaymentText(string $text): string
    {
        $text = html_entity_decode(
            $text,
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        $text = preg_replace(
            '/[\x{00A0}\x{2007}\x{202F}\x{2009}\x{200A}\x{205F}\x{3000}]/u',
            ' ',
            $text
        ) ?? $text;

        $text = preg_replace(
            '/[\x{200B}\x{200C}\x{200D}\x{2060}\x{FEFF}]/u',
            '',
            $text
        ) ?? $text;

        $text = preg_replace(
            '/\s+/u',
            ' ',
            $text
        ) ?? $text;

        return trim($text);
    }

    private function senderDomain(string $from): string
    {
        if (preg_match('/<[^>]*@([^>]+)>/', $from, $match)) {
            return strtolower(trim($match[1]));
        }

        if (preg_match(
            '/\b[A-Z0-9._%+-]+@([A-Z0-9.-]+\.[A-Z]{2,})\b/i',
            $from,
            $match
        )) {
            return strtolower($match[1]);
        }

        return '';
    }

    private function eventId(
        User $user,
        string $messageId
    ): string {
        return hash(
            'sha256',
            'gmail-full:'.$user->id.':'.$messageId
        );
    }
}
