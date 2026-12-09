
@if ($orders->isEmpty())

    <div class="orders-empty-state">

        <x-empty
            icon="receipt"
            title="No orders found"
            text="Create a payment link or call the API to start accepting UPI payments."
        >
            <a
                href="{{ route('orders.create') }}"
                class="btn btn-primary"
            >
                <x-icon name="plus" class="w-4 h-4" />
                Create payment link
            </a>
        </x-empty>

    </div>

@else

    {{-- =====================================================
         DESKTOP TABLE
    ====================================================== --}}

    <div class="orders-table-wrap">

        <table class="orders-data-table min-w-full">

            <thead>

                <tr>

                    <th class="th">Order</th>

                    @isset($showMerchant)
                        <th class="th">Merchant</th>
                    @endisset

                    <th class="th">Customer</th>
                    <th class="th text-right">Amount</th>
                    <th class="th">Status</th>
                    <th class="th">UTR</th>
                    <th class="th">Date</th>

                </tr>

            </thead>

            <tbody>

                @foreach ($orders as $order)

                    <tr
                        class="orders-data-row"
                        data-href="{{ route('orders.show', $order) }}"
                    >

                        {{-- ORDER --}}

                        <td class="td">

                            <a
                                href="{{ route('orders.show', $order) }}"
                                class="orders-number-link"
                            >
                                {{ $order->order_no }}
                            </a>

                            @if ($order->client_order_id !== $order->order_no)

                                <div class="orders-reference">
                                    Ref: {{ $order->client_order_id }}
                                </div>

                            @endif

                        </td>

                        {{-- MERCHANT --}}

                        @isset($showMerchant)

                            <td class="td text-slate-700">
                                {{ $order->user->displayName() }}
                            </td>

                        @endisset

                        {{-- CUSTOMER --}}

                        <td class="td text-slate-600">
                            {{ $order->customer_name ?: ($order->customer_mobile ?: '—') }}
                        </td>

                        {{-- AMOUNT --}}

                        <td class="td text-right font-semibold text-slate-900 tabular-nums">
                            ₹{{ number_format($order->amount, 2) }}
                        </td>

                        {{-- STATUS --}}

                        <td class="td">
                            <x-status :status="$order->status" />
                        </td>

                        {{-- UTR --}}

                        <td class="td font-mono text-xs text-slate-600">

                            @if ($order->status === 'review')

                                ••••••••{{ substr($order->customer_utr, -4) }}

                                <div class="font-sans text-[11px] text-sky-600">
                                    submitted by customer
                                </div>

                            @else

                                {{ $order->utr ?? '—' }}

                            @endif

                        </td>

                        {{-- DATE --}}

                        <td class="td text-slate-500 whitespace-nowrap">

                            <div>
                                {{ $order->created_at->format('d M Y') }}
                            </div>

                            <div class="text-xs">
                                {{ $order->created_at->format('h:i A') }}
                            </div>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    {{-- =====================================================
         MOBILE HORIZONTAL ORDER CARDS
         Front: Order ID + Amount + Status
         Expanded: Customer, UTR, Date, Reference, Merchant
    ====================================================== --}}

    <div class="orders-mobile-list">

        @foreach ($orders as $order)

            @php
                $mobileStatusClass = match ($order->status) {
                    'paid' => 'paid',
                    'pending' => 'pending',
                    'review' => 'review',
                    'failed' => 'failed',
                    'expired' => 'expired',
                    default => 'other',
                };
            @endphp

            <details class="orders-mobile-card">

                {{-- COMPACT HORIZONTAL HEADER --}}

                <summary class="orders-mobile-summary">

                    <div class="orders-mobile-order">

                        <span class="orders-mobile-order-label">
                            Order ID
                        </span>

                        <span class="orders-mobile-number">
                            {{ $order->order_no }}
                        </span>

                    </div>

                    <div class="orders-mobile-amount">

                        <span class="orders-mobile-amount-label">
                            Amount
                        </span>

                        <span class="orders-mobile-amount-value">
                            ₹{{ number_format($order->amount, 2) }}
                        </span>

                    </div>

                    <div class="orders-mobile-status status-{{ $mobileStatusClass }}">
                        <x-status :status="$order->status" />
                    </div>

                    <span class="orders-mobile-chevron">
                        <x-icon name="chevron-down" />
                    </span>

                </summary>

                {{-- EXPANDED DETAILS --}}

                <div class="orders-mobile-details">

                    <div class="orders-mobile-details-heading">
                        <x-icon name="clipboard-list" />
                        Order details
                    </div>

                    <div class="orders-mobile-detail-grid">

                        {{-- MERCHANT --}}

                        @isset($showMerchant)

                            <div class="orders-mobile-detail">

                                <span class="orders-mobile-detail-label">
                                    Merchant
                                </span>

                                <span class="orders-mobile-detail-value">
                                    {{ $order->user->displayName() }}
                                </span>

                            </div>

                        @endisset

                        {{-- CUSTOMER --}}

                        <div class="orders-mobile-detail">

                            <span class="orders-mobile-detail-label">
                                Customer
                            </span>

                            <span class="orders-mobile-detail-value">
                                {{ $order->customer_name ?: ($order->customer_mobile ?: '—') }}
                            </span>

                        </div>

                        {{-- AMOUNT --}}

                        <div class="orders-mobile-detail">

                            <span class="orders-mobile-detail-label">
                                Amount
                            </span>

                            <span class="orders-mobile-detail-value orders-mobile-detail-amount">
                                ₹{{ number_format($order->amount, 2) }}
                            </span>

                        </div>

                        {{-- STATUS --}}

                        <div class="orders-mobile-detail">

                            <span class="orders-mobile-detail-label">
                                Status
                            </span>

                            <span class="orders-mobile-detail-value">
                                <x-status :status="$order->status" />
                            </span>

                        </div>

                        {{-- UTR --}}

                        <div class="orders-mobile-detail">

                            <span class="orders-mobile-detail-label">
                                UTR
                            </span>

                            <span class="orders-mobile-detail-value orders-mobile-utr">

                                @if ($order->status === 'review')

                                    ••••••••{{ substr($order->customer_utr, -4) }}

                                    <small>
                                        Submitted by customer
                                    </small>

                                @else

                                    {{ $order->utr ?? '—' }}

                                @endif

                            </span>

                        </div>

                        {{-- DATE --}}

                        <div class="orders-mobile-detail">

                            <span class="orders-mobile-detail-label">
                                Date
                            </span>

                            <span class="orders-mobile-detail-value">

                                {{ $order->created_at->format('d M Y') }}

                                <small>
                                    {{ $order->created_at->format('h:i A') }}
                                </small>

                            </span>

                        </div>

                        {{-- CLIENT REFERENCE --}}

                        @if ($order->client_order_id !== $order->order_no)

                            <div class="orders-mobile-detail orders-mobile-detail-full">

                                <span class="orders-mobile-detail-label">
                                    Client reference
                                </span>

                                <span class="orders-mobile-detail-value orders-mobile-reference-full">
                                    {{ $order->client_order_id }}
                                </span>

                            </div>

                        @endif

                    </div>

                    {{-- OPEN FULL ORDER PAGE --}}

                    <a
                        href="{{ route('orders.show', $order) }}"
                        class="orders-mobile-open-order"
                    >

                        <span>
                            <x-icon name="external-link" />
                            Open full order details
                        </span>

                        <x-icon name="arrow-right" />

                    </a>

                </div>

            </details>

        @endforeach

    </div>

