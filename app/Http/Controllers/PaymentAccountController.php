<?php

namespace App\Http\Controllers;

use App\Models\PaymentAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentAccountController extends Controller
{
    public function index(Request $request)
    {
        return view('accounts.index', [
            'accounts' => $request->user()->paymentAccounts()
                ->withCount('orders')
                ->withUsageToday()
                ->oldest()
                ->get(),
            'rotation' => $request->user()->rotation_mode,
        ]);
    }

    public function create()
    {
        $providers = PaymentAccount::PROVIDERS;

        if (! (bool) config('gateway.enable_paytm_business', true)) {
            unset($providers['paytm_business']);
        }

        if (! (bool) config('gateway.enable_bharatpe_business', true)) {
            unset($providers['bharatpe_business']);
        }

        return view('accounts.create', ['providers' => $providers]);
    }

    public function store(Request $request)
    {
        $provider = $request->input('provider');

        if (
            $provider === 'paytm_business'
            && ! (bool) config('gateway.enable_paytm_business', true)
        ) {
            throw ValidationException::withMessages([
                'provider' => 'Paytm for Business integration is disabled by platform policy.',
            ]);
        }

        if (
            $provider === 'bharatpe_business'
            && ! (bool) config('gateway.enable_bharatpe_business', true)
        ) {
            throw ValidationException::withMessages([
                'provider' => 'BharatPe for Business integration is disabled by platform policy.',
            ]);
        }

        $hosted = PaymentAccount::PROVIDERS[$provider]['hosted'] ?? false;

        $data = $request->validate([
            'provider' => [
                'required',
                Rule::in(array_keys(PaymentAccount::PROVIDERS)),
            ],

            'label' => [
                'required',
                'string',
                'max:60',
            ],

            // PG accounts have no UPI ID of their own.
            'upi_id' => [
                Rule::requiredIf(! $hosted),
                'nullable',
                'string',
                'max:100',
                'regex:/^[a-zA-Z0-9.\-_]{2,256}@[a-zA-Z]{2,64}$/',
            ],

            'payee_name' => [
                'required',
                'string',
                'max:60',
            ],

            'daily_limit' => [
                'nullable',
                'numeric',
                'min:1',
                'max:10000000',
            ],

            'mid' => [
                'required_if:provider,paytm_business,paytm_pg',
                'nullable',
                'string',
                'max:40',
                'regex:/^[A-Za-z0-9]+$/',
            ],

            'bharatpe_merchant_id' => [
                'required_if:provider,bharatpe_business',
                'nullable',
                'string',
                'max:80',
                'regex:/^[A-Za-z0-9_-]+$/',
            ],

            'bharatpe_token' => [
                'required_if:provider,bharatpe_business',
                'nullable',
                'string',
                'max:4096',
                'not_regex:/[\r\n]/',
            ],

            'bharatpe_cookie' => [
                'nullable',
                'string',
                'max:8192',
                'not_regex:/[\r\n]/',
            ],

            'merchant_key' => [
                'required_if:provider,paytm_pg',
                'nullable',
                'string',
                'max:100',
            ],

            'website_name' => [
                'nullable',
                'string',
                'max:40',
                'regex:/^[A-Za-z0-9_]+$/',
            ],

            'client_id' => [
                'required_if:provider,phonepe_pg',
                'nullable',
                'string',
                'max:150',
            ],

            'client_secret' => [
                'required_if:provider,phonepe_pg',
                'nullable',
                'string',
                'max:200',
            ],

            'client_version' => [
                'required_if:provider,phonepe_pg',
                'nullable',
                'string',
                'max:10',
            ],

            'environment' => [
                Rule::requiredIf($hosted),
                'nullable',
                Rule::in(['sandbox', 'production']),
            ],
        ], [
            'upi_id.regex' => 'Enter a valid UPI ID, e.g. yourname@paytm.',
            'upi_id.required' => 'UPI ID is required for this account type.',
            'mid.required_if' => 'Paytm MID is required.',
            'bharatpe_merchant_id.required_if' => 'BharatPe Merchant ID is required.',
            'bharatpe_token.required_if' => 'BharatPe session token is required.',
            'merchant_key.required_if' => 'Paytm Merchant Key is required.',
            'client_id.required_if' => 'PhonePe Client ID is required.',
            'client_secret.required_if' => 'PhonePe Client Secret is required.',
            'client_version.required_if' => 'PhonePe Client Version is required.',
        ]);

        $credentials = match ($data['provider']) {
            'paytm_business' => [
                'mid' => $data['mid'],
            ],

            'bharatpe_business' => [
                'merchant_id' => $data['bharatpe_merchant_id'],
                'token' => $data['bharatpe_token'],
                'cookie' => ($data['bharatpe_cookie'] ?? '') !== ''
                    ? $data['bharatpe_cookie']
                    : null,
            ],

            'paytm_pg' => [
                'mid' => $data['mid'],
                'merchant_key' => $data['merchant_key'],
                'website_name' => ($data['website_name'] ?? null)
                    ?: ($data['environment'] === 'production' ? 'DEFAULT' : 'WEBSTAGING'),
                'environment' => $data['environment'],
            ],

            'phonepe_pg' => [
                'client_id' => $data['client_id'],
                'client_secret' => $data['client_secret'],
                'client_version' => $data['client_version'],
                'environment' => $data['environment'],
            ],

            default => null,
        };

        $user = $request->user();

        $user->paymentAccounts()->create([
            'provider' => $data['provider'],
            'label' => $data['label'],
            'upi_id' => $hosted ? null : $data['upi_id'],
            'payee_name' => $data['payee_name'],
            'credentials' => $credentials,
            'is_default' => ! $user->paymentAccounts()->exists(),
            'daily_limit' => $data['daily_limit'] ?? null,
        ]);

        return redirect()
            ->route('accounts.index')
            ->with('status', 'UPI account added.');
    }

    /**
     * Update an existing payment account.
     *
     * Blank credential fields keep their existing stored values.
     */
    public function update(Request $request, PaymentAccount $account)
    {
        $this->authorizeOwner($request, $account);

        $provider = $account->provider;

        $hosted = PaymentAccount::PROVIDERS[$provider]['hosted'] ?? false;

        $credentials = $account->credentials;

        if (! is_array($credentials)) {
            $credentials = [];
        }

        $data = $request->validate([
            'label' => [
                'required',
                'string',
                'max:60',
            ],

            'upi_id' => [
                Rule::requiredIf(! $hosted),
                'nullable',
                'string',
                'max:100',
                'regex:/^[a-zA-Z0-9.\-_]{2,256}@[a-zA-Z]{2,64}$/',
            ],

            'payee_name' => [
                'required',
                'string',
                'max:60',
            ],

            'daily_limit' => [
                'nullable',
                'numeric',
                'min:1',
                'max:10000000',
            ],

            // Paytm MID: old value is kept when the input is blank.
            'mid' => [
                Rule::requiredIf(
                    in_array($provider, ['paytm_business', 'paytm_pg'], true)
                    && ! filled($credentials['mid'] ?? null)
                ),
                'nullable',
                'string',
                'max:40',
                'regex:/^[A-Za-z0-9]+$/',
            ],

            // BharatPe credentials.
            'bharatpe_merchant_id' => [
                Rule::requiredIf(
                    $provider === 'bharatpe_business'
                    && ! filled($credentials['merchant_id'] ?? null)
                ),
                'nullable',
                'string',
                'max:80',
                'regex:/^[A-Za-z0-9_-]+$/',
            ],

            'bharatpe_token' => [
                Rule::requiredIf(
                    $provider === 'bharatpe_business'
                    && ! filled($credentials['token'] ?? null)
                ),
                'nullable',
                'string',
                'max:4096',
                'not_regex:/[\r\n]/',
            ],

            'bharatpe_cookie' => [
                'nullable',
                'string',
                'max:8192',
                'not_regex:/[\r\n]/',
            ],

            // Paytm PG credentials.
            'merchant_key' => [
                Rule::requiredIf(
                    $provider === 'paytm_pg'
                    && ! filled($credentials['merchant_key'] ?? null)
                ),
                'nullable',
                'string',
                'max:100',
            ],

            'website_name' => [
                'nullable',
                'string',
                'max:40',
                'regex:/^[A-Za-z0-9_]+$/',
            ],

            // PhonePe credentials.
            'client_id' => [
                Rule::requiredIf(
                    $provider === 'phonepe_pg'
                    && ! filled($credentials['client_id'] ?? null)
                ),
                'nullable',
                'string',
                'max:150',
            ],

            'client_secret' => [
                Rule::requiredIf(
                    $provider === 'phonepe_pg'
                    && ! filled($credentials['client_secret'] ?? null)
                ),
                'nullable',
                'string',
                'max:200',
            ],

            'client_version' => [
                Rule::requiredIf(
                    $provider === 'phonepe_pg'
                    && ! filled($credentials['client_version'] ?? null)
                ),
                'nullable',
                'string',
                'max:10',
            ],

            'environment' => [
                Rule::requiredIf(
                    $hosted
                    && ! filled($credentials['environment'] ?? null)
                ),
                'nullable',
                Rule::in(['sandbox', 'production']),
            ],
        ], [
            'upi_id.regex' => 'Enter a valid UPI ID, e.g. yourname@paytm.',
            'upi_id.required' => 'UPI ID is required for this account type.',
            'mid.required' => 'Paytm MID is required.',
            'bharatpe_merchant_id.required' => 'BharatPe Merchant ID is required.',
            'bharatpe_token.required' => 'BharatPe session token is required.',
            'merchant_key.required' => 'Paytm Merchant Key is required.',
            'client_id.required' => 'PhonePe Client ID is required.',
            'client_secret.required' => 'PhonePe Client Secret is required.',
            'client_version.required' => 'PhonePe Client Version is required.',
        ]);

        /*
         * Return the newly submitted value when provided.
         * Otherwise retain the existing stored credential.
         */
        $getCredential = static function (
            string $inputKey,
            string $credentialKey
        ) use ($data, $credentials) {
            $newValue = $data[$inputKey] ?? null;

            return filled($newValue)
                ? $newValue
                : ($credentials[$credentialKey] ?? null);
        };

        $updatedCredentials = match ($provider) {
            'paytm_business' => [
                'mid' => $getCredential('mid', 'mid'),
            ],

            'bharatpe_business' => [
                'merchant_id' => $getCredential(
                    'bharatpe_merchant_id',
                    'merchant_id'
                ),

                'token' => $getCredential(
                    'bharatpe_token',
                    'token'
                ),

                'cookie' => $getCredential(
                    'bharatpe_cookie',
                    'cookie'
                ),
            ],

            'paytm_pg' => (function () use ($getCredential) {
                $environment = $getCredential(
                    'environment',
                    'environment'
                );

                $websiteName = $getCredential(
                    'website_name',
                    'website_name'
                );

                if (! filled($websiteName)) {
                    $websiteName = $environment === 'production'
                        ? 'DEFAULT'
                        : 'WEBSTAGING';
                }

                return [
                    'mid' => $getCredential('mid', 'mid'),

                    'merchant_key' => $getCredential(
                        'merchant_key',
                        'merchant_key'
                    ),

                    'website_name' => $websiteName,

                    'environment' => $environment,
                ];
            })(),

            'phonepe_pg' => [
                'client_id' => $getCredential(
                    'client_id',
                    'client_id'
                ),

                'client_secret' => $getCredential(
                    'client_secret',
                    'client_secret'
                ),

                'client_version' => $getCredential(
                    'client_version',
                    'client_version'
                ),

                'environment' => $getCredential(
                    'environment',
                    'environment'
                ),
            ],

            'manual' => null,

            default => $credentials,
        };

        $account->update([
            'label' => $data['label'],

            'upi_id' => $hosted
                ? null
                : $data['upi_id'],

            'payee_name' => $data['payee_name'],

            'credentials' => $updatedCredentials,

            'daily_limit' => $data['daily_limit'] ?? null,
        ]);

        return redirect()
            ->route('accounts.index')
            ->with('status', 'Payment account updated.');
    }

    public function updateLimit(Request $request, PaymentAccount $account)
    {
        $this->authorizeOwner($request, $account);

        $data = $request->validate([
            'daily_limit' => [
                'nullable',
                'numeric',
                'min:1',
                'max:10000000',
            ],
        ]);

        $account->update([
            'daily_limit' => $data['daily_limit'] ?? null,
        ]);

        return back()->with(
            'status',
            $account->daily_limit === null
                ? "{$account->label}: daily limit removed."
                : "{$account->label}: daily limit set to ₹"
                    .number_format((float) $account->daily_limit).'.'
        );
    }

    public function toggle(Request $request, PaymentAccount $account)
    {
        $this->authorizeOwner($request, $account);

        $account->update([
            'is_active' => ! $account->is_active,
        ]);

        return back()->with(
            'status',
            $account->is_active
                ? 'Account enabled.'
                : 'Account disabled.'
        );
    }

    public function makeDefault(Request $request, PaymentAccount $account)
    {
        $this->authorizeOwner($request, $account);

        DB::transaction(function () use ($request, $account) {
            $request->user()
                ->paymentAccounts()
                ->update(['is_default' => false]);

            $account->update(['is_default' => true]);
        });

        return back()->with('status', 'Default account updated.');
    }

    public function destroy(Request $request, PaymentAccount $account)
    {
        $this->authorizeOwner($request, $account);

        $deleted = DB::transaction(function () use ($request, $account) {
            // Order creation locks the merchant first, then the account.
            // Use the same lock order to avoid racing with a new order.
            $request->user()
                ->newQuery()
                ->whereKey($request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            $locked = PaymentAccount::whereKey($account->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->orders()->exists()) {
                return false;
            }

            $locked->delete();

            return true;
        });

        if (! $deleted) {
            return back()->withErrors([
                'account' => 'This account has orders. Disable it instead of deleting.',
            ]);
        }

        return back()->with('status', 'Account deleted.');
    }

    private function authorizeOwner(
        Request $request,
        PaymentAccount $account
    ): void {
        abort_unless(
            $account->user_id === $request->user()->id,
            404
        );
    }
}