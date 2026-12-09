<?php

namespace App\Services;

use App\Models\AdminAuditLog;
use App\Models\Order;
use App\Models\MerchantMobileAlert;
use App\Models\PaymentAccount;
use App\Models\User;
use App\Services\Verifiers\VerificationResult;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly VerificationProcessInspector $processInspector,
        private readonly VerificationNodeRegistry $nodeRegistry,
    ) {}

    /**
     * @param  array{amount: numeric, client_order_id?: string, payment_account_id?: int, customer_name?: string, customer_email?: string, customer_mobile?: string, note?: string, redirect_url?: string}  $data
     */
    public function create(User $merchant, array $data, string $environment = Order::LIVE): Order
    {
        if ($environment === Order::SANDBOX) {
            return $this->createSandbox($merchant, $data);
        }

        if ($environment !== Order::LIVE) {
            throw ValidationException::withMessages(['environment' => 'Invalid payment environment.']);
        }

        // Serialize this merchant's order creation, including the case where
        // no account exists yet, so daily-limit totals remain consistent.
        return DB::transaction(function () use ($merchant, $data) {
            User::whereKey($merchant->id)->lockForUpdate()->firstOrFail();

            $account = $this->resolveAccount($merchant, (float) $data['amount'], $data['payment_account_id'] ?? null);
            $account = PaymentAccount::whereKey($account->id)->lockForUpdate()->firstOrFail();

            return $this->createFor($merchant, $account, $data, Order::LIVE);
        });
    }

    private function createSandbox(User $merchant, array $data): Order
    {
        if (isset($data['payment_account_id'])) {
            throw ValidationException::withMessages([
                'payment_account_id' => 'Sandbox simulations do not use provider payment accounts.',
            ]);
        }

        return DB::transaction(function () use ($merchant, $data) {
            User::whereKey($merchant->id)->lockForUpdate()->firstOrFail();

            return $this->createFor($merchant, null, $data, Order::SANDBOX);
        });
    }

    private function createFor(User $merchant, ?PaymentAccount $account, array $data, string $environment): Order
    {
        $orderNo = ($environment === Order::SANDBOX ? 'TST' : 'ORD').strtoupper(Str::random(16));

        $expiresAt = now()->addMinutes((int) config('gateway.order_expiry_minutes', 15));

        $order = new Order([
            'order_no' => $orderNo,
            'payment_account_id' => $account?->id,
            'client_order_id' => $data['client_order_id'] ?? $orderNo,
            'amount' => $data['amount'],
            'status' => Order::PENDING,
            'customer_name' => $data['customer_name'] ?? null,
            'customer_email' => $data['customer_email'] ?? null,
            'customer_mobile' => $data['customer_mobile'] ?? null,
            'note' => $data['note'] ?? null,
            'redirect_url' => $data['redirect_url'] ?? null,
            'expires_at' => $expiresAt,
            'original_expires_at' => $expiresAt,
        ]);
        $order->forceFill(['environment' => $environment]);
        $order->user()->associate($merchant);
        $account?->assertCompatibleWithOrder($order);
        $order->save();

        return $order;
    }

    /**
     * Ask the provider for the latest status, at most once per
     * `check_interval_seconds` per order, however many tabs are polling.
     */
    public function check(Order $order, bool $force = false): Order
    {
        // A short cache lease spans HTTP without holding SQL row locks.
        $lock = Cache::lock('order-verification:'.$order->id, (int) config('gateway.verification_lease_seconds', 120));
        if (! $lock->get()) {
            return $order->refresh();
        }

        try {
            // The database lease remains authoritative after the cache lock
            // expires. Takeover requires confirmed termination of the exact
            // same-node process identity; unknown liveness fails closed.
            $lease = $this->acquireVerificationLease($order);
            if (! $lease) {
                return $order->refresh();
            }

            try {
                return $this->checkWithoutOverlap($order, $force, $lease);
            } finally {
                $this->releaseVerificationLease($order, $lease);
            }
        } finally {
            $lock->release();
        }
    }

    private function checkWithoutOverlap(Order $order, bool $force, VerificationLease $lease): Order
    {
        $order->refresh();
        if ($order->status === Order::EXPIRED) {
            return $this->checkLatePayment($order, $lease);
        }
        if (! $order->isPending()) {
            return $order;
        }

        // Orders created before the expiry compatibility fix may legitimately
        // have a NULL expiry. Give them a fresh local expiry before any
        // provider verifier or scheduler code dereferences the timestamp.
        if ($order->expires_at === null) {
            return $this->repairNullExpiry($order, $lease);
        }

        if ($order->environment === Order::SANDBOX) {
            if ($order->payment_account_id !== null) {
                $this->validateAccountForCheck($order);
            }

            return $order->isPastExpiry() ? $this->expire($order, $lease) : $order->refresh();
        }

        $this->validateAccountForCheck($order);

        // A scheduler outage must not allow an old PENDING row to bypass the
        // recovery deadline. Expire it without making a provider request.
        if ($order->isPastExpiry() && ! $order->isWithinLatePaymentGrace()) {
            return $this->expire($order, $lease);
        }

        // Lock ownership & generation check before updating verification timestamps / throttles
        $claimed = Order::whereKey($order->id)
            ->where('verification_token', $lease->token)
            ->where('verification_generation', $lease->generation)
            ->where('verification_node_id', $lease->nodeId)
            ->where('verification_node_instance_id', $lease->nodeInstanceId)
            ->where('verification_pid', $lease->pid)
            ->where('verification_process_identity', $lease->processIdentity)
            ->where('status', Order::PENDING)
            ->when(! $force, fn ($q) => $q->where(fn ($q) => $q->whereNull('last_checked_at')
                ->orWhere('last_checked_at', '<=', now()->subSeconds(config('gateway.check_interval_seconds')))))
            ->update(['last_checked_at' => now()]);

        // MySQL reports zero affected rows when a forced recheck occurs within
        // the same second and writes the same timestamp value. A forced check
        // intentionally bypasses the interval, so verify the state separately.
        if ($force && ! $claimed) {
            $claimed = Order::whereKey($order->id)
                ->where('verification_token', $lease->token)
                ->where('verification_generation', $lease->generation)
                ->where('verification_node_id', $lease->nodeId)
                ->where('verification_node_instance_id', $lease->nodeInstanceId)
                ->where('verification_pid', $lease->pid)
                ->where('verification_process_identity', $lease->processIdentity)
                ->where('status', Order::PENDING)
                ->exists();
        }

        if ($claimed) {
            // Keep provider HTTP calls outside SQL row locks
            $result = $order->paymentAccount->verifier()->check($order);

            if ($result->paid) {
                return $this->markPaid($order, $result, $lease);
            }
        }

        if ($order->isPastExpiry()) {
            return $this->expire($order, $lease);
        }

        return $order->refresh();
    }

    protected function repairNullExpiry(Order $order, VerificationLease $lease): Order
    {
        $duration = (int) config('gateway.order_expiry_minutes', 15);
        $repairedExpiry = now()->addMinutes($duration);

        Order::whereKey($order->id)
            ->where('status', Order::PENDING)
            ->whereNull('expires_at')
            ->where('verification_token', $lease->token)
            ->where('verification_generation', $lease->generation)
            ->where('verification_node_id', $lease->nodeId)
            ->where('verification_node_instance_id', $lease->nodeInstanceId)
            ->where('verification_pid', $lease->pid)
            ->where('verification_process_identity', $lease->processIdentity)
            ->update([
                'expires_at' => $repairedExpiry,
                'original_expires_at' => DB::raw('COALESCE(original_expires_at, '.DB::getPdo()->quote($repairedExpiry->toDateTimeString()).')'),
            ]);

        return $order->refresh();
    }

    private function checkLatePayment(Order $order, VerificationLease $lease): Order
    {
        if ($order->environment !== Order::LIVE || ! $order->isWithinLatePaymentGrace()) {
            return $order;
        }
        $order->load('paymentAccount');
        if ($order->paymentAccount && ! $order->paymentAccount->supportsStatusVerification()) {
            return $order;
        }

        // Atomic throttle applies to polling, scheduler and forced callbacks.
        // Lock ownership & generation check before updating verification timestamps / throttles
        $claimed = Order::whereKey($order->id)->where('status', Order::EXPIRED)
            ->where('verification_token', $lease->token)
            ->where('verification_generation', $lease->generation)
            ->where('verification_node_id', $lease->nodeId)
            ->where('verification_node_instance_id', $lease->nodeInstanceId)
            ->where('verification_pid', $lease->pid)
            ->where('verification_process_identity', $lease->processIdentity)
            ->where('environment', Order::LIVE)
            ->where('expires_at', '<=', now())
            ->where('expires_at', '>=', now()->subHours(max(0, (int) config('gateway.late_payment_grace_hours', 24))))
            ->where(fn ($q) => $q->whereNull('last_checked_at')
                ->orWhere('last_checked_at', '<=', now()->subSeconds(max(120, (int) config('gateway.late_payment_check_interval_seconds', 300)))))
            ->update(['last_checked_at' => now()]);
        if (! $claimed) {
            return $order->refresh();
        }

        try {
            $order->refresh();
            $this->validateAccountForCheck($order);
            if (! $order->canRecoverLatePayment()) {
                return $order;
            }
            // Keep provider HTTP calls outside SQL row locks
            $result = $order->paymentAccount->verifier()->check($order);
            $order = $result->paid ? $this->markPaid($order, $result, $lease) : $order->refresh();
            Log::info('Late payment status checked', $this->verificationLogContext($order) + [
                'outcome' => $order->status === Order::PAID ? 'paid' : 'not_confirmed',
            ]);

            return $order;
        } catch (ValidationException $e) {
            Log::warning('Late payment verification rejected', $this->verificationLogContext($order) + [
                'validation_fields' => array_keys($e->errors()),
            ]);
            throw $e;
        }
    }

    public function verificationLogContext(Order $order): array
    {
        return [
            'order_id' => $order->id,
            'payment_account_id' => $order->payment_account_id,
            'order_environment' => $order->environment,
            'provider' => $order->paymentAccount?->provider,
            'account_environment' => $order->paymentAccount?->paymentEnvironment(),
            'expires_at' => $order->expires_at?->toIso8601String(),
        ];
    }

    public function markPaid(Order $order, VerificationResult $verification, ?VerificationLease $lease = null): Order
    {
        if ($lease === null) {
            throw ValidationException::withMessages(['order' => 'A current provider verification lease is required.']);
        }
        if (! $verification->paid) {
            throw ValidationException::withMessages(['order' => 'Only a successful provider verification can mark an order paid.']);
        }

        $utr = $verification->utr;
        $txnId = $verification->txnId;
        $raw = $verification->raw;
        $provider = $verification->provider;
        $verifiedAmount = $verification->amount;

        try {
            DB::transaction(function () use ($order, $verification, $utr, $txnId, $raw, $provider, $verifiedAmount, $lease) {
                User::whereKey($order->user_id)->lockForUpdate()->firstOrFail();
                $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                $account = $this->lockCompatibleAccount($locked);

                if (! $this->ownsVerificationLease($locked, $lease)) {
                    $this->logStaleVerificationOwner($locked, $lease, 'payment commit');

                    return false;
                }

                if (! in_array($provider, ['paytm_business', 'bharatpe_business', 'paytm_pg', 'phonepe_pg'], true)
                    || ($provider === 'paytm_business' && ! (bool) config('gateway.enable_paytm_business', true))
                    || ($provider === 'bharatpe_business' && ! (bool) config('gateway.enable_bharatpe_business', true))
                    || $account->provider !== $provider
                    || $verification->paymentAccountId !== $account->id
                    || $verification->environment !== Order::LIVE
                    || $verification->environment !== $account->paymentEnvironment()
                    || $verification->orderId !== $locked->id
                    || $verification->orderNumber !== $locked->order_no
                    || $verification->currency !== 'INR'
                    || $verification->verifiedAt === null
                    || $verification->verifiedAt->isFuture()
                    || (trim($utr ?? '') === '' && trim($txnId ?? '') === '')
                    || $verifiedAmount !== (string) $locked->amount) {
                    throw ValidationException::withMessages(['order' => 'Provider verification does not match this order.']);
                }

                $lockedOriginalDeadline = $locked->originalExpiryDeadline();
                if ($lockedOriginalDeadline === null
                    || $verification->originalExpiresAt === null
                    || $verification->originalExpiresAt->timestamp !== $lockedOriginalDeadline->timestamp) {
                    throw ValidationException::withMessages(['order' => 'Provider evidence is not bound to this order original expiry deadline.']);
                }

                $requireTimestamp = (bool) config('gateway.evidence_require_timestamp', true);
                if ($requireTimestamp && $verification->occurredAt === null) {
                    throw ValidationException::withMessages(['order' => 'Provider evidence is missing a valid transaction timestamp.']);
                }

                $skewSeconds = max(0, (int) config('gateway.evidence_clock_skew_seconds', 300));
                if ($verification->occurredAt !== null && $verification->occurredAt->isAfter(now()->addSeconds($skewSeconds))) {
                    throw ValidationException::withMessages(['order' => 'Provider transaction timestamp is in the future.']);
                }

                $maxAgeSeconds = max(60, (int) config('gateway.evidence_max_age_seconds', 86400));
                if ($verification->occurredAt !== null && $verification->occurredAt->isBefore(now()->subSeconds($maxAgeSeconds))) {
                    throw ValidationException::withMessages(['order' => 'Provider payment evidence exceeds maximum allowed age.']);
                }

                $windowStart = $locked->created_at ? $locked->created_at->subSeconds($skewSeconds) : now()->subSeconds($skewSeconds);
                if ($verification->occurredAt !== null && $verification->occurredAt->isBefore($windowStart)) {
                    throw ValidationException::withMessages(['order' => 'Provider payment was completed before the order was created.']);
                }

                $graceHours = max(0, (int) config('gateway.late_payment_grace_hours', 24));
                $latePaymentDeadline = $lockedOriginalDeadline->addHours($graceHours)->addSeconds($skewSeconds);
                if ($verification->occurredAt !== null && $verification->occurredAt->isAfter($latePaymentDeadline)) {
                    throw ValidationException::withMessages(['order' => 'Provider payment evidence was completed after the late-payment grace period.']);
                }

                if ($locked->environment !== Order::LIVE) {
                    throw ValidationException::withMessages(['order' => 'Sandbox orders cannot be paid through live payment handlers.']);
                }

                if ($locked->status === Order::PAID) {
                    return false;
                }

                // Recheck the deadline under lock: it may have passed while
                // waiting for HTTP or another payment transition. NULL/future
                // expiry cannot authorize recovery of an EXPIRED order.
                if (($locked->status === Order::EXPIRED || $locked->isPastExpiry())
                    && ! $locked->isWithinLatePaymentGrace()) {
                    throw ValidationException::withMessages(['order' => 'The automatic late-payment recovery period has ended.']);
                }

                if (! in_array($locked->status, [Order::PENDING, Order::EXPIRED], true)) {
                    return false;
                }

                if ($utr !== null) {
                    $this->ensureUtrUnused($locked, $utr);
                }

                $paidAt = $verification->occurredAt ? Carbon::instance($verification->occurredAt) : now();

                $locked->forceFill([
                    'status' => Order::PAID,
                    'utr' => $utr,
                    'provider_txn_id' => $txnId,
                    'provider_response' => $raw ?: null,
                    'verified_by' => 'provider',
                    'paid_at' => $paidAt,
                    'review_note' => null,
                    'verification_token' => null,
                    'verification_expires_at' => null,
                    'verification_pid' => null,
                    'verification_node_id' => null,
                    'verification_node_instance_id' => null,
                    'verification_process_identity' => null,
                ])->save();

                app(WebhookOutboxService::class)->record($locked, 'order.paid');

                return true;
            });
        } catch (UniqueConstraintViolationException $e) {
            if (! $this->isUtrUniqueConstraintViolation($e)) {
                throw $e;
            }

            // Two requests raced to use the same UTR; the unique index caught it.
            throw ValidationException::withMessages(['utr' => 'This UTR is already used on another order.']);
        }

        $order->refresh();

        return $order;
    }

    public function adminOverridePaid(Order $order, User $admin, string $reference, string $reason, string $ip, string $submittedAmount): Order
    {
        try {
            DB::transaction(function () use ($order, $admin, $reference, $reason, $ip, $submittedAmount) {
                User::whereKey($order->user_id)->lockForUpdate()->firstOrFail();
                $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                $this->lockCompatibleAccount($locked);

                if ($locked->environment !== Order::LIVE) {
                    throw ValidationException::withMessages(['order' => 'Only Live orders can receive an administrator override.']);
                }
                if ($locked->status === Order::PAID) {
                    throw ValidationException::withMessages(['order' => 'Order is already paid.']);
                }
                if (number_format((float) $submittedAmount, 2, '.', '') !== number_format((float) $locked->amount, 2, '.', '')) {
                    throw ValidationException::withMessages(['amount' => 'The confirmed amount must match the order amount exactly.']);
                }

                $this->ensureUtrUnused($locked, $reference);
                $locked->forceFill([
                    'status' => Order::PAID,
                    'utr' => $reference,
                    'provider_txn_id' => $reference,
                    'verified_by' => 'admin_override',
                    'paid_at' => now(),
                    'review_note' => null,
                ])->save();

                AdminAuditLog::create([
                    'admin_id' => $admin->id,
                    'action' => 'order_manual_payment_override',
                    'subject_type' => 'order',
                    'subject_id' => $locked->id,
                    'meta' => [
                        'order_no' => $locked->order_no,
                        'merchant_id' => $locked->user_id,
                        'amount' => (string) $locked->amount,
                        'verification_reference' => $reference,
                        'reason' => $reason,
                    ],
                    'ip' => $ip,
                ]);

                app(WebhookOutboxService::class)->record($locked, 'order.paid');
            });
        } catch (UniqueConstraintViolationException $e) {
            if (! $this->isUtrUniqueConstraintViolation($e)) {
                throw $e;
            }

            throw ValidationException::withMessages([
                'verification_reference' => 'This verification reference is already used on another order.',
            ]);
        }

        return $order->refresh();
    }

    public function expire(Order $order, ?VerificationLease $lease = null): Order
    {
        if ($lease === null) {
            throw ValidationException::withMessages(['order' => 'A current provider verification lease is required.']);
        }

        DB::transaction(function () use ($order, $lease) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== Order::PENDING) {
                return;
            }

            if (! $this->ownsVerificationLease($locked, $lease)) {
                $this->logStaleVerificationOwner($locked, $lease, 'expiry commit');

                return;
            }

            $locked->forceFill([
                'status' => Order::EXPIRED,
                'verification_token' => null,
                'verification_expires_at' => null,
                'verification_pid' => null,
                'verification_node_id' => null,
                'verification_node_instance_id' => null,
                'verification_process_identity' => null,
            ])->save();
            app(WebhookOutboxService::class)->record($locked, 'order.expired');
        });

        return $order->refresh();
    }

    public function acquireVerificationLease(Order $order): ?VerificationLease
    {
        $leaseSeconds = (int) config('gateway.verification_lease_seconds', 120);
        $node = $this->nodeRegistry->registerCurrentNode();

        return DB::transaction(function () use ($order, $leaseSeconds, $node) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();
            if (! $locked) {
                return null;
            }

            if ($locked->status !== Order::PENDING && $locked->status !== Order::EXPIRED) {
                return null;
            }

            if ($locked->verification_token !== null) {
                if ($locked->verification_expires_at && $locked->verification_expires_at->isFuture()) {
                    return null;
                }

                $liveness = $this->processInspector->status(
                    $locked->verification_node_id,
                    $locked->verification_node_instance_id,
                    $locked->verification_pid,
                    $locked->verification_process_identity,
                );
                if ($liveness !== VerificationProcessInspector::DEAD) {
                    Log::warning('Expired provider verification lease was not taken over', [
                        'order_id' => $locked->id,
                        'verification_generation' => $locked->verification_generation,
                        'owner_node_id' => $locked->verification_node_id,
                        'liveness' => $liveness,
                    ]);

                    return null;
                }
            }

            $token = (string) Str::uuid();
            $generation = ((int) $locked->verification_generation) + 1;
            $pid = getmypid() ?: 0;
            $nodeId = $node['node_id'];
            $nodeInstanceId = $node['instance_id'];
            $processIdentity = $this->processInspector->currentProcessIdentity()
                ?? 'unknown:'.hash('sha256', $token);
            if ($pid <= 0 || $nodeId === '') {
                Log::error('Provider verification lease could not establish a process identity', [
                    'order_id' => $locked->id,
                ]);

                return null;
            }

            $locked->forceFill([
                'verification_token' => $token,
                'verification_generation' => $generation,
                'verification_started_at' => now(),
                'verification_expires_at' => now()->addSeconds($leaseSeconds),
                'verification_pid' => $pid,
                'verification_node_id' => $nodeId,
                'verification_node_instance_id' => $nodeInstanceId,
                'verification_process_identity' => $processIdentity,
            ])->save();

            return new VerificationLease($locked->id, $token, $generation, $nodeId, $nodeInstanceId, $pid, $processIdentity);
        });
    }

    public function releaseVerificationLease(Order $order, ?VerificationLease $lease): void
    {
        if ($lease === null) {
            return;
        }

        Order::whereKey($order->id)
            ->where('verification_token', $lease->token)
            ->where('verification_generation', $lease->generation)
            ->where('verification_node_id', $lease->nodeId)
            ->where('verification_node_instance_id', $lease->nodeInstanceId)
            ->where('verification_pid', $lease->pid)
            ->where('verification_process_identity', $lease->processIdentity)
            ->update([
                'verification_token' => null,
                'verification_expires_at' => null,
                'verification_pid' => null,
                'verification_node_id' => null,
                'verification_node_instance_id' => null,
                'verification_process_identity' => null,
            ]);
    }

    private function ownsVerificationLease(Order $order, VerificationLease $lease): bool
    {
        return $order->id === $lease->orderId
            && hash_equals((string) $order->verification_token, $lease->token)
            && (int) $order->verification_generation === $lease->generation
            && hash_equals((string) $order->verification_node_id, $lease->nodeId)
            && hash_equals((string) $order->verification_node_instance_id, $lease->nodeInstanceId)
            && (int) $order->verification_pid === $lease->pid
            && hash_equals((string) $order->verification_process_identity, $lease->processIdentity);
    }

    private function logStaleVerificationOwner(Order $order, VerificationLease $lease, string $operation): void
    {
        Log::warning('Stale verification owner rejected during '.$operation, [
            'order_id' => $order->id,
            'current_generation' => $order->verification_generation,
            'attempted_generation' => $lease->generation,
            'current_node_id' => $order->verification_node_id,
            'attempted_node_id' => $lease->nodeId,
        ]);
    }

    /**
     * Customer says they paid and gives the UTR. The order goes to review;
     * it is never marked paid until the merchant confirms the same UTR.
     */
    public function submitCustomerUtr(Order $order, string $utr): Order
    {
        $utr = $this->normalizeUtr($utr);

        DB::transaction(function () use ($order, $utr) {
            User::whereKey($order->user_id)->lockForUpdate()->firstOrFail();
            // Lock the row so concurrent submissions cannot both pass the
            // acceptsCustomerUtr / ensureUtrUnused checks simultaneously.
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();

            if (! $locked->load('paymentAccount')->acceptsCustomerUtr()) {
                throw ValidationException::withMessages(['utr' => 'UTR can no longer be submitted for this payment. Please contact the merchant.']);
            }

            $this->ensureUtrUnused($locked, $utr);

            $updated = Order::whereKey($locked->id)
                ->whereIn('status', [Order::PENDING, Order::EXPIRED])
                ->where('utr_attempts', '<', Order::MAX_UTR_ATTEMPTS)
                ->update([
                    'status' => Order::REVIEW,
                    'customer_utr' => $utr,
                    'utr_submitted_at' => now(),
                    'utr_attempts' => DB::raw('utr_attempts + 1'),
                    'review_note' => null,
                ]);
            if ($updated) {
                app(WebhookOutboxService::class)->record($locked->refresh(), 'order.under_review');
                // Immediate attention alert for this merchant's paired phones.
                MerchantMobileAlert::updateOrCreate(
                    ['order_id' => $locked->id],
                    [
                        'user_id' => $locked->user_id,
                        'alert_type' => 'utr_review',
                        'triggered_at' => now(),
                        'alert_at' => now(),
                        'acknowledged_at' => null,
                        'resolved_at' => null,
                    ]
                );
            }
        });

        return $order->refresh();
    }

    /**
     * Merchant confirms by entering the UTR and exact amount verified in their bank/UPI account.
     * Never treats matching customer-submitted UTR alone as proof of payment.
     */
    public function approveCustomerUtr(Order $order, string $bankUtr, float $receivedAmount = 0.0, string $verifiedBy = 'utr_review', ?Carbon $paidAt = null): Order
    {
        $bankUtr = $this->normalizeUtr($bankUtr);

        try {
            DB::transaction(function () use ($order, $bankUtr, $receivedAmount, $verifiedBy, $paidAt) {
                User::whereKey($order->user_id)->lockForUpdate()->firstOrFail();
                // Lock the row to prevent a concurrent approve + reject race.
                $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

                if ($locked->status !== Order::REVIEW) {
                    throw ValidationException::withMessages(['bank_utr' => 'This order is not waiting for review.']);
                }

                if (number_format($receivedAmount, 2, '.', '') !== number_format((float) $locked->amount, 2, '.', '')) {
                    throw ValidationException::withMessages(['received_amount' => 'Received amount must match the order amount exactly.']);
                }

                if (! hash_equals((string) $locked->customer_utr, $bankUtr)) {
                    throw ValidationException::withMessages(['bank_utr' => "UTR doesn't match what the customer submitted. Check your bank/UPI app again, or reject."]);
                }

                $this->ensureUtrUnused($locked, $bankUtr);

                $locked->forceFill([
                    'status' => Order::PAID,
                    'utr' => $bankUtr,
                    'verified_by' => $verifiedBy,
                    'paid_at' => $paidAt ?: now(),
                    'review_note' => null,
                    'verification_token' => null,
                    'verification_expires_at' => null,
                    'verification_pid' => null,
                    'verification_node_id' => null,
                    'verification_node_instance_id' => null,
                    'verification_process_identity' => null,
                ])->save();

                app(WebhookOutboxService::class)->record($locked, 'order.paid');
            });
        } catch (UniqueConstraintViolationException $e) {
            if (! $this->isUtrUniqueConstraintViolation($e)) {
                throw $e;
            }

            throw ValidationException::withMessages([
                'bank_utr' => 'This UTR has already been confirmed on another order.',
            ]);
        }

        MerchantMobileAlert::where('order_id', $order->id)->update(['resolved_at' => now()]);

        return $order->refresh();
    }

    /**
     * Merchant couldn't find the payment. The customer gets another chance
     * (fresh expiry window) unless they have used all attempts.
     */
    /**
     * Match a received bank-credit SMS to exactly one recent LIVE manual-UPI order.
     *
     * This is deliberately conservative: a 12-digit UPI/P2P reference and exact
     * amount are required. Only one pending manual-UPI order in the time window
     * may match. Ambiguous or absent matches are never marked paid.
     *
     * A device SMS is not a bank API or a cryptographic bank callback. The result
     * is recorded as bank_sms_listener so it remains distinguishable from PG
     * provider verification.
     *
     * @return array{status:string,order_id?:string,amount?:string,message?:string,verified_by?:string}
     */
    public function autoVerifyFromBankSms(
        User $merchant,
        string $bankUtr,
        string $receivedAmount,
        Carbon $receivedAt,
        ?string $payerName = null,
        string $verifiedBy = 'bank_sms_listener'
    ): array {
        $bankUtr = $this->normalizeUtr($bankUtr);
        if (! preg_match('/^\d{12}$/', $bankUtr)) {
            return ['status' => 'needs_review', 'message' => 'A valid 12-digit UPI/P2P bank reference was not found.'];
        }

        if (! is_numeric($receivedAmount)) {
            return ['status' => 'needs_review', 'message' => 'The received amount is missing or invalid.'];
        }
        $amount = number_format((float) $receivedAmount, 2, '.', '');
        if ((float) $amount <= 0) {
            return ['status' => 'needs_review', 'message' => 'The received amount is missing or invalid.'];
        }

        $receivedAt = $receivedAt->copy();
        if ($receivedAt->gt(now()->addMinutes(2)) || $receivedAt->lt(now()->subHours(24))) {
            return ['status' => 'needs_review', 'message' => 'The bank SMS timestamp is outside the allowed matching window.'];
        }

        return DB::transaction(function () use ($merchant, $bankUtr, $amount, $receivedAt, $payerName, $verifiedBy) {
            // Serialize mobile matching with account changes and order creation.
            User::whereKey($merchant->id)->lockForUpdate()->firstOrFail();

            // SMS does not tell us which of multiple manual VPAs received the credit.
            // Fail closed unless exactly one active manual UPI account exists, then
            // bind every candidate query to that exact payment_account_id.
            $activeAccounts = PaymentAccount::where('user_id', $merchant->id)
                ->where('provider', 'manual')
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->limit(2)
                ->get(['id']);

            if ($activeAccounts->count() !== 1) {
                return [
                    'status' => 'needs_review',
                    'message' => 'Automatic SMS matching requires exactly one active Any UPI ID account. Select one receiving account or verify this payment manually.',
                ];
            }

            $accountId = (int) $activeAccounts->first()->id;

            // A customer-submitted UTR is only eligible when it is attached to
            // an order paid into this exact active manual UPI account.
            $reviewOrders = Order::where('user_id', $merchant->id)
                ->where('payment_account_id', $accountId)
                ->where('environment', Order::LIVE)
                ->where('status', Order::REVIEW)
                ->where('customer_utr', $bankUtr)
                ->where('amount', $amount)
                ->limit(2)
                ->lockForUpdate()
                ->get();

            if ($reviewOrders->count() > 1) {
                return ['status' => 'ambiguous', 'message' => 'More than one review order contains this UTR and amount. No order was changed.'];
            }

            if ($reviewOrders->count() === 1) {
                $reviewOrder = $reviewOrders->first();
                $reviewVerifiedBy = $verifiedBy === 'bank_email_gmail' ? 'bank_email_gmail' : 'utr_review_bank_sms';
                $approved = $this->approveCustomerUtr($reviewOrder, $bankUtr, (float) $amount, $reviewVerifiedBy);
                return [
                    'status' => 'auto_verified',
                    'order_id' => $approved->order_no,
                    'amount' => $amount,
                    'verified_by' => $reviewVerifiedBy,
                    'message' => 'The authenticated bank-credit reference and exact amount matched the customer UTR on the order for the exact active Any UPI ID account.',
                ];
            }

            $used = Order::where('user_id', $merchant->id)->where('utr', $bankUtr)->first();
            if ($used) {
                if ($used->status === Order::PAID && number_format((float) $used->amount, 2, '.', '') === $amount) {
                    return [
                        'status' => 'already_verified',
                        'order_id' => $used->order_no,
                        'amount' => $amount,
                        'verified_by' => $used->verified_by ?: 'existing_payment',
                        'message' => 'This bank reference was already applied to a paid order.',
                    ];
                }
                return ['status' => 'duplicate_reference', 'message' => 'This bank reference is already used on another order.'];
            }

            $from = $receivedAt->copy()->subMinutes(15);
            $until = $receivedAt->copy()->addMinutes(2);
            $candidates = Order::where('user_id', $merchant->id)
                ->where('payment_account_id', $accountId)
                ->where('environment', Order::LIVE)
                ->where('status', Order::PENDING)
                ->where('amount', $amount)
                ->whereBetween('created_at', [$from, $until])
                ->whereHas('paymentAccount', fn ($query) => $query->where('provider', 'manual')->where('is_active', true))
                ->orderBy('created_at')
                ->lockForUpdate()
                ->limit(2)
                ->get();

            if ($candidates->isEmpty()) {
                return ['status' => 'unmatched', 'message' => 'No recent pending order for the exact active Any UPI ID account matched this amount and time.'];
            }
            if ($candidates->count() !== 1) {
                return ['status' => 'ambiguous', 'message' => 'More than one recent order for this Any UPI ID account has this amount. No order was marked paid.'];
            }

            $order = $candidates->first();
            if (! $order->paymentAccount || $order->paymentAccount->provider !== 'manual'
                || (int) $order->payment_account_id !== $accountId) {
                return ['status' => 'not_eligible', 'message' => 'The order does not belong to the exact active Any UPI ID account.'];
            }

            $this->ensureUtrUnused($order, $bankUtr);
            $sourceLabel = $verifiedBy === 'bank_email_gmail'
                ? 'authenticated bank-credit email through Gmail API'
                : 'Android bank SMS capture';
            $order->forceFill([
                'status' => Order::PAID,
                'utr' => $bankUtr,
                'provider_txn_id' => $bankUtr,
                'verified_by' => $verifiedBy,
                'paid_at' => $receivedAt,
                'review_note' => 'Matched by '.$sourceLabel.' using authenticated sender, exact amount, unique 12-digit UTR, time window and active Any UPI account. This is email/SMS evidence, not a bank-signed settlement API callback; reconcile the bank statement.',
                'verification_token' => null,
                'verification_expires_at' => null,
                'verification_pid' => null,
                'verification_node_id' => null,
                'verification_node_instance_id' => null,
                'verification_process_identity' => null,
            ])->save();

            MerchantMobileAlert::where('order_id', $order->id)->update(['resolved_at' => now()]);
            app(WebhookOutboxService::class)->record($order->refresh(), 'order.paid');

            return [
                'status' => 'auto_verified',
                'order_id' => $order->order_no,
                'amount' => $amount,
                'verified_by' => $verifiedBy,
                'message' => 'Exact amount, unique 12-digit UTR, time window and active Any UPI account matched.',
            ];
        });
    }

    /**
     * Match any authenticated provider/bank credit email to one exact LIVE Any-UPI order.
     *
     * UTR is optional:
     * - With UTR: exact UTR + exact amount + bounded event/order time.
     * - Without UTR: exact amount + bounded event/order time, but exactly one
     *   eligible LIVE manual order must exist across all active Any-UPI accounts.
     *
     * Sender/provider identity is not used to select a payment account. The
     * Gmail reader has already required Google-verified, aligned DKIM/DMARC.
     * Ambiguous, stale, duplicate or non-manual orders fail closed.
     */
    public function autoVerifyFromBankEmail(
        User $merchant,
        ?string $bankUtr,
        string $receivedAmount,
        Carbon $receivedAt
    ): array {
        $bankUtr = $bankUtr !== null && trim($bankUtr) !== ''
            ? $this->normalizeUtr($bankUtr)
            : null;

        if ($bankUtr !== null && ! preg_match('/^\d{12}$/', $bankUtr)) {
            return ['status' => 'needs_review', 'message' => 'The email reference is not a valid 12-digit UPI/RRN number.'];
        }
        if (! is_numeric($receivedAmount)) {
            return ['status' => 'needs_review', 'message' => 'The received amount is missing or invalid.'];
        }
        $amount = number_format((float) $receivedAmount, 2, '.', '');
        if ((float) $amount <= 0) {
            return ['status' => 'needs_review', 'message' => 'The received amount must be greater than zero.'];
        }

        $receivedAt = $receivedAt->copy();
        if ($receivedAt->gt(now()->addMinutes(2)) || $receivedAt->lt(now()->subHours(24))) {
            return ['status' => 'needs_review', 'message' => 'The email transaction time is outside the allowed 24-hour window.'];
        }

        // Email delivery can lag behind the actual credit. A wider 30-minute
        // lookback is safe only because the order amount must match exactly and
        // the query below must produce a single candidate.
        $minutesBefore = max(1, min(60, (int) config('gmail.match_window_minutes_before', 30)));
        $minutesAfter = max(0, min(10, (int) config('gmail.match_window_minutes_after', 2)));
        $from = $receivedAt->copy()->subMinutes($minutesBefore);
        $until = $receivedAt->copy()->addMinutes($minutesAfter);

        try {
            return DB::transaction(function () use ($merchant, $bankUtr, $amount, $receivedAt, $from, $until) {
                User::whereKey($merchant->id)->lockForUpdate()->firstOrFail();

                $hasActiveManualAccount = PaymentAccount::where('user_id', $merchant->id)
                    ->where('provider', 'manual')
                    ->where('is_active', true)
                    ->exists();
                if (! $hasActiveManualAccount) {
                    return ['status' => 'not_eligible', 'message' => 'No active Any UPI ID payment account is available for this merchant.'];
                }

                // Candidate scope deliberately includes every active manual VPA.
                // If two orders across different accounts have the same amount
                // and close creation time, they remain ambiguous.
                $base = Order::where('user_id', $merchant->id)
                    ->where('environment', Order::LIVE)
                    ->where('amount', $amount)
                    ->whereBetween('created_at', [$from, $until])
                    ->whereHas('paymentAccount', fn ($query) => $query
                        ->where('provider', 'manual')
                        ->where('is_active', true));

                if ($bankUtr !== null) {
                    $used = Order::where('user_id', $merchant->id)->where('utr', $bankUtr)->first();
                    if ($used) {
                        if ($used->status === Order::PAID
                            && number_format((float) $used->amount, 2, '.', '') === $amount) {
                            return [
                                'status' => 'already_verified',
                                'order_id' => $used->order_no,
                                'amount' => $amount,
                                'verified_by' => $used->verified_by ?: 'existing_payment',
                                'match_method' => 'utr_amount_time',
                                'message' => 'This UTR was already applied to a paid order.',
                            ];
                        }
                        return ['status' => 'duplicate_reference', 'message' => 'This UTR is already used on another order.'];
                    }

                    // Customer-entered UTR review case: require the bank email's
                    // UTR and amount to agree with the exact customer submission.
                    $reviewOrders = (clone $base)
                        ->where('status', Order::REVIEW)
                        ->where('customer_utr', $bankUtr)
                        ->orderBy('created_at')
                        ->lockForUpdate()
                        ->limit(2)
                        ->get();

                    if ($reviewOrders->count() > 1) {
                        return ['status' => 'ambiguous', 'message' => 'More than one review order contains this UTR and amount. No order was changed.'];
                    }
                    if ($reviewOrders->count() === 1) {
                        $reviewOrder = $reviewOrders->first();
                        $approved = $this->approveCustomerUtr(
                            $reviewOrder,
                            $bankUtr,
                            (float) $amount,
                            'gmail_bank_email',
                            $receivedAt
                        );
                        return [
                            'status' => 'auto_verified',
                            'order_id' => $approved->order_no,
                            'amount' => $amount,
                            'verified_by' => 'gmail_bank_email',
                            'match_method' => 'utr_amount_time',
                            'message' => 'Authenticated email UTR, exact amount and event time matched the customer UTR on one LIVE Any UPI order.',
                        ];
                    }

                    $paidByAmountTime = Order::where('user_id', $merchant->id)
                        ->where('environment', Order::LIVE)
                        ->where('status', Order::PAID)
                        ->where('amount', $amount)
                        ->whereIn('verified_by', ['gmail_amount_time', 'gmail_bank_email'])
                        ->whereBetween('paid_at', [
                            $receivedAt->copy()->subMinutes(5),
                            $receivedAt->copy()->addMinutes(5),
                        ])
                        ->whereHas('paymentAccount', fn ($query) => $query
                            ->where('provider', 'manual')
                            ->where('is_active', true))
                        ->limit(2)
                        ->get();
                    if ($paidByAmountTime->count() === 1) {
                        return [
                            'status' => 'already_verified',
                            'order_id' => $paidByAmountTime->first()->order_no,
                            'amount' => $amount,
                            'verified_by' => 'gmail_amount_time',
                            'match_method' => 'amount_time',
                            'message' => 'This amount and event time were already matched to one paid order from an authenticated Gmail credit email.',
                        ];
                    }
                    if ($paidByAmountTime->count() > 1) {
                        return ['status' => 'ambiguous', 'message' => 'Multiple already-paid orders share this amount and event time.'];
                    }

                    // A different customer-submitted UTR on another review order
                    // with the same amount/time makes the result ambiguous. Do not
                    // auto-pay a separate pending order in that situation.
                    $otherReviewOrders = (clone $base)
                        ->where('status', Order::REVIEW)
                        ->limit(2)
                        ->lockForUpdate()
                        ->get();
                    if ($otherReviewOrders->isNotEmpty()) {
                        return [
                            'status' => $otherReviewOrders->count() > 1 ? 'ambiguous' : 'needs_review',
                            'message' => 'A review order with the same amount and event time has a different or unconfirmed customer UTR. Please reconcile it manually.',
                        ];
                    }

                    $candidates = (clone $base)
                        ->where('status', Order::PENDING)
                        ->orderBy('created_at')
                        ->lockForUpdate()
                        ->limit(2)
                        ->get();
                } else {
                    // No reference in the provider email: amount + time can only
                    // auto-verify a single PENDING order. REVIEW orders usually
                    // contain a customer-submitted UTR; without a bank/email UTR
                    // there is no safe way to validate that submission, so keep
                    // such events in review instead of auto-PAID.
                    $reviewCandidates = (clone $base)
                        ->where('status', Order::REVIEW)
                        ->orderBy('created_at')
                        ->lockForUpdate()
                        ->limit(2)
                        ->get();

                    if ($reviewCandidates->isNotEmpty()) {
                        return [
                            'status' => $reviewCandidates->count() > 1 ? 'ambiguous' : 'needs_review',
                            'message' => 'A customer-submitted UTR is awaiting review. The email has no UTR, so amount/time alone cannot approve this review order.',
                        ];
                    }

                    $candidates = (clone $base)
                        ->where('status', Order::PENDING)
                        ->orderBy('created_at')
                        ->lockForUpdate()
                        ->limit(2)
                        ->get();
                }

                if ($candidates->isEmpty()) {
                    if ($bankUtr === null) {
                        $alreadyPaid = Order::where('user_id', $merchant->id)
                            ->where('environment', Order::LIVE)
                            ->where('status', Order::PAID)
                            ->where('amount', $amount)
                            ->whereIn('verified_by', ['gmail_amount_time', 'gmail_bank_email'])
                            ->whereBetween('paid_at', [
                                $receivedAt->copy()->subMinutes(5),
                                $receivedAt->copy()->addMinutes(5),
                            ])
                            ->whereHas('paymentAccount', fn ($query) => $query
                                ->where('provider', 'manual')
                                ->where('is_active', true))
                            ->limit(2)
                            ->get();
                        if ($alreadyPaid->count() === 1) {
                            return [
                                'status' => 'already_verified',
                                'order_id' => $alreadyPaid->first()->order_no,
                                'amount' => $amount,
                                'verified_by' => 'gmail_amount_time',
                                'match_method' => 'amount_time',
                                'message' => 'A unique order for this amount and event time was already verified from Gmail.',
                            ];
                        }
                        if ($alreadyPaid->count() > 1) {
                            return ['status' => 'ambiguous', 'message' => 'Multiple already-paid orders share this amount and event time.'];
                        }
                    }
                    return ['status' => 'unmatched', 'message' => 'No LIVE Any UPI order matched this exact amount and email transaction time.'];
                }
                if ($candidates->count() !== 1) {
                    return ['status' => 'ambiguous', 'message' => 'More than one LIVE Any UPI order matches this amount and time. No order was marked paid.'];
                }

                $order = Order::whereKey($candidates->first()->getKey())->lockForUpdate()->firstOrFail();
                $order->load('paymentAccount');
                if (! in_array($order->status, [Order::PENDING, Order::REVIEW], true)
                    || $order->environment !== Order::LIVE
                    || !$order->paymentAccount
                    || $order->paymentAccount->provider !== 'manual'
                    || !$order->paymentAccount->is_active
                    || number_format((float) $order->amount, 2, '.', '') !== $amount) {
                    return ['status' => 'not_eligible', 'message' => 'The matching order is no longer an active LIVE Any UPI order.'];
                }

                $matchMethod = $bankUtr !== null ? 'utr_amount_time' : 'amount_time';
                if ($bankUtr !== null) {
                    $this->ensureUtrUnused($order, $bankUtr);
                }

                $verifiedBy = $bankUtr !== null ? 'gmail_bank_email' : 'gmail_amount_time';
                $order->forceFill([
                    'status' => Order::PAID,
                    'utr' => $bankUtr,
                    'provider_txn_id' => $bankUtr,
                    'verified_by' => $verifiedBy,
                    'paid_at' => $receivedAt,
                    'review_note' => $bankUtr !== null
                        ? 'Gmail UTR match'
                        : 'Gmail amount match',
                    'verification_token' => null,
                    'verification_expires_at' => null,
                    'verification_pid' => null,
                    'verification_node_id' => null,
                    'verification_node_instance_id' => null,
                    'verification_process_identity' => null,
                ])->save();

                MerchantMobileAlert::where('order_id', $order->id)->update(['resolved_at' => now()]);
                app(WebhookOutboxService::class)->record($order->refresh(), 'order.paid');

                return [
                    'status' => 'auto_verified',
                    'order_id' => $order->order_no,
                    'amount' => $amount,
                    'verified_by' => $verifiedBy,
                    'match_method' => $matchMethod,
                    'message' => $bankUtr !== null
                        ? 'Exact UTR, amount, event time and unique LIVE Any UPI order matched.'
                        : 'Exact amount, event time and unique LIVE Any UPI order matched; no UTR was present.',
                ];
            }, 3);
        } catch (UniqueConstraintViolationException $e) {
            if (!$this->isUtrUniqueConstraintViolation($e)) {
                throw $e;
            }
            return ['status' => 'duplicate_reference', 'message' => 'This UTR has already been confirmed on another order.'];
        }
    }

    public function rejectCustomerUtr(Order $order, ?string $reason): Order
    {
        DB::transaction(function () use ($order, $reason) {
            // Lock to prevent a concurrent approve + reject race.
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();

            if ($locked->status !== Order::REVIEW) {
                throw ValidationException::withMessages(['reason' => 'This order is not waiting for review.']);
            }

            $canRetry = $locked->utr_attempts < Order::MAX_UTR_ATTEMPTS;

            Order::whereKey($locked->id)->where('status', Order::REVIEW)->update([
                'status' => $canRetry ? Order::PENDING : Order::EXPIRED,
                'review_note' => $reason ?: "UTR {$locked->customer_utr} was not found in the merchant's account.",
                'expires_at' => $canRetry ? now()->addMinutes(config('gateway.order_expiry_minutes')) : $locked->expires_at,
            ]);

            if (! $canRetry) {
                app(WebhookOutboxService::class)->record($locked->refresh(), 'order.expired');
            }
        });

        MerchantMobileAlert::where('order_id', $order->id)->update(['resolved_at' => now()]);

        return $order->refresh();
    }

    /**
     * Check if a UniqueConstraintViolationException was specifically caused by the
     * orders.user_id + orders.utr composite unique constraint.
     */
    private function isUtrUniqueConstraintViolation(UniqueConstraintViolationException $e): bool
    {
        $driverMessage = (string) ($e->errorInfo[2] ?? '');
        $message = $driverMessage !== '' ? $driverMessage : $e->getMessage();

        // MySQL: exact key name for unique(user_id, utr) on orders table
        if (str_contains($message, 'orders_user_id_utr_unique')) {
            return true;
        }

        // SQLite: exact failure of orders.user_id, orders.utr composite constraint
        if (preg_match('/UNIQUE constraint failed:\s*orders\.user_id,\s*orders\.utr/i', $message)
            || preg_match('/UNIQUE constraint failed:\s*orders\.utr,\s*orders\.user_id/i', $message)) {
            return true;
        }

        // SQLite fallback if table prefix is omitted
        if (preg_match('/UNIQUE constraint failed:\s*user_id,\s*utr/i', $message)
            || preg_match('/UNIQUE constraint failed:\s*utr,\s*user_id/i', $message)) {
            return true;
        }

        return false;
    }

    /**
     * A confirmed UTR identifies one bank transfer, so it may back only one order per merchant.
     */
    /**
     * Match a trusted, visible UPI/bank app credit notification to one unique
     * recent LIVE Any UPI ID order. No UTR is invented or stored for this path.
     * A notification preview is not a cryptographic bank callback, so the
     * matching window and single-active-manual-account requirement are strict.
     *
     * @return array{status:string,order_id?:string,amount?:string,message?:string,verified_by?:string}
     */
    public function autoVerifyFromUpiAppNotification(
        User $merchant,
        string $receivedAmount,
        Carbon $receivedAt,
        string $sourcePackage,
        string $eventId,
        ?string $sourceApp = null,
    ): array {
        $sourcePackage = strtolower(trim($sourcePackage));
        $sourceApp = trim((string) $sourceApp);
        $excludedPackages = ['com.paytm.business', 'com.bharatpe.app'];
        if (in_array($sourcePackage, $excludedPackages, true)) {
            return ['status' => 'not_eligible', 'message' => 'This merchant-provider app uses its own separate verification flow.'];
        }
        if ($sourcePackage === '' || ! preg_match('/^[a-z0-9_]+(?:\.[a-z0-9_]+)+$/', $sourcePackage)
            || in_array($sourcePackage, ['com.google.android.gm', 'com.android.systemui'], true)) {
            return ['status' => 'not_eligible', 'message' => 'This notification source is not an eligible payment application.'];
        }
        if (! preg_match('/^[a-f0-9]{64}$/', $eventId)) {
            return ['status' => 'needs_review', 'message' => 'The notification event identifier is invalid.'];
        }
        if (! is_numeric($receivedAmount) || (float) $receivedAmount <= 0) {
            return ['status' => 'needs_review', 'message' => 'The app notification amount is missing or invalid.'];
        }

        $amount = number_format((float) $receivedAmount, 2, '.', '');
        $receivedAt = $receivedAt->copy();
        if ($receivedAt->gt(now()->addMinutes(2)) || $receivedAt->lt(now()->subMinutes(30))) {
            return ['status' => 'needs_review', 'message' => 'The app notification timestamp is outside the allowed 30-minute window.'];
        }

        return DB::transaction(function () use ($merchant, $amount, $receivedAt, $sourcePackage, $sourceApp, $eventId) {
            User::whereKey($merchant->id)->lockForUpdate()->firstOrFail();

            // A notification does not reliably identify which of several VPAs
            // received the credit. Fail closed unless one active Any UPI account
            // exists, then bind the candidate query to its exact account ID.
            $activeAccounts = PaymentAccount::where('user_id', $merchant->id)
                ->where('provider', 'manual')
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->limit(2)
                ->get(['id']);

            if ($activeAccounts->count() !== 1) {
                return [
                    'status' => 'needs_review',
                    'message' => 'Automatic app-notification matching requires exactly one active Any UPI ID account. Multiple or missing accounts must be reconciled manually.',
                ];
            }
            $accountId = (int) $activeAccounts->first()->id;

            $from = $receivedAt->copy()->subMinutes(12);
            $until = $receivedAt->copy()->addMinutes(2);

            $candidates = Order::where('user_id', $merchant->id)
                ->where('payment_account_id', $accountId)
                ->where('environment', Order::LIVE)
                ->where('status', Order::PENDING)
                ->where('amount', $amount)
                ->whereBetween('created_at', [$from, $until])
                ->whereHas('paymentAccount', fn ($query) => $query
                    ->where('provider', 'manual')
                    ->where('is_active', true))
                ->orderBy('created_at')
                ->lockForUpdate()
                ->limit(2)
                ->get();

            if ($candidates->isEmpty()) {
                $alreadyPaid = Order::where('user_id', $merchant->id)
                    ->where('payment_account_id', $accountId)
                    ->where('environment', Order::LIVE)
                    ->where('status', Order::PAID)
                    ->where('amount', $amount)
                    ->where('verified_by', 'upi_app_notification')
                    ->whereBetween('paid_at', [$receivedAt->copy()->subMinutes(2), $receivedAt->copy()->addMinutes(5)])
                    ->limit(2)
                    ->get();

                if ($alreadyPaid->count() === 1) {
                    return [
                        'status' => 'already_verified',
                        'order_id' => $alreadyPaid->first()->order_no,
                        'amount' => $amount,
                        'verified_by' => 'upi_app_notification',
                        'message' => 'A unique order for this amount and account was already matched to a recent payment-app notification.',
                    ];
                }
                return ['status' => 'unmatched', 'message' => 'No pending LIVE order on the selected Any UPI account matched this amount and notification time.'];
            }
            if ($candidates->count() !== 1) {
                return ['status' => 'ambiguous', 'message' => 'More than one recent Any UPI order has the same amount. No order was changed.'];
            }

            $order = $candidates->first();
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if (! $order->isPending() || (int) $order->payment_account_id !== $accountId
                || ! $order->paymentAccount || $order->paymentAccount->provider !== 'manual'
                || ! $order->paymentAccount->is_active) {
                return ['status' => 'not_eligible', 'message' => 'The candidate order is no longer pending on the selected active Any UPI account.'];
            }

            $order->forceFill([
                'status' => Order::PAID,
                'utr' => null,
                'provider_txn_id' => null,
                'verified_by' => 'upi_app_notification',
                'paid_at' => $receivedAt,
                'review_note' => 'Matched by the Android notification from '.$sourceApp.' ('.$sourcePackage.') using the exact amount, recent posting time, and unique active Any UPI order. This is device-observed evidence, not a bank-signed API confirmation; reconcile the receiving account statement.',
                'verification_token' => null,
                'verification_expires_at' => null,
                'verification_pid' => null,
                'verification_node_id' => null,
                'verification_node_instance_id' => null,
                'verification_process_identity' => null,
            ])->save();

            MerchantMobileAlert::where('order_id', $order->id)->update(['resolved_at' => now()]);
            app(WebhookOutboxService::class)->record($order->refresh(), 'order.paid');

            return [
                'status' => 'auto_verified',
                'order_id' => $order->order_no,
                'amount' => $amount,
                'verified_by' => 'upi_app_notification',
                'message' => 'Exact amount, notification time, unique LIVE order and active Any UPI account matched.',
            ];
        });
    }

    public function ensureUtrUnused(Order $order, string $utr): void
    {
        $taken = Order::where('user_id', $order->user_id)
            ->whereKeyNot($order->id)
            ->where('utr', $utr)
            ->exists();

        if ($taken) {
            throw ValidationException::withMessages([
                'utr' => 'This UTR is already used on another order.',
                'bank_utr' => 'This UTR is already used on another order.',
            ]);
        }
    }

    public function normalizeUtr(string $utr): string
    {
        return strtoupper(preg_replace('/\s+/', '', $utr));
    }

    public function simulateSandbox(Order $order, string $outcome): Order
    {
        if (! in_array($outcome, ['success', 'failed', 'pending', 'expired', 'timeout', 'invalid_reference'], true)) {
            throw ValidationException::withMessages(['outcome' => 'Invalid sandbox outcome.']);
        }

        if ($outcome === 'invalid_reference') {
            throw ValidationException::withMessages([
                'transaction_reference' => 'The simulated transaction reference is invalid.',
            ]);
        }

        DB::transaction(function () use ($order, $outcome) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->environment !== Order::SANDBOX) {
                abort(404);
            }

            if ($locked->payment_account_id !== null) {
                $this->lockCompatibleAccount($locked);
            }

            if (! $locked->isPending() || $locked->sandbox_simulated_at !== null) {
                throw ValidationException::withMessages([
                    'outcome' => 'This test order has already been simulated.',
                ]);
            }

            $values = [
                'sandbox_simulated_at' => now(),
                'provider_response' => [
                    'simulated' => true,
                    'environment' => Order::SANDBOX,
                    'outcome' => $outcome,
                ],
                'verified_by' => 'sandbox',
            ];

            $event = match ($outcome) {
                'success' => 'order.paid',
                'failed' => 'order.failed',
                'expired' => 'order.expired',
                'timeout' => 'order.timeout',
                default => 'order.pending',
            };

            if ($outcome === 'success') {
                $values += [
                    'status' => Order::PAID,
                    'utr' => 'TEST'.strtoupper(Str::random(16)),
                    'provider_txn_id' => 'TEST_TXN_'.strtoupper(Str::random(12)),
                    'paid_at' => now(),
                ];
            } elseif ($outcome === 'failed') {
                $values['status'] = Order::FAILED;
            } elseif ($outcome === 'expired') {
                $values['status'] = Order::EXPIRED;
            }

            $locked->forceFill($values)->save();
            app(WebhookOutboxService::class)->record($locked, $event);
        });

        return $order->refresh();
    }

    /**
     * Pick the UPI account for a new order:
     * - if an explicit `payment_account_id` is supplied, that exact account must be
     *   active, Live-compatible, and within its daily limit; it is strictly validated
     *   and never silently falls back to rotation or another account;
     * - when `payment_account_id` is omitted, automatic rotation selects among active
     *   accounts with room left today: `random` picks any one, `default` prefers
     *   the default account.
     */
    private function resolveAccount(User $merchant, float $amount, ?int $accountId): PaymentAccount
    {
        if ($accountId !== null) {
            $explicit = $merchant->paymentAccounts()->whereKey($accountId)->withUsageToday()->first();

            if (! $explicit) {
                throw ValidationException::withMessages(['payment_account_id' => 'This UPI account does not exist.']);
            }

            if ($explicit->paymentEnvironment() !== Order::LIVE) {
                throw ValidationException::withMessages(['payment_account_id' => 'Live orders require a Live payment account.']);
            }

            if ($explicit->provider === 'paytm_business' && ! (bool) config('gateway.enable_paytm_business', true)) {
                throw ValidationException::withMessages(['payment_account_id' => 'Paytm for Business accounts are currently disabled by platform policy.']);
            }
            if ($explicit->provider === 'bharatpe_business' && ! (bool) config('gateway.enable_bharatpe_business', true)) {
                throw ValidationException::withMessages(['payment_account_id' => 'BharatPe for Business accounts are currently disabled by platform policy.']);
            }

            if (! $explicit->is_active) {
                throw ValidationException::withMessages(['payment_account_id' => 'The selected payment account is currently disabled.']);
            }

            if (! $explicit->canAccept($amount)) {
                throw ValidationException::withMessages(['payment_account_id' => 'The selected payment account has reached its daily limit for this amount.']);
            }

            return $explicit;
        }

        $accounts = $merchant->paymentAccounts()
            ->where('is_active', true)
            ->withUsageToday()
            ->get()
            ->filter(fn (PaymentAccount $account) => $account->paymentEnvironment() === Order::LIVE)
            ->when(! (bool) config('gateway.enable_paytm_business', true), fn ($collection) => $collection->filter(fn (PaymentAccount $a) => $a->provider !== 'paytm_business'))
            ->when(! (bool) config('gateway.enable_bharatpe_business', true), fn ($collection) => $collection->filter(fn (PaymentAccount $a) => $a->provider !== 'bharatpe_business'));

        if ($accounts->isEmpty()) {
            throw ValidationException::withMessages(['payment_account_id' => 'Add an active Live payment account before creating Live orders.']);
        }

        $available = $accounts->filter(fn (PaymentAccount $a) => $a->canAccept($amount));

        if ($available->isEmpty()) {
            throw ValidationException::withMessages(['amount' => 'All UPI accounts have reached their daily limit for this amount. Try a smaller amount or raise a limit.']);
        }

        return $merchant->rotation_mode === 'random'
            ? $available->random()
            : $available->sortBy([['is_default', 'desc'], ['id', 'asc']])->first();
    }

    private function lockCompatibleAccount(Order $order): PaymentAccount
    {
        $account = $order->paymentAccount()->lockForUpdate()->first();
        if (! $account) {
            throw ValidationException::withMessages(['payment_account_id' => 'A matching payment account is required.']);
        }
        $account->assertCompatibleWithOrder($order);
        $order->setRelation('paymentAccount', $account);

        return $account;
    }

    private function validateAccountForCheck(Order $order): void
    {
        // Refresh cached relationships before choosing an endpoint. The final
        // transition locks and validates again after the network request.
        $order->load('paymentAccount');
        if (! $order->paymentAccount) {
            throw ValidationException::withMessages(['payment_account_id' => 'A matching payment account is required.']);
        }
        $order->paymentAccount->assertCompatibleWithOrder($order);
    }
}
