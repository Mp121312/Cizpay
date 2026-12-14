<?php

namespace App\Services\Verifiers;

use App\Models\Order;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Checks a Paytm for Business merchant's transaction by our order number
 * (passed as `tr` in the UPI link). Uses Paytm's unofficial status endpoint,
 * so any error is treated as "still pending" rather than a failure.
 */
class PaytmBusinessVerifier implements Verifier
{
    public function check(Order $order): VerificationResult
    {
        $startedAt = microtime(true);
        $order->load('paymentAccount');
        $order->paymentAccount?->assertLiveProviderOrder($order, 'paytm_business');
        abort_unless($order->paymentAccount, 422, 'A matching payment account is required.');

        if (! (bool) config('gateway.enable_paytm_business', true)) {
            Log::info('Paytm Business verification skipped: provider disabled by policy', [
                'order_id' => $order->order_no,
            ]);

            $this->recordDiagnostic($order, 'disabled', $startedAt);

            return VerificationResult::pending([
                'error' => 'Paytm Business verification is disabled by platform policy',
                'code' => 'disabled',
            ]);
        }

        $mid = $order->paymentAccount->credential('mid');
        if (! $mid) {
            $this->recordDiagnostic($order, 'missing_mid', $startedAt);

            return VerificationResult::pending(['error' => 'Paytm MID not configured', 'code' => 'missing_mid']);
        }

        try {
            $response = Http::timeout(10)->acceptJson()->get(config('gateway.paytm_status_url'), [
                'JsonData' => json_encode(['MID' => $mid, 'ORDERID' => $order->order_no]),
            ]);
            $data = is_array($response->json()) ? $response->json() : [];
            $httpStatus = $response->status();
        } catch (Throwable $e) {
            $errorInfo = $this->categorizeException($e);

            Log::warning('Paytm status check failed', [
                'order_id' => $order->order_no,
                'error_code' => $errorInfo['code'],
                'message' => $errorInfo['message'],
                // Never log $mid, credentials, raw exception message, or full URL here.
            ]);
            $this->recordDiagnostic($order, $errorInfo['code'], $startedAt, [
                'provider_message' => $errorInfo['message'],
            ]);

            return VerificationResult::pending([
                'error' => $errorInfo['message'],
                'code' => $errorInfo['code'],
            ]);
        }

        if (($data['STATUS'] ?? null) !== 'TXN_SUCCESS') {
            $this->recordDiagnostic($order, 'provider_not_successful', $startedAt, [
                'http_status' => $httpStatus,
                'provider_status' => $data['STATUS'] ?? null,
                'provider_code' => $data['RESPCODE'] ?? data_get($data, 'body.resultInfo.resultCode'),
                'provider_message' => $data['RESPMSG'] ?? data_get($data, 'body.resultInfo.resultMsg'),
                'response_is_json' => $data !== [],
            ]);

            return VerificationResult::pending($this->sanitizeProviderData($data));
        }

        // Verify the order ID in the response matches our order to prevent
        // a response for a different order being accepted.
        if (($data['ORDERID'] ?? null) !== $order->order_no) {
            Log::warning('Paytm Business order ID mismatch', [
                'order_id' => $order->order_no,
            ]);

            $this->recordDiagnostic($order, 'order_id_mismatch', $startedAt, [
                'http_status' => $httpStatus,
                'provider_status' => $data['STATUS'] ?? null,
            ]);

            return VerificationResult::pending([
                'error' => 'Order ID mismatch',
                'code' => 'order_id_mismatch',
            ]);
        }

        // Never trust status alone: the amount paid must match the order exactly.
        if (! is_numeric($data['TXNAMOUNT'] ?? null)
            || ! preg_match('/^\d+(?:\.\d{1,2})?$/', (string) $data['TXNAMOUNT'])
            || $this->toPaise($data['TXNAMOUNT']) !== $this->toPaise($order->amount)) {
            Log::warning('Paytm amount mismatch', [
                'order_id' => $order->order_no,
                'expected_paise' => $this->toPaise($order->amount),
                'got_paise' => is_numeric($data['TXNAMOUNT'] ?? null) ? $this->toPaise($data['TXNAMOUNT']) : null,
                'status' => $data['STATUS'] ?? null,
                // Omit full provider response — may contain PII or credentials.
            ]);

            $this->recordDiagnostic($order, 'amount_mismatch', $startedAt, [
                'http_status' => $httpStatus,
                'provider_status' => $data['STATUS'] ?? null,
                'expected_paise' => $this->toPaise($order->amount),
                'received_paise' => is_numeric($data['TXNAMOUNT'] ?? null) ? $this->toPaise($data['TXNAMOUNT']) : null,
            ]);

            return VerificationResult::pending([
                'error' => 'Amount mismatch',
                'code' => 'amount_mismatch',
            ]);
        }

        if (($data['CURRENCY'] ?? 'INR') !== 'INR') {
            $this->recordDiagnostic($order, 'currency_mismatch', $startedAt, [
                'http_status' => $httpStatus,
                'provider_status' => $data['STATUS'] ?? null,
            ]);

            return VerificationResult::pending([
                'error' => 'Currency mismatch',
                'code' => 'currency_mismatch',
            ]);
        }
        if (trim((string) ($data['BANKTXNID'] ?? '')) === '' && trim((string) ($data['TXNID'] ?? '')) === '') {
            $this->recordDiagnostic($order, 'missing_reference', $startedAt, [
                'http_status' => $httpStatus,
                'provider_status' => $data['STATUS'] ?? null,
            ]);

            return VerificationResult::pending([
                'error' => 'Missing transaction reference',
                'code' => 'missing_reference',
            ]);
        }

        $occurredAt = VerificationResult::extractRawTimestamp('paytm_business', $data);
        if ($occurredAt === null && (bool) config('gateway.evidence_require_timestamp', true)) {
            Log::warning('Paytm Business transaction missing or invalid timestamp', [
                'order_id' => $order->order_no,
            ]);

            $this->recordDiagnostic($order, 'invalid_timestamp', $startedAt, [
                'http_status' => $httpStatus,
                'provider_status' => $data['STATUS'] ?? null,
            ]);

            return VerificationResult::pending([
                'error' => 'Missing or invalid provider transaction timestamp',
                'code' => 'invalid_timestamp',
            ]);
        }

        $this->recordDiagnostic($order, 'verified', $startedAt, [
            'http_status' => $httpStatus,
            'provider_status' => $data['STATUS'] ?? null,
        ]);

        return VerificationResult::fromPaytmBusiness(
            order: $order,
            amount: $data['TXNAMOUNT'],
            utr: $data['BANKTXNID'] ?? null,
            txnId: $data['TXNID'] ?? null,
            raw: $this->sanitizeProviderData($data),
            currency: $data['CURRENCY'] ?? 'INR',
            occurredAt: $occurredAt,
        );
    }

