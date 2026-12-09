<?php

namespace App\Services\Verifiers;

use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Experimental BharatPe for Business transaction-history verifier.
 *
 * This uses the private/undocumented dashboard endpoint supplied by the
 * merchant, not a public BharatPe API. Any request or response uncertainty
 * fails closed and leaves the order pending.
 */
class BharatPeBusinessVerifier implements Verifier
{
    public function check(Order $order): VerificationResult
    {
        $order->load('paymentAccount');
        $order->paymentAccount?->assertLiveProviderOrder($order, 'bharatpe_business');
        abort_unless($order->paymentAccount, 422, 'A matching payment account is required.');

        if (! (bool) config('gateway.enable_bharatpe_business', true)) {
            return VerificationResult::pending(['code' => 'disabled', 'error' => 'BharatPe verification is disabled by platform policy']);
        }

        $merchantId = $order->paymentAccount->credential('merchant_id');
        $token = $order->paymentAccount->credential('token');
        $cookie = $order->paymentAccount->credential('cookie');

        if (! $merchantId || ! $token) {
            return VerificationResult::pending(['code' => 'missing_credentials', 'error' => 'BharatPe Merchant ID or session token is not configured']);
        }

        // Search a narrow window around this order's creation time. BharatPe's
        // supplied endpoint expects Unix milliseconds for sDate/eDate.
        $createdAt = $order->created_at ? CarbonImmutable::parse($order->created_at) : CarbonImmutable::now();
        $fromMs = $createdAt->subSeconds(60)->getTimestamp() * 1000;
        $toMs = CarbonImmutable::now()->addSeconds(60)->getTimestamp() * 1000;

        $headers = [
            'token' => $token,
            'User-Agent' => 'Mozilla/5.0 (compatible; Grow97Gateway/1.0)',
            'Accept' => 'application/json',
            'Referer' => 'https://enterprise.bharatpe.in/',
        ];
        if (is_string($cookie) && trim($cookie) !== '') {
            $headers['Cookie'] = trim($cookie);
        }

        try {
            $response = Http::withHeaders($headers)
                ->connectTimeout(5)
                ->timeout(12)
                ->get(config('gateway.bharatpe_status_url'), [
                    'module' => 'PAYMENT_QR',
                    'merchantId' => $merchantId,
                    'sDate' => $fromMs,
                    'eDate' => $toMs,
                    'pageSize' => 200,
                    'pageCount' => 0,
                ]);
        } catch (Throwable $e) {
            Log::warning('BharatPe transaction lookup failed', [
                'order_id' => $order->order_no,
                'exception' => class_basename($e),
            ]);

            return VerificationResult::pending(['code' => 'connection_failed', 'error' => 'BharatPe transaction lookup could not be reached']);
        }

        if (! $response->successful()) {
            Log::warning('BharatPe transaction lookup returned HTTP error', [
                'order_id' => $order->order_no,
                'http_status' => $response->status(),
            ]);

            return VerificationResult::pending([
                'code' => in_array($response->status(), [401, 403], true) ? 'session_expired_or_blocked' : 'http_error',
                'error' => in_array($response->status(), [401, 403], true)
                    ? 'BharatPe session token/cookie expired or access was denied'
                    : 'BharatPe transaction endpoint returned an HTTP error',
            ]);
        }

        $payload = $response->json();
        $transactions = is_array($payload) ? data_get($payload, 'data.transactions') : null;
        if (! is_array($transactions)) {
            Log::warning('BharatPe response format was not recognized', ['order_id' => $order->order_no]);

            return VerificationResult::pending(['code' => 'unexpected_response', 'error' => 'BharatPe response did not contain a transaction list']);
        }

        $matches = [];
        $createdEpoch = $createdAt->getTimestamp() - 30;
        $latestAllowedEpoch = CarbonImmutable::now()->addSeconds(60)->getTimestamp();

        foreach ($transactions as $transaction) {
            if (! is_array($transaction)) {
                continue;
            }

            $amount = $transaction['amount'] ?? null;
            if (! is_numeric($amount) || ! preg_match('/^\d+(?:\.\d{1,2})?$/', (string) $amount)) {
                continue;
            }
            if ($this->toPaise($amount) !== $this->toPaise($order->amount)) {
                continue;
            }

            // If the endpoint exposes a status or transaction type, require a
            // positive successful incoming-payment value. Unknown/missing keys
            // are tolerated because the supplied sample omitted them.
            $status = strtoupper(trim((string) ($transaction['status'] ?? $transaction['paymentStatus'] ?? $transaction['txnStatus'] ?? $transaction['state'] ?? '')));
            if ($status !== '' && ! in_array($status, ['SUCCESS', 'SUCCESSFUL', 'COMPLETED', 'PAID'], true)) {
                continue;
            }
            $type = strtoupper(trim((string) ($transaction['type'] ?? $transaction['transactionType'] ?? '')));
            if ($type !== '' && ! in_array($type, ['PAYMENT_RECV', 'PAYMENT_RECEIVED', 'PAYMENT'], true)) {
                continue;
            }

            $timestampValue = $transaction['paymentTimestamp'] ?? $transaction['timestamp'] ?? null;
            $occurredAt = VerificationResult::parseProviderTimestamp(is_scalar($timestampValue) ? $timestampValue : null);
            if ($occurredAt === null) {
                continue;
            }
            $occurredEpoch = $occurredAt->getTimestamp();
            if ($occurredEpoch < $createdEpoch || $occurredEpoch > $latestAllowedEpoch) {
                continue;
            }

            $utr = $this->extractUtr($transaction);
            $txnId = trim((string) ($transaction['transactionId'] ?? $transaction['id'] ?? ''));
            if ($utr === null && $txnId === '') {
                continue;
            }

            $matches[] = [
                'transaction' => $transaction,
                'utr' => $utr,
                'txn_id' => $txnId !== '' ? $txnId : null,
                'occurred_at' => $occurredAt,
                'amount' => (string) $amount,
            ];
        }

        // Ambiguous evidence must never be accepted. A single exact-amount,
        // in-window transaction is required to mark this order as paid.
        if (count($matches) !== 1) {
            return VerificationResult::pending([
                'code' => count($matches) > 1 ? 'multiple_matches' : 'not_found',
                'match_count' => count($matches),
            ]);
        }

        $match = $matches[0];
        $raw = $this->sanitizeTransaction($match['transaction']);

        return VerificationResult::fromBharatPeBusiness(
            order: $order,
            amount: $match['amount'],
            utr: $match['utr'],
            txnId: $match['txn_id'],
            raw: $raw,
            currency: 'INR',
            occurredAt: $match['occurred_at'],
        );
    }

    private function extractUtr(array $transaction): ?string
    {
        foreach ([
            'bankReferenceNo', 'utr', 'bankRefNo', 'referenceNo', 'refNo',
            'transactionRefNo', 'bank_ref_no', 'reference_no', 'ref_no',
            'transaction_ref_no', 'bankReferenceNumber', 'referenceNumber',
        ] as $field) {
            $value = trim((string) ($transaction[$field] ?? ''));
            if ($value !== '') {
                return $value;
            }
        }

        foreach ($transaction as $value) {
            if (is_string($value) && preg_match('/^\d{12}$/', $value)) {
                return $value;
            }
        }

        return null;
    }

    private function sanitizeTransaction(array $transaction): array
    {
        $allowed = [
            'amount', 'status', 'paymentStatus', 'txnStatus', 'state', 'type',
            'transactionType', 'transactionId', 'id', 'bankReferenceNo', 'utr',
            'bankRefNo', 'referenceNo', 'refNo', 'transactionRefNo',
            'paymentTimestamp', 'timestamp', 'currency',
        ];

        return array_intersect_key($transaction, array_flip($allowed));
    }

    private function toPaise(string|float|int $amount): int
    {
        return (int) round(((float) $amount) * 100);
    }
}
