<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\SubscriptionService;

class OrderObserver
{
    public function updated(Order $order): void
    {
        if (! $order->wasChanged('status') || $order->status !== Order::PAID) {
            return;
        }

        app(SubscriptionService::class)->activateFromPaidOrder($order);
    }
}