    private function sanitizeProviderData(array $data): array
    {
        unset($data['MID'], $data['mid']);

        return $data;
    }

    private function categorizeException(Throwable $e): array
    {
        $message = strtolower($e->getMessage());

        if (str_contains($message, 'timed out')
            || str_contains($message, 'timeout')
            || str_contains($message, 'curl error 28')) {
            return [
                'code' => 'timeout',
                'message' => 'Paytm status check timed out.',
            ];
        }

        if (str_contains($message, 'connection refused')
            || str_contains($message, 'could not resolve host')
            || str_contains($message, 'curl error 7')
            || str_contains($message, 'curl error 6')) {
            return [
                'code' => 'connection_failed',
                'message' => 'Paytm status endpoint connection failed.',
            ];
        }

        if ($e instanceof ConnectionException) {
            return [
                'code' => 'connection_failed',
                'message' => 'Paytm status endpoint connection failed.',
            ];
        }

        if ($e instanceof RequestException) {
            return [
                'code' => 'http_error',
                'message' => 'Paytm status endpoint returned an HTTP error.',
            ];
        }

        return [
            'code' => 'verification_error',
            'message' => 'Paytm status check failed.',
        ];
    }

    private function recordDiagnostic(Order $order, string $outcome, float $startedAt, array $context = []): void
    {
        try {
            $entry = [
                'checked_at' => now()->toIso8601String(),
                'order_id' => (string) $order->order_no,
                'merchant_id' => (int) $order->user_id,
                'payment_account_id' => (int) $order->payment_account_id,
                'outcome' => mb_substr($outcome, 0, 80),
                'duration_ms' => max(0, (int) round((microtime(true) - $startedAt) * 1000)),
                'http_status' => isset($context['http_status']) ? (int) $context['http_status'] : null,
                'provider_status' => $this->sanitizeDiagnosticText($context['provider_status'] ?? null),
                'provider_code' => $this->sanitizeDiagnosticText($context['provider_code'] ?? null),
                'provider_message' => $this->sanitizeDiagnosticText($context['provider_message'] ?? null),
                'response_is_json' => isset($context['response_is_json']) ? (bool) $context['response_is_json'] : null,
                'expected_paise' => isset($context['expected_paise']) ? (int) $context['expected_paise'] : null,
                'received_paise' => isset($context['received_paise']) ? (int) $context['received_paise'] : null,
            ];

            $line = json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
            if (is_string($line)) {
                @file_put_contents(
                    storage_path('logs/paytm-verification.log'),
                    $line.PHP_EOL,
                    FILE_APPEND | LOCK_EX
                );
            }
        } catch (Throwable $e) {
            // Diagnostics must never interrupt or change a payment decision.
            Log::debug('Paytm diagnostic write skipped', [
                'order_id' => $order->order_no,
            ]);
        }
    }

    private function sanitizeDiagnosticText(mixed $value): ?string
    {
        if (! is_scalar($value) || trim((string) $value) === '') {
            return null;
        }

        return mb_substr(
            preg_replace(
                '/(?:https?:\/\/\S+|\b(?:token|secret|password|api[_ -]?key|mid)\s*[:=]\s*\S+)/i',
                '[redacted]',
                strip_tags((string) $value)
            ) ?? '',
            0,
            240
        );
    }

    private function toPaise(string|float|int $amount): int
    {
        return (int) round(((float) $amount) * 100);
    }
}
