<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    /**
     * Display subscription plans and payment history.
     *
     * Admin can view the plans page.
     * Admin does not need to purchase a subscription.
     */
    public function plans(Request $request)
    {
        $user = $request->user();

        // Admin dashboard redirect removed.
        // Admin can now view the subscription plans page.

        $subscription = $user->subscription;
        $isActive = $user->hasActiveSubscription();

        $history = $user->subscriptionPayments()
            ->with('order')
            ->latest()
            ->limit(10)
            ->get();

        return view('subscription.plans', [
            'plans' => config('subscriptions.plans', []),
            'subscription' => $subscription,
            'isActive' => $isActive,
            'history' => $history,
        ]);
    }

    /**
     * Create subscription payment through platform admin's LIVE account.
     */
    public function checkout(
        Request $request,
        string $plan,
        OrderService $orders
    ) {
        $buyer = $request->user();

        // Admin does not need to purchase a subscription.
        if ($buyer->isAdmin()) {
            return redirect()->route('dashboard');
        }

        $plans = config('subscriptions.plans', []);

        abort_unless(isset($plans[$plan]), 404);

        $selected = $plans[$plan];

        // Find the active platform admin.
        $platformAdmin = User::query()
            ->where('role', 'admin')
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        if (! $platformAdmin) {
            return back()->withErrors([
                'subscription' => 'The platform payment account is not configured. Please contact Grow97 support.',
            ]);
        }

        // Create the subscription order and payment record.
        $order = DB::transaction(function () use (
            $orders,
            $platformAdmin,
            $buyer,
            $plan,
            $selected
        ) {
            $clientOrderId = 'PLAN'.$buyer->id.Str::upper(
                Str::random(12)
            );

            // Create payment order using the platform admin's account.
            $order = $orders->create($platformAdmin, [
                'amount' => $selected['price'],
                'client_order_id' => $clientOrderId,
                'customer_name' => mb_substr(
                    $buyer->displayName(),
                    0,
                    100
                ),
                'customer_email' => $buyer->email,
                'customer_mobile' => $buyer->phone,
                'note' => 'Grow97 '.$selected['name'].' plan',
            ]);

            // Save subscription payment as pending.
            SubscriptionPayment::create([
                'user_id' => $buyer->id,
                'order_id' => $order->id,
                'plan_key' => $plan,
                'plan_name' => $selected['name'],
                'duration_months' => $selected['months'],
                'amount' => $selected['price'],
                'status' => 'pending',
            ]);

            return $order;
        });

        // Redirect customer to the existing Grow97 checkout.
        return redirect()->route('pay.show', $order);
    }
}