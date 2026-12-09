
@props(['dark' => false])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }}
      style="display:inline-flex;align-items:center;gap:8px;white-space:nowrap;flex-shrink:0;">

    {{-- CizPay Brand Icon --}}
    <svg viewBox="0 0 72 72"
         width="38"
         height="38"
         style="width:38px;height:38px;min-width:38px;display:block;flex:none;"
         xmlns="http://www.w3.org/2000/svg"
         fill="none"
         role="img"
         aria-label="CizPay">

        <path d="M53 15 A27 27 0 1 0 53 57"
              stroke="#1264F3"
              stroke-width="10"
              stroke-linecap="round"/>

        <path d="M17 24 A26 26 0 0 1 39 9"
              stroke="#13BDF2"
              stroke-width="3.5"
              stroke-linecap="round"/>

        <path d="M8 53 Q22 66 40 55"
              stroke="#18C957"
              stroke-width="3"
              stroke-linecap="round"/>

        <path d="M31 30 L62 20 L47 51 L40 38 Z"
              fill="#16C653"/>

        <path d="M40 38 L62 20"
              stroke="#B9FFD0"
              stroke-width="2"
              stroke-linecap="round"/>
    </svg>

    {{-- CizPay Wordmark --}}
    <span style="display:flex;flex-direction:column;justify-content:center;gap:3px;">

        <span style="font-size:21px;font-weight:800;letter-spacing:-0.6px;line-height:1.1;white-space:nowrap;">
            <span style="color:{{ $dark ? '#FFFFFF' : '#102044' }}">Ciz</span><span style="color:#16A34A">Pay</span>
        </span>

        <span style="font-size:7.5px;font-weight:650;letter-spacing:0.025em;line-height:1.2;white-space:nowrap;color:{{ $dark ? '#CBD5E1' : '#64748B' }};">
            UPI Payment Gateway
        </span>

    </span>

</span>
