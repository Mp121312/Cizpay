<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(private OrderService $orders) {}

    /**
     * Display payment checkout page.
     */
    public function show(Order $order)
    {
        $this->assertLive($order);

        if (
            ($order->isPending() && ($order->expires_at === null || $order->isPastExpiry()))
            || $order->canRecoverLatePayment()
        ) {
            $order = $this->orders->check($order);
        }

        if (
            $order->status === Order::PAID
            && ($returnUrl = $this->redirectUrl($order)) !== null
        ) {
            return redirect()->away($returnUrl);
        }

        if ($order->status === Order::PAID && auth()->check()
            && \App\Models\SubscriptionPayment::query()
                ->where('order_id', $order->id)
                ->where('user_id', auth()->id())
                ->where('status', 'paid')
                ->exists()) {
            return redirect()->route('subscription.plans')
                ->with('status', 'Payment verified. Your Grow97 subscription is now active.');
        }

        // Load required relations for payment page.
        $order->load('paymentAccount', 'user');

        $expiresAt = $order->expires_at
            ?? now()->addMinutes(
                (int) config('gateway.order_expiry_minutes', 15)
            );

        $expiresAtMs = $expiresAt->getTimestampMs();

        return view('pay', [
            'order' => $order,
            'expiresAtMs' => $expiresAtMs,
        ]);
    }

    /**
     * Polled by the checkout page every few seconds.
     */
    public function status(Order $order)
    {
        $this->assertLive($order);

        $order = $this->orders->check($order);

        return response()->json([
            'status' => $order->status,
            'redirect' => in_array(
                $order->status,
                [Order::PAID, Order::EXPIRED]
            )
                ? $this->redirectUrl($order)
                : null,
        ]);
    }

    /**
     * Customer submits the UTR after paying to a manual-verification UPI ID.
     */
    public function submitUtr(Request $request, Order $order)
    {
        $this->assertLive($order);

        $data = $request->validate([
            'utr' => [
                'required',
                'string',
                'regex:/^\s*\d{12}\s*$/',
            ],
        ], [
            'utr.regex' => 'UTR must be the 12-digit number shown in your UPI app after payment.',
        ]);

        $this->orders->submitCustomerUtr(
            $order->load('paymentAccount'),
            $data['utr']
        );

        return redirect()->route('pay.show', $order);
    }

    /**
     * Send customer to hosted PG checkout.
     * PhonePe PG / Paytm PG.
     */
    public function start(Order $order)
    {
        $this->assertLive($order);

        $order->load('paymentAccount');

        abort_unless($order->paymentAccount->isHosted(), 404);

        if ($order->isPending() && $order->expires_at === null) {
            $order = $this->orders->check($order);
        }

        if (!$order->isPending() || $order->isPastExpiry()) {
            return redirect()->route('pay.show', $order);
        }

        try {
            $checkout = DB::transaction(function () use ($order) {

                $locked = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $account = $locked->paymentAccount()
                    ->lockForUpdate()
                    ->firstOrFail();

                $account->assertCompatibleWithOrder($locked);

                abort_unless(
                    $locked->environment === Order::LIVE,
                    404
                );

                $locked->setRelation('paymentAccount', $account);

                if (
                    !$locked->isPending()
                    || $locked->expires_at === null
                    || $locked->isPastExpiry()
                ) {
                    return null;
                }

                $checkout = $locked->provider_checkout;

                if (
                    !$checkout
                    || ($checkout['expires_at'] ?? 0) <= now()->timestamp + 30
                    || ($checkout['payment_account_id'] ?? null) !== $account->id
                    || ($checkout['payment_environment'] ?? null) !== Order::LIVE
                    || ($checkout['provider'] ?? null) !== $account->provider
                ) {
                    $verifier = $locked->paymentAccount->verifier();

                    $checkout = $verifier->startCheckout(
                        $locked,
                        route('pay.return', $locked)
                    );

                    $this->validateCheckout($checkout);

                    $checkout['payment_account_id'] = $account->id;
                    $checkout['payment_environment'] = Order::LIVE;
                    $checkout['provider'] = $account->provider;

                    $locked->forceFill([
                        'provider_checkout' => $checkout,
                    ])->save();
                }

                return $checkout;
            });

        } catch (RuntimeException $e) {

            return redirect()
                ->route('pay.show', $order)
                ->withErrors([
                    'checkout' => $e->getMessage(),
                ]);
        }

        if ($checkout === null) {
            return redirect()->route('pay.show', $order);
        }

        $this->validateCheckout($checkout);

        return $checkout['type'] === 'redirect'
            ? redirect()->away($checkout['url'])
            : view('pay-redirect', [
                'order' => $order,
                'checkout' => $checkout,
            ]);
    }

    /**
     * Validate hosted payment provider response.
     */
    private function validateCheckout(array $checkout): void
    {
        if (
            !in_array($checkout['type'] ?? null, ['redirect', 'form'], true)
            || !isset($checkout['url'])
            || !filter_var($checkout['url'], FILTER_VALIDATE_URL)
            || strtolower(
                (string) parse_url($checkout['url'], PHP_URL_SCHEME)
            ) !== 'https'
        ) {
            throw new RuntimeException(
                'The payment provider returned an invalid checkout URL. Please try again.'
            );
        }

        if (
            ($checkout['type'] ?? null) === 'form'
            && !is_array($checkout['fields'] ?? null)
        ) {
            throw new RuntimeException(
                'The payment provider returned an invalid checkout response. Please try again.'
            );
        }
    }

    /**
     * The PG sends the customer back here.
     * We verify using the provider Status API.
     */
    public function return(Order $order)
    {
        $this->assertLive($order);

        $order = $this->orders->check(
            $order->load('paymentAccount'),
            force: true
        );

        if ($order->status === Order::PAID && $order->redirect_url) {

            $redirectUrl = $this->redirectUrl($order);

            if ($redirectUrl !== null) {
                return redirect()->away($redirectUrl);
            }
        }

        return redirect()->route('pay.show', $order);
    }

    /**
     * Generate a QR code for the selected non-hosted payment account.
     * Uses the Order model's UPI intent as the source of truth, then safely
     * fills missing standard fields from the selected account/order.
     * This method does not perform or alter payment verification.
     */
    public function qr(Order $order)
    {
        $this->assertLive($order);

        $order->loadMissing('paymentAccount', 'user');
        $account = $order->paymentAccount;

        // QR is only available while an order is pending.
        abort_unless($order->isPending(), 404);

        // Hosted PG accounts must use their hosted checkout flow.
        abort_unless($account && !$account->isHosted(), 404);

        // Preserve the canonical intent generated by the Order model.
        $rawIntent = trim((string) ($order->upiIntentUrl() ?? ''));
        $intentQuery = [];

        if ($rawIntent !== '') {
            $parts = parse_url($rawIntent);

            abort_unless(
                is_array($parts)
                && strtolower((string) ($parts['scheme'] ?? '')) === 'upi'
                && strtolower((string) ($parts['host'] ?? '')) === 'pay',
                422,
                'The generated payment URL is not a valid UPI payment intent.'
            );

            if (!empty($parts['query'])) {
                parse_str($parts['query'], $intentQuery);
            }
        }

        // Accept the UPI address from the generated intent or supported account fields.
        $upiId = '';
        foreach ([
            $intentQuery['pa'] ?? null,
            $account->upi_id ?? null,
            $account->vpa ?? null,
            $account->upi ?? null,
        ] as $candidate) {
            if (is_string($candidate) && trim($candidate) !== '') {
                $upiId = trim($candidate);
                break;
            }
        }

        abort_unless(
            $upiId !== '' && preg_match('/^[^@\s]+@[^@\s]+$/', $upiId) === 1,
            422,
            'A valid merchant UPI ID is required to generate the QR code.'
        );

        // Resolve merchant/payee display name.
        $payeeName = '';
        foreach ([
            $intentQuery['pn'] ?? null,
            $account->payee_name ?? null,
            $account->merchant_name ?? null,
            $account->holder_name ?? null,
        ] as $candidate) {
            if (is_string($candidate) && trim($candidate) !== '') {
                $payeeName = trim($candidate);
                break;
            }
        }

        if ($payeeName === '') {
            $payeeName = $order->user
                ? $order->user->displayName()
                : config('app.name', 'Grow97');
        }

        // Keep optional parameters generated by the existing Order intent.
        // Enforce the exact merchant, order amount and order reference.
        $params = $intentQuery;
        $params['pa'] = $upiId;
        $params['pn'] = $payeeName;
        $params['am'] = number_format((float) $order->amount, 2, '.', '');
        $params['cu'] = 'INR';
        $params['tr'] = (string) $order->order_no;

        if (!isset($params['tn']) || trim((string) $params['tn']) === '') {
            $params['tn'] = 'Payment '.$order->order_no;
        }

        // Preserve account-level merchant metadata when it was not present
        // in the Order model's original intent.
        if (!isset($params['mc']) || trim((string) $params['mc']) === '') {
            $merchantCode = $account->merchant_code ?? $account->mcc ?? null;
            if (is_string($merchantCode) || is_numeric($merchantCode)) {
                if (trim((string) $merchantCode) !== '') {
                    $params['mc'] = (string) $merchantCode;
                }
            }
        }

        if (!isset($params['sign']) || trim((string) $params['sign']) === '') {
            $signature = $account->signature ?? $account->sign ?? null;
            if (is_string($signature) && trim($signature) !== '') {
                $params['sign'] = trim($signature);
            }
        }

        // Rebuild a canonical UPI URI. Do not add invented merchant credentials.
        $upiIntentUrl = 'upi://pay?'.http_build_query(
            $params,
            '',
            '&',
            PHP_QUERY_RFC3986
        );

        try {
            $writer = new Writer(
                new ImageRenderer(
                    new RendererStyle(320, 1),
                    new SvgImageBackEnd()
                )
            );

            $svg = $writer->writeString($upiIntentUrl);

            // BaconQrCode may emit leading whitespace before the XML declaration.
            // XML declarations must be at the very beginning of an XML document.
            $svg = preg_replace('/^\xEF\xBB\xBF/', '', $svg) ?? $svg;
            $svg = ltrim($svg, " \t\n\r\0\x0B");

            // An XML declaration is optional for SVG; removing it avoids browser
            // parsing failures if the renderer included any unexpected prefix.
            $svg = preg_replace('/^<\?xml\b[^?]*\?>\s*/i', '', $svg, 1) ?? $svg;
            $svg = ltrim($svg, " \t\n\r\0\x0B");

            // Validate the actual response as XML before sending it to the browser.
            $previousLibxmlMode = libxml_use_internal_errors(true);
            $xml = simplexml_load_string($svg, \SimpleXMLElement::class, LIBXML_NONET);
            $xmlErrors = libxml_get_errors();
            libxml_clear_errors();
            libxml_use_internal_errors($previousLibxmlMode);

            if ($xml === false || strtolower($xml->getName()) !== 'svg') {
                \Illuminate\Support\Facades\Log::error(
                    'Grow97 payment QR SVG validation failed',
                    [
                        'order_id' => $order->order_no,
                        'payment_account_id' => $account->id,
                        'xml_errors' => array_map(
                            fn ($error) => trim($error->message),
                            $xmlErrors
                        ),
                    ]
                );

                abort(500, 'Unable to generate a valid QR image.');
            }

            return response($svg, 200, [
                'Content-Type' => 'image/svg+xml; charset=UTF-8',
                'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
                'Pragma' => 'no-cache',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        } catch (RuntimeException $error) {
            throw $error;
        } catch (\Throwable $error) {
            \Illuminate\Support\Facades\Log::error(
                'Grow97 payment QR generation failed',
                [
                    'order_id' => $order->order_no,
                    'payment_account_id' => $account->id,
                    'exception' => get_class($error),
                    'message' => $error->getMessage(),
                ]
            );

            abort(500, 'QR generation failed. Please contact the merchant.');
        }
    }

    /**
     * Build the redirect URL.
     * Re-validates the host allowlist at redirect time.
     */
    private function redirectUrl(Order $order): ?string
    {
        if (!$order->redirect_url) {
            return null;
        }

        // Re-check at redirect time.
        $merchant = $order->user ?? $order->load('user')->user;

        if (!$merchant->isRedirectUrlAllowed($order->redirect_url)) {
            return null;
        }

        // Only allow HTTPS unless explicitly configured otherwise.
        $scheme = strtolower(
            parse_url($order->redirect_url, PHP_URL_SCHEME) ?? ''
        );

        if (
            $scheme === 'http'
            && !config('gateway.allow_insecure_redirects', false)
        ) {
            return null;
        }

        $separator = str_contains($order->redirect_url, '?')
            ? '&'
            : '?';

        return $order->redirect_url . $separator . http_build_query([
            'order_id' => $order->order_no,
            'client_order_id' => $order->client_order_id,
            'status' => $order->status,
        ]);
    }

    /**
     * Verify live order and matching payment account.
     */
    private function assertLive(Order $order): void
    {
        abort_unless(
            $order->environment === Order::LIVE,
            404
        );

        $order->load('paymentAccount');

        abort_unless(
            $order->paymentAccount,
            422,
            'A matching payment account is required.'
        );

        $order->paymentAccount->assertCompatibleWithOrder($order);
    }
}