@endif

{{-- =========================================================
     TABLE + MOBILE CARD DESIGN
========================================================= --}}

@push('head')
<style>

/* =========================================================
   DESKTOP TABLE
========================================================= */

.orders-empty-state {
    padding: 20px;
    background: #fff;
}

.orders-table-wrap {
    width: 100%;
    overflow-x: auto;
    background: #fff;
}

.orders-data-table {
    display: table;
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 13px;
}

.orders-data-table thead {
    background: #f5f6fb;
}

.orders-data-table th.th {
    padding: 14px;
    border-bottom: 1px solid #e3e8f0;
    color: #5e6c85;
    font-size: 11px;
    font-weight: 850;
    letter-spacing: .35px;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.orders-data-table th.text-right,
.orders-data-table td.text-right {
    text-align: right;
}

.orders-data-row {
    background: #fff;
    cursor: pointer;
    transition: background .16s ease;
}

.orders-data-row:hover {
    background: #f7f6ff;
}

.orders-data-table td.td {
    padding: 15px 14px;
    border-bottom: 1px solid #edf0f5;
    color: #4f5d76;
    vertical-align: middle;
    font-size: 12px;
}

.orders-data-row:last-child td {
    border-bottom: 0;
}

.orders-number-link {
    display: inline-block;
    color: #5145dc;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    overflow-wrap: anywhere;
}

.orders-number-link:hover {
    color: #392db7;
    text-decoration: underline;
}

.orders-reference {
    margin-top: 4px;
    color: #8590a4;
    font-size: 11px;
    overflow-wrap: anywhere;
}

.orders-amount {
    color: #1f2b43;
    font-size: 13px;
    font-weight: 850;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.orders-utr-value {
    color: #56637b;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 11px;
    overflow-wrap: anywhere;
}

.orders-utr-note {
    margin-top: 4px;
    color: #1683b7;
    font-family: inherit;
    font-size: 10px;
    font-weight: 650;
}

.orders-date {
    color: #55627a;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.orders-time {
    margin-top: 4px;
    color: #929caf;
    font-size: 11px;
    white-space: nowrap;
}

/* Mobile cards hidden on desktop */

.orders-mobile-list {
    display: none;
}

/* =========================================================
   MOBILE HORIZONTAL CARDS
========================================================= */

@media (max-width: 767px) {

    .orders-empty-state {
        padding: 10px;
    }

    /* Hide desktop table on mobile */

    .orders-table-wrap {
        display: none !important;
    }

    .orders-mobile-list {
        display: grid;
        gap: 10px;
        padding: 11px;
        background: #f5f7fc;
    }

    .orders-mobile-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid #d7dfeb;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(24,33,58,.055);
        transition: border-color .2s ease, box-shadow .2s ease;
        animation: mobileOrderIn .35s ease both;
    }

    .orders-mobile-card[open] {
        border-color: #958cf1;
        box-shadow: 0 6px 17px rgba(81,69,220,.10);
    }

    @keyframes mobileOrderIn {
        from {
            opacity: 0;
            transform: translateY(7px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Horizontal summary */

    .orders-mobile-summary {
        display: grid;
        grid-template-columns: minmax(0,1fr) auto auto 17px;
        align-items: center;
        gap: 10px;
        min-height: 77px;
        padding: 12px;
        cursor: pointer;
        list-style: none;
        background: #fff;
    }

    .orders-mobile-summary::-webkit-details-marker {
        display: none;
    }

    .orders-mobile-summary:active {
        background: #faf9ff;
    }

    .orders-mobile-order {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .orders-mobile-order-label,
    .orders-mobile-amount-label {
        color: #8994a7;
        font-size: 9px;
        font-weight: 850;
        letter-spacing: .4px;
        text-transform: uppercase;
    }

    .orders-mobile-number {
        display: block;
        max-width: 100%;
        overflow: hidden;
        color: #5145dc;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .orders-mobile-amount {
        display: flex;
        flex-direction: column;
        gap: 4px;
        align-items: flex-end;
        min-width: 0;
    }

    .orders-mobile-amount-value {
        color: #1d2942;
        font-size: 13px;
        font-weight: 900;
        white-space: nowrap;
    }

    .orders-mobile-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 0;
        white-space: nowrap;
    }

    .orders-mobile-status > * {
        max-width: 100%;
        font-size: 10px;
    }

    .orders-mobile-chevron {
        display: grid;
        place-items: center;
        width: 17px;
        height: 17px;
        color: #77839a;
        transition: transform .22s ease, color .22s ease;
    }

    .orders-mobile-chevron svg {
        width: 17px;
        height: 17px;
    }

    .orders-mobile-card[open] .orders-mobile-chevron {
        color: #5145dc;
        transform: rotate(180deg);
    }

    /* Status animations */

    .orders-mobile-status.status-paid {
        animation: paidStatusGlow 2.4s ease-in-out infinite;
    }

    .orders-mobile-status.status-pending {
        animation: pendingStatusPulse 1.7s ease-in-out infinite;
    }

    .orders-mobile-status.status-review {
        animation: reviewStatusPulse 2s ease-in-out infinite;
    }

    .orders-mobile-status.status-failed {
        animation: failedStatusPulse 2.7s ease-in-out infinite;
    }

    @keyframes paidStatusGlow {
        0%, 100% { filter: brightness(1); }
        50% { filter: brightness(1.12); }
    }

    @keyframes pendingStatusPulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .72; }
    }

    @keyframes reviewStatusPulse {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-2px); }
    }

    @keyframes failedStatusPulse {
        0%, 100% { filter: saturate(1); }
        50% { filter: saturate(1.35); }
    }

    /* Expanded area */

    .orders-mobile-details {
        padding: 13px;
        border-top: 1px solid #e7ebf3;
        background: linear-gradient(180deg,#fbfbff 0%,#f6f7fc 100%);
        animation: mobileOrderExpand .2s ease;
    }

    @keyframes mobileOrderExpand {
        from {
            opacity: .3;
            transform: translateY(-4px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .orders-mobile-details-heading {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 12px;
        color: #33415c;
        font-size: 12px;
        font-weight: 850;
    }

    .orders-mobile-details-heading svg {
        width: 16px;
        height: 16px;
        color: #5145dc;
    }

    .orders-mobile-detail-grid {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 10px;
    }

    .orders-mobile-detail {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
        min-height: 57px;
        padding: 9px;
        border: 1px solid #e0e5ef;
        border-radius: 9px;
        background: #fff;
    }

    .orders-mobile-detail-full {
        grid-column: 1 / -1;
    }

    .orders-mobile-detail-label {
        display: block;
        margin-bottom: 5px;
        color: #8591a5;
        font-size: 9px;
        font-weight: 850;
        letter-spacing: .35px;
        text-transform: uppercase;
    }

    .orders-mobile-detail-value {
        display: block;
        color: #34415b;
        font-size: 12px;
        font-weight: 750;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .orders-mobile-detail-amount {
        color: #1f2b43;
        font-size: 14px;
        font-weight: 900;
    }

    .orders-mobile-detail-value small {
        display: block;
        margin-top: 3px;
        color: #8a95a8;
        font-size: 9px;
        font-weight: 550;
    }

    .orders-mobile-utr {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 10px;
    }

    .orders-mobile-reference-full {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 10px;
    }

    /* Full order link */

    .orders-mobile-open-order {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        min-height: 42px;
        margin-top: 11px;
        padding: 9px 11px;
        border: 1px solid #d6d0ff;
        border-radius: 9px;
        color: #5145dc;
        background: #f0eeff;
        font-size: 11px;
        font-weight: 850;
        text-decoration: none;
        transition: background .18s ease, transform .18s ease;
    }

    .orders-mobile-open-order:hover {
        color: #4034bd;
        background: #e9e6ff;
    }

    .orders-mobile-open-order:active {
        transform: scale(.99);
    }

    .orders-mobile-open-order span {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .orders-mobile-open-order svg {
        width: 15px;
        height: 15px;
    }

}

/* =========================================================
   SMALL PHONES
========================================================= */

@media (max-width: 380px) {

    .orders-mobile-list {
        gap: 8px;
        padding: 8px;
    }

    .orders-mobile-summary {
        grid-template-columns: minmax(0,1fr) auto auto 15px;
        gap: 6px;
        min-height: 70px;
        padding: 9px;
    }

    .orders-mobile-number {
        font-size: 10px;
    }

    .orders-mobile-amount-value {
        font-size: 11px;
    }

    .orders-mobile-order-label,
    .orders-mobile-amount-label {
        font-size: 8px;
    }

    .orders-mobile-details {
        padding: 10px;
    }

}

/* =========================================================
   ACCESSIBILITY
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .orders-mobile-card,
    .orders-mobile-details,
    .orders-mobile-chevron,
    .orders-mobile-status,
    .orders-mobile-open-order {
        animation: none !important;
        transition: none !important;
    }

}

</style>
@endpush
