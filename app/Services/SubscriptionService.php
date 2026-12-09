<?php

namespace App\Services;

use App\Models\MerchantSubscription;
use App\Models\Order;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    /**
     * Activate a subscription only when the linked platform order has been
     * marked PAID by the existing verified payment flow.
     */
    public function activateFromPaidOrder(Order $order): void
    {
        if ($order->status !== Order::PAID || $order->environment !== Order::LIVE) {
            return;
        }

        DB::transaction(function () use ($order): void {
            $purchase = SubscriptionPayment::query()
                ->where('order_id', $order->id)
                ->lockForUpdate()
                ->first();

            if (! $purchase || $purchase->status === 'paid') {
                return;
            }

            $user = User::query()->whereKey($purchase->user_id)->lockForUpdate()->first();
            if (! $user || $user->isAdmin()) {
                return;
            }

            $subscription = MerchantSubscription::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            $now = now();
            $stillActive = $subscription
                && $subscription->status === 'active'
                && $subscription->ends_at
                && $subscription->ends_at->isFuture();

            // Renewals purchased before expiry are added after the current end
            // date. If a merchant pays during the free trial, the paid plan starts
            // immediately after the trial rather than consuming remaining trial days.
            // Expired/new accounts start from the verified payment time.
            $baseDate = $stillActive ? $subscription->ends_at->copy() : $now->copy();
            $newStart = $stillActive
                ? ($subscription->plan_key === 'trial'
                    ? $baseDate->copy()
                    : ($subscription->starts_at ?: $now))
                : $now;
            $newEnd = $baseDate->addMonthsNoOverflow((int) $purchase->duration_months);

            if (! $subscription) {
                $subscription = new MerchantSubscription(['user_id' => $user->id]);
            }

            $subscription->fill([
                'plan_key' => $purchase->plan_key,
                'plan_name' => $purchase->plan_name,
                'amount' => $purchase->amount,
                'status' => 'active',
                'starts_at' => $newStart,
                'ends_at' => $newEnd,
                'last_order_id' => $order->id,
            ])->save();

            $purchase->forceFill([
                'status' => 'paid',
                'paid_at' => $order->paid_at ?: $now,
            ])->save();
        });
    }
}
