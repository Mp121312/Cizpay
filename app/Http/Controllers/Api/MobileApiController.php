<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MerchantMobileAlert;
use App\Models\MerchantMobileDevice;
use App\Models\MerchantMobileNotification;
use App\Models\MerchantMobilePairCode;
use App\Models\MerchantGmailConnection;
use App\Services\GmailMailboxReader;
use App\Models\Order;
use App\Services\OrderService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class MobileApiController extends Controller
{
    /**
     * Android API for Grow97 PayBridge.
     *
     * Important boundaries:
     * - Mobile-observer auto matching is limited to LIVE manual/Any UPI orders.
     * - Paytm Merchant, BharatPe and hosted payment-gateway flows are not routed here.
     * - SMS sender IDs are NOT allowlisted. The Android Messages package is checked,
     *   then the incoming-credit text, amount and numeric 12-digit UTR are validated.
     * - UPI-app notifications are matched by amount + received time and a unique order;
     *   no UTR is fabricated or required for that source.
     * - Gmail previews are review-only.
     */
    public function __construct(private OrderService $orders)
    {
    }

    public function pair(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'size:8'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $plainCode = strtoupper(trim($data['code']));
        $deviceToken = bin2hex(random_bytes(32));

        $device = DB::transaction(function () use ($plainCode, $data, $deviceToken) {
            $pair = MerchantMobilePairCode::where('code_hash', hash('sha256', $plainCode))
                ->whereNull('used_at')
                ->where('expires_at', '>', now())
                ->lockForUpdate()
                ->first();

            if (! $pair) {
                throw ValidationException::withMessages([
                    'code' => 'Pairing code is invalid, expired, or already used. Generate a new code from your Grow97 dashboard.',
                ]);
            }

            $merchant = $pair->user;
            if (! $merchant || ! $merchant->is_active || $merchant->isAdmin() || ! $merchant->hasActiveSubscription()) {
                throw ValidationException::withMessages([
                    'code' => 'This merchant account is not eligible for mobile pairing.',
                ]);
            }

            $pair->forceFill(['used_at' => now()])->save();

            return MerchantMobileDevice::create([
                'user_id' => $merchant->id,
                'device_name' => $data['device_name'] ?: 'Android device',
                'token_hash' => hash('sha256', $deviceToken),
                'last_seen_at' => now(),
            ]);
        });

        return response()->json([
            'success' => true,
            'device_token' => $deviceToken,
            'device_id' => $device->id,
            'device' => [
                'id' => $device->id,
                'auto_verify_enabled' => (bool) $device->auto_verify_enabled,
            ],
            'merchant' => [
                'id' => $device->user->id,
                'name' => $device->user->displayName(),
                'email' => $device->user->email,
            ],
        ], 201);
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        $device = $request->attributes->get('mobile_device');

        // All app views and counters are limited to LIVE Any UPI ID/manual orders.
        $orders = $user->orders()
            ->where('environment', Order::LIVE)
            ->whereHas('paymentAccount', fn ($query) => $query->where('provider', 'manual'));

        $recentOrders = (clone $orders)
            ->latest('created_at')
            ->limit(20)
            ->get(['id', 'order_no', 'amount', 'status', 'customer_name', 'created_at', 'updated_at']);

        return response()->json([
            'success' => true,
            'merchant' => [
                'name' => $user->displayName(),
                'email' => $user->email,
            ],
            'counts' => [
                'pending' => (clone $orders)->where('status', Order::PENDING)->count(),
                'review' => (clone $orders)->where('status', Order::REVIEW)->count(),
                'paid_today' => (clone $orders)->where('status', Order::PAID)
                    ->whereDate('paid_at', today())->count(),
            ],
            'recent_orders' => $recentOrders->map(fn ($order) => [
                'id' => $order->id,
                'order_id' => $order->order_no,
                'amount' => (string) $order->amount,
                'status' => $order->status,
                'customer_name' => $order->customer_name ?: 'Customer',
                'created_at' => $order->created_at?->toIso8601String(),
                'updated_at' => $order->updated_at?->toIso8601String(),
            ])->values(),
            'device' => [
                'id' => $device?->id,
                'name' => $device?->device_name,
                'auto_verify_enabled' => (bool) ($device?->auto_verify_enabled ?? false),
            ],
            'server_time' => now()->toIso8601String(),
        ]);
    }

    /**
     * Discover pending LIVE manual-UPI orders for the app's attention alerts.
     */
    public function alerts(Request $request)
    {
        $user = $request->user();

        $manualLiveOrders = $user->orders()
            ->where('environment', Order::LIVE)
            ->whereHas('paymentAccount', fn ($query) => $query->where('provider', 'manual'));

        // Immediate alert when a customer submits a UTR and the order enters REVIEW.
        $reviewOrders = (clone $manualLiveOrders)
            ->where('status', Order::REVIEW)
            ->get(['id', 'user_id', 'status', 'created_at', 'updated_at', 'utr_submitted_at']);

        foreach ($reviewOrders as $order) {
            $alert = MerchantMobileAlert::firstOrNew(['order_id' => $order->id]);
            $changedToReview = ! $alert->exists
                || $alert->alert_type !== 'utr_review'
                || $alert->resolved_at !== null;

            $alert->user_id = $user->id;
            $alert->alert_type = 'utr_review';
            $alert->triggered_at = $order->utr_submitted_at ?: $order->updated_at ?: now();
            $alert->alert_at = $order->utr_submitted_at ?: $order->updated_at ?: now();
            $alert->resolved_at = null;
            if ($changedToReview) {
                $alert->acknowledged_at = null;
            }
            $alert->save();
        }

        // Create a pending alert only after the order has remained pending for 30 seconds.
        $pendingOrders = (clone $manualLiveOrders)
            ->where('status', Order::PENDING)
            ->where('created_at', '<=', now()->subSeconds(30))
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->orderBy('created_at')
            ->limit(100)
            ->get(['id', 'user_id', 'status', 'created_at']);

        foreach ($pendingOrders as $order) {
            $alert = MerchantMobileAlert::firstOrNew(['order_id' => $order->id]);
            $needsNewAlert = ! $alert->exists
                || $alert->alert_type !== 'pending_payment'
                || $alert->resolved_at !== null;

            if ($needsNewAlert) {
                $alert->user_id = $user->id;
                $alert->alert_type = 'pending_payment';
                $alert->triggered_at = $order->created_at ?: now();
                $alert->alert_at = ($order->created_at ?: now())->copy()->addSeconds(30);
                $alert->acknowledged_at = null;
                $alert->resolved_at = null;
                $alert->save();
            }
        }

        // Clear stale alerts for paid, expired, deleted or non-manual orders.
        MerchantMobileAlert::where('user_id', $user->id)
            ->whereNull('resolved_at')
            ->whereDoesntHave('order', function ($query) {
                $query->where('environment', Order::LIVE)
                    ->whereIn('status', [Order::PENDING, Order::REVIEW])
                    ->whereHas('paymentAccount', fn ($account) => $account->where('provider', 'manual'));
            })
            ->update(['resolved_at' => now()]);

        $alerts = MerchantMobileAlert::with(['order.paymentAccount'])
            ->where('user_id', $user->id)
            ->whereNull('acknowledged_at')
            ->whereNull('resolved_at')
            ->where(function ($query) {
                $query->where('alert_type', 'utr_review')
                    ->orWhere(function ($pending) {
                        $pending->where('alert_type', 'pending_payment')
                            ->where('alert_at', '<=', now());
                    });
            })
            ->whereHas('order', fn ($query) => $query
                ->whereIn('status', [Order::PENDING, Order::REVIEW])
                ->where('environment', Order::LIVE)
                ->whereHas('paymentAccount', fn ($account) => $account->where('provider', 'manual')))
            ->orderBy('alert_at')
            ->limit(50)
            ->get()
            ->map(function ($alert) {
                $order = $alert->order;

                return [
                    'id' => $alert->id,
                    'type' => $alert->alert_type,
                    'triggered_at' => $alert->triggered_at?->toIso8601String(),
                    'alert_at' => $alert->alert_at?->toIso8601String(),
                    'order' => [
                        'order_id' => $order->order_no,
                        'amount' => (string) $order->amount,
                        'status' => $order->status,
                        'customer_name' => $order->customer_name ?: 'Customer',
                        'customer_mobile' => $order->customer_mobile,
                        'submitted_utr_last4' => $order->customer_utr ? substr($order->customer_utr, -4) : null,
                        'payment_account' => $order->paymentAccount?->payee_name,
                    ],
                ];
            })->values();

        return response()->json(['success' => true, 'alerts' => $alerts]);
    }

    public function acknowledge(Request $request, int $alert)
    {
        $row = MerchantMobileAlert::where('id', $alert)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $row->forceFill(['acknowledged_at' => now()])->save();

        return response()->json(['success' => true]);
    }

    public function approveUtr(Request $request, string $orderNo)
    {
        $order = $request->user()->orders()
            ->where('environment', Order::LIVE)
            ->where('order_no', $orderNo)
            ->firstOrFail();

        $data = $request->validate([
            'bank_utr' => ['required', 'string', 'regex:/^\d{12}$/'],
            'received_amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $this->orders->approveCustomerUtr($order, $data['bank_utr'], (float) $data['received_amount']);
        MerchantMobileAlert::where('order_id', $order->id)->update(['resolved_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Bank-verified UTR approved. Payment marked as paid.',
        ]);
    }

    public function rejectUtr(Request $request, string $orderNo)
    {
        $order = $request->user()->orders()
            ->where('environment', Order::LIVE)
            ->where('order_no', $orderNo)
            ->firstOrFail();

        $data = $request->validate(['reason' => ['nullable', 'string', 'max:150']]);
        $updated = $this->orders->rejectCustomerUtr($order, $data['reason'] ?? null);
        MerchantMobileAlert::where('order_id', $order->id)->update(['resolved_at' => now()]);

        return response()->json(['success' => true, 'status' => $updated->status]);
    }

    public function recheck(Request $request, string $orderNo)
    {
        $order = $request->user()->orders()
            ->where('environment', Order::LIVE)
            ->where('order_no', $orderNo)
            ->firstOrFail();

        $updated = $this->orders->check($order, true);

        return response()->json(['success' => true, 'data' => $updated->toApiArray()]);
    }

    public function notifications(Request $request)
    {
        $items = MerchantMobileNotification::where('user_id', $request->user()->id)
            ->latest('received_at')
            ->limit(40)
            ->get();

        return response()->json(['success' => true, 'notifications' => $items]);
    }

    /**
     * Receive a redacted SMS / UPI-app / Gmail-preview event from PayBridge.
     * Matching is performed only against LIVE manual (Any UPI ID) orders.
     */
    public function storeNotification(Request $request)
    {
        $data = $request->validate([
            'event_id' => ['required', 'string', 'regex:/^[a-f0-9]{64}$/'],
            'source_package' => ['required', 'string', 'max:190'],
            'source_app' => ['nullable', 'string', 'max:100'],
            'title' => ['nullable', 'string', 'max:300'],
            'body' => ['nullable', 'string', 'max:2000'],
            'received_at' => ['nullable', 'date'],
            'source_type' => ['nullable', 'string', 'in:sms,upi_notification,gmail_preview,gmail_full'],
            'direction' => ['nullable', 'string', 'in:credit,informational'],
            'amount' => ['nullable', 'numeric', 'min:0.01', 'max:10000000'],
            'transaction_reference' => ['nullable', 'string', 'max:40'],
            'payer_name' => ['nullable', 'string', 'max:100'],
            'auto_verify_eligible' => ['nullable', 'boolean'],
        ]);

        $device = $request->attributes->get('mobile_device');
        if (! $device) {
            return response()->json([
                'success' => false,
                'message' => 'Paired mobile device was not attached to this request.',
            ], 401);
        }

        $body = trim((string) ($data['body'] ?? ''));
        $title = trim((string) ($data['title'] ?? ''));

        // Never store or process OTP / password / PIN notifications as payment events.
        if (preg_match(
            '/\b(otp|one[- ]?time password|verification code|login code|passcode|password|pin|cvv|security code)\b|ओटीपी|पासवर्ड|पिन|सत्यापन कोड/i',
            $title.' '.$body
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Sensitive notification content was filtered.',
                'match' => [
                    'status' => 'not_eligible',
                    'message' => 'Sensitive notification content is not accepted.',
                ],
            ], 422);
        }

        $sourceType = $data['source_type'] ?? 'unknown';
        $direction = $data['direction'] ?? 'informational';
        $receivedAt = isset($data['received_at']) ? Carbon::parse($data['received_at']) : now();
        $amount = isset($data['amount'])
            ? number_format((float) $data['amount'], 2, '.', '')
            : null;
        $reference = strtoupper(preg_replace('/\s+/', '', (string) ($data['transaction_reference'] ?? '')));
        $payerName = $data['payer_name'] ?? null;
        $autoEligible = (bool) ($data['auto_verify_eligible'] ?? false);
        $sourcePackage = strtolower(trim($data['source_package']));

        // Prefer the explicit 12-digit field, but also extract the standard bank
        // SMS form from the app's normalized body. Reject conflicting references.
        $bodyReference = null;
        if (preg_match('/\bUPI\/(?:P2P|CR|CREDIT)\/(\d{12})\b/i', $body, $referenceMatch)) {
            $bodyReference = $referenceMatch[1];
        }

        if ($sourceType === 'sms') {
            if ($reference !== '' && ! preg_match('/^\d{12}$/', $reference)) {
                $reference = '';
            }
            if ($bodyReference !== null) {
                if ($reference !== '' && $reference !== $bodyReference) {
                    $reference = '';
                } elseif ($reference === '') {
                    $reference = $bodyReference;
                }
            }
        } elseif ($sourceType === 'upi_notification') {
            // UPI-app notifications are amount + notification-time only; never use a UTR.
            $reference = '';
        }

        // These are Android SMS/Messages application package IDs, not bank sender IDs.
        // Any sender ID delivered through one of these apps is accepted for parsing.
        $messagePackages = [
            'com.android.mms',
            'com.google.android.apps.messaging',
            'com.coloros.mms',
            'com.oppo.messaging',
            'com.samsung.android.messaging',
            'com.miui.sms',
            'com.oneplus.mms',
            'com.huawei.messaging',
        ];

        // The UPI-app allowlist remains independent from the SMS sender rule.
        $upiAndBankPackages = [
            'com.google.android.apps.nbu.paisa.user',
            'com.phonepe.app', 'com.phonepe.app.business',
            'net.one97.paytm',
            'in.org.npci.upiapp', 'com.sbi.sbipay',
            'com.csam.icici.bank.imobile', 'com.snapwork.hdfc',
            'com.axis.mobile', 'com.kotak.bank.mobile',
            'com.bankofbaroda.mpassbook', 'com.pnb.pnbone',
            'com.canarabank.mobility', 'com.unionbank.ecommerce.mobile.android',
            'com.idfcfirstbank.optimus', 'com.federalbank.mfi',
            'com.indusind.mobile', 'com.mobikwik_new',
            'com.freecharge.android', 'com.amazon.mshop.android.shopping',
            'com.dreamplug.androidapp', 'com.cred.club', 'com.payzapp',
            'com.jupiter.money', 'com.sliceit', 'com.sbm.mobilebanking',
        ];

        // Include the Android app's normalized phrase "incoming bank credit".
        $content = $title.' '.$body;
        $isCredit = preg_match(
            '/\b(incoming bank credit|incoming UPI app credit|bank credit|received|credited|deposited|credit alert|payment received|money received|funds received|added to your account)\b|जमा|प्राप्त|क्रेडिट|पैसे आए/i',
            $content
        ) === 1;
        $isDebit = preg_match(
            '/\b(debited?|debit alert|sent to|paid to|you paid|withdrawn|withdrawal|transfer to|payment sent|refund(?:ed)?|reversal|reversed|failed|failure|declined|cancelled|canceled|unsuccessful)\b|राशि भेजी|भुगतान किया|विफल|असफल|वापस किया/i',
            $content
        ) === 1;

        // Persist and match inside one DB transaction. The unique composite index
        // uq_mmn_device_event (device_id, event_id) is also required to close the
        // concurrent first-insert race.
        return DB::transaction(function () use (
            $request,
            $device,
            $data,
            $sourceType,
            $sourcePackage,
            $direction,
            $receivedAt,
            $amount,
            $reference,
            $payerName,
            $autoEligible,
            $title,
            $body,
            $isCredit,
            $isDebit,
            $messagePackages,
            $upiAndBankPackages
        ) {
            // A previously verified event is idempotent: return its stored result
            // and do not call OrderService a second time.
            $existing = MerchantMobileNotification::where('device_id', $device->id)
                ->where('event_id', $data['event_id'])
                ->lockForUpdate()
                ->first();

            if ($existing && in_array($existing->match_status, ['auto_verified', 'already_verified'], true)
            && $existing->matched_order_no) {
            return response()->json([
                'success' => true,
                'notification_id' => $existing->id,
                'match' => [
                    'status' => 'already_verified',
                    'order_id' => $existing->matched_order_no,
                    'amount' => $existing->amount !== null ? (string) $existing->amount : $amount,
                    'verified_by' => 'existing_notification_event',
                    'message' => 'This notification event was already matched to a paid order.',
                ],
            ], 202);
            }

            $match = [
            'status' => 'awaiting_verification',
            'message' => 'Notification received; no automatic matching rule was selected.',
            ];

            if ($sourceType === 'sms') {
            if (! in_array($sourcePackage, $messagePackages, true)) {
                $match = [
                    'status' => 'not_eligible',
                    'message' => 'The source is not a recognised Android SMS/Messages application. Bank sender IDs are not restricted.',
                ];
            } elseif ($direction !== 'credit' || ! $isCredit || $isDebit) {
                $match = [
                    'status' => 'needs_review',
                    'message' => 'SMS was received, but incoming-credit wording was not confirmed.',
                ];
            } elseif ($amount === null) {
                $match = [
                    'status' => 'needs_review',
                    'message' => 'Incoming-credit SMS did not contain a valid exact amount.',
                ];
            } elseif (! preg_match('/^\d{12}$/', $reference)) {
                $match = [
                    'status' => 'needs_review',
                    'message' => 'Incoming-credit SMS did not contain a valid numeric 12-digit UPI reference.',
                ];
            } elseif (! $autoEligible) {
                $match = [
                    'status' => 'needs_review',
                    'message' => 'The Android parser did not mark this SMS as eligible for auto matching.',
                ];
            } elseif (! (bool) $device->auto_verify_enabled) {
                $match = [
                    'status' => 'auto_match_disabled',
                    'message' => 'Safe auto verification is OFF for this device. No order was changed.',
                ];
            } else {
                // OrderService must independently enforce: unique 12-digit UTR,
                // exact amount, one LIVE manual order and no prior UTR reuse.
                $match = $this->orders->autoVerifyFromBankSms(
                    $request->user(),
                    $reference,
                    $amount,
                    $receivedAt,
                    $payerName
                );
            }
            } elseif ($sourceType === 'upi_notification') {
            $sourceApp = trim((string) ($data['source_app'] ?? ''));
            $sourceDescriptor = $sourcePackage.' '.$sourceApp;
            $excludedBusinessSource = in_array($sourcePackage, ['com.paytm.business', 'com.bharatpe.app'], true);
            $paymentAppCandidate = in_array($sourcePackage, $upiAndBankPackages, true)
                || preg_match('/(upi|bank|pay|payment|wallet|merchant|business|finance)/i', $sourceDescriptor) === 1
                // Newly released/unknown apps are accepted only when the app-side
                // parser found explicit incoming-credit wording and an exact amount.
                || ($isCredit && $autoEligible);

            if ($excludedBusinessSource) {
                $match = [
                    'status' => 'not_eligible',
                    'message' => 'Paytm Business and BharatPe Business notifications use their separate verification integrations.',
                ];
            } elseif (! $paymentAppCandidate) {
                $match = [
                    'status' => 'not_eligible',
                    'message' => 'This app is not identified as a bank, UPI, wallet or merchant payment source.',
                ];
            } elseif ($direction !== 'credit' || ! $isCredit || $isDebit || $amount === null || ! $autoEligible) {
                $match = [
                    'status' => 'needs_review',
                    'message' => 'The app notification did not contain a clear incoming-credit candidate and exact amount.',
                ];
            } elseif (! (bool) $device->auto_verify_enabled) {
                $match = [
                    'status' => 'auto_match_disabled',
                    'message' => 'Safe auto verification is OFF for this device. No order was changed.',
                ];
            } else {
                // UPI app notifications are the primary channel. The server still
                // requires one active Any UPI account and exactly one recent order
                // matching the amount and Android posting time. No UTR is invented.
                $match = $this->orders->autoVerifyFromUpiAppNotification(
                    $request->user(),
                    $amount,
                    $receivedAt,
                    $sourcePackage,
                    $data['event_id'],
                    $sourceApp
                );
            }
            } elseif ($sourceType === 'gmail_preview' || $sourceType === 'gmail_full') {
            $match = [
                'status' => 'review_only',
                'message' => 'Gmail messages are parsed from the connected mailbox and saved for manual review; email alone never marks an order PAID.',
            ];
            }

            // Persist even review/rejected candidates so the dashboard can explain why
            // a payment did not auto-verify. forceFill is used only with this validated
            // server-built whitelist of columns.
            $notification = $existing ?: new MerchantMobileNotification();
            $notification->forceFill([
            'user_id' => $request->user()->id,
            'device_id' => $device->id,
            'event_id' => $data['event_id'],
            'source_package' => $sourcePackage,
            'source_app' => $data['source_app'] ?? null,
            'title' => $title,
            'body' => $body,
            'received_at' => $receivedAt,
            'source_type' => $sourceType,
            'direction' => $direction,
            'amount' => $amount,
            'transaction_reference' => $reference !== '' ? $reference : null,
            'payer_name' => $payerName,
            'match_status' => $match['status'] ?? 'unmatched',
            'matched_order_no' => $match['order_id'] ?? null,
            'match_note' => isset($match['message']) ? mb_substr((string) $match['message'], 0, 180) : null,
            ])->save();

            return response()->json([
                'success' => true,
                'notification_id' => $notification->id,
                'match' => $match,
            ], 202);
        }, 3);
    }

    /** Public OAuth configuration for the already-paired PayBridge app. */
    public function gmailConfig(Request $request)
    {
        $device = $request->attributes->get('mobile_device');
        if (! $device) return response()->json(['success' => false, 'message' => 'Paired device not found.'], 401);

        return response()->json([
            'success' => true,
            'configured' => (bool) config('gmail.client_id') && (bool) config('gmail.client_secret'),
            'web_client_id' => (string) config('gmail.client_id'),
            'scope' => (string) config('gmail.scope'),
        ]);
    }

    /** Exchange Google's one-time server authorization code and encrypt the refresh token. */
    public function gmailConnect(Request $request)
    {
        $data = $request->validate([
            'authorization_code' => ['required', 'string', 'min:10', 'max:4096'],
        ]);
        $device = $request->attributes->get('mobile_device');
        if (! $device) return response()->json(['success' => false, 'message' => 'Paired device not found.'], 401);

        $clientId = (string) config('gmail.client_id');
        $clientSecret = (string) config('gmail.client_secret');
        if ($clientId === '' || $clientSecret === '') {
            return response()->json(['success' => false, 'message' => 'Gmail OAuth is not configured on the Grow97 server.'], 503);
        }

        $exchange = Http::asForm()->timeout(25)->post('https://oauth2.googleapis.com/token', [
            'code' => $data['authorization_code'],
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'grant_type' => 'authorization_code',
            // AuthorizationClient issues the server auth code for the Android app;
            // Google documents an empty redirect URI for the no-web-client flow.
            'redirect_uri' => '',
        ]);
        if (! $exchange->successful() || ! $exchange->json('access_token')) {
            return response()->json(['success' => false, 'message' => 'Google rejected the authorization code. Start Connect Gmail again.'], 422);
        }

        $existing = MerchantGmailConnection::where('user_id', $request->user()->id)
            ->where('device_id', $device->id)->first();
        $refreshToken = (string) ($exchange->json('refresh_token') ?: ($existing?->refresh_token ?? ''));
        if ($refreshToken === '') {
            return response()->json(['success' => false, 'message' => 'Google did not issue offline mailbox access. Disconnect any old test grant and connect Gmail again.'], 422);
        }

        $profile = Http::withToken((string) $exchange->json('access_token'))
            ->acceptJson()->timeout(20)
            ->get('https://gmail.googleapis.com/gmail/v1/users/me/profile');
        if (! $profile->successful() || ! $profile->json('emailAddress')) {
            return response()->json(['success' => false, 'message' => 'Google authorized the mailbox but its Gmail profile could not be read.'], 422);
        }

        $connection = MerchantGmailConnection::updateOrCreate(
            ['user_id' => $request->user()->id, 'device_id' => $device->id],
            [
                'gmail_email' => (string) $profile->json('emailAddress'),
                'refresh_token' => $refreshToken,
                'scopes' => [$exchange->json('scope') ?: config('gmail.scope')],
            ]
        );

        return response()->json([
            'success' => true,
            'connected' => true,
            'email' => $connection->gmail_email,
            'message' => 'Gmail read-only access connected. Refresh token encrypted on the server.',
        ]);
    }

    public function gmailStatus(Request $request)
    {
        $device = $request->attributes->get('mobile_device');
        if (! $device) return response()->json(['success' => false, 'message' => 'Paired device not found.'], 401);
        $connection = MerchantGmailConnection::where('user_id', $request->user()->id)
            ->where('device_id', $device->id)->first();

        return response()->json([
            'success' => true,
            'connected' => (bool) $connection,
            'email' => $connection?->gmail_email,
            'last_synced_at' => $connection?->last_synced_at?->toIso8601String(),
        ]);
    }

    public function gmailSync(Request $request, GmailMailboxReader $reader)
    {
        $device = $request->attributes->get('mobile_device');
        if (! $device) {
            return response()->json([
                'success' => false,
                'message' => 'Paired device not found.',
            ], 401);
        }

        try {
            $result = $reader->sync($request->user(), $device);
        } catch (\Throwable $error) {
            // A recent successful Gmail sync is normal scheduler behaviour, not
            // an application failure. Return 200 so Android does not retry the
            // same sync as an error and do not send this case to report().
            $isCooldown = $error instanceof \RuntimeException
                && strpos($error->getMessage(), 'Gmail was synced less than one minute ago.') === 0;

            if ($isCooldown) {
                $connection = MerchantGmailConnection::query()
                    ->where('user_id', $request->user()->id)
                    ->where('device_id', $device->id)
                    ->first();

                $lastSyncedAt = $connection?->last_synced_at;
                $elapsedSeconds = $lastSyncedAt
                    ? (int) $lastSyncedAt->diffInSeconds(now())
                    : 0;
                $retryAfter = max(1, 60 - min(60, $elapsedSeconds));

                return response()->json([
                    'success' => true,
                    'skipped' => true,
                    'reason' => 'cooldown',
                    'retry_after_seconds' => $retryAfter,
                    'messages_checked' => 0,
                    'payment_matches_saved' => 0,
                    'auto_verified' => 0,
                    'review_items' => 0,
                    'parse_rejected' => 0,
                    'messages_failed' => 0,
                    'message' => 'A Gmail sync ran recently. This duplicate request was safely skipped.',
                ], 200, ['Retry-After' => (string) $retryAfter]);
            }

            // Keep reporting genuine Google/API/database/programming failures.
            report($error);

            return response()->json([
                'success' => false,
                'message' => $error->getMessage() ?: 'Gmail mailbox sync failed.',
            ], 422);
        }

        return response()->json(['success' => true] + $result);
    }

    public function gmailDisconnect(Request $request)
    {
        $device = $request->attributes->get('mobile_device');
        if (! $device) return response()->json(['success' => false, 'message' => 'Paired device not found.'], 401);
        $connection = MerchantGmailConnection::where('user_id', $request->user()->id)
            ->where('device_id', $device->id)->first();
        if ($connection) {
            // Best-effort revoke at Google, then always remove our encrypted credential.
            try {
                Http::asForm()->timeout(10)->post('https://oauth2.googleapis.com/revoke', [
                    'token' => $connection->refresh_token,
                ]);
            } catch (\Throwable $error) {
                report($error);
            }
            $connection->delete();
        }

        return response()->json(['success' => true, 'connected' => false]);
    }

    public function deviceSettings(Request $request)
    {
        $data = $request->validate([
            'auto_verify_enabled' => ['required', 'boolean'],
            'allowed_sources' => ['sometimes', 'array', 'max:100'],
            'allowed_sources.*' => ['string', 'max:190'],
        ]);

        $device = $request->attributes->get('mobile_device');
        if (! $device) {
            return response()->json(['success' => false, 'message' => 'Paired mobile device not found.'], 401);
        }

        $device->forceFill([
            'auto_verify_enabled' => (bool) $data['auto_verify_enabled'],
        ])->save();

        return response()->json([
            'success' => true,
            'auto_verify_enabled' => (bool) $device->fresh()->auto_verify_enabled,
        ]);
    }

    public function heartbeat(Request $request)
    {
        $device = $request->attributes->get('mobile_device');
        if ($device) {
            $device->forceFill(['last_seen_at' => now()])->save();
        }

        return response()->json([
            'success' => true,
            'server_time' => now()->toIso8601String(),
        ]);
    }
}
