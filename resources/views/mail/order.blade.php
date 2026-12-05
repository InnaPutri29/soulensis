@php
    $rp = fn ($amount) => 'Rp'.number_format((float) $amount, 0, ',', '.');
    // "JNE" + "JNE YES" => "JNE YES"; "JNE" + "REG" => "JNE REG".
    $courier = str_starts_with(strtoupper((string) $order->courier_service), strtoupper((string) $order->courier_code))
        ? $order->courier_service
        : trim(strtoupper((string) $order->courier_code).' '.$order->courier_service);
@endphp
<x-mail::message>
@if ($type === 'admin_paid')
# {{ __('mail.admin_paid.subject', ['number' => $order->order_number]) }}

{{ __('mail.admin_paid.intro') }}

**{{ __('mail.admin_paid.customer') }}:** {{ $order->customer_name }} · {{ $order->customer_phone }} · {{ $order->customer_email }}
@else
# {{ __('mail.greeting', ['name' => $order->customer_name]) }}

{{ __("mail.{$type}.intro") }}
@endif

<x-mail::panel>
**{{ __('mail.order_number') }}:** {{ $order->order_number }}<br>
**{{ __('mail.total') }}:** {{ $rp($order->total_amount) }}
@if ($type === 'shipped' && $order->tracking_number)
<br>**{{ __('mail.courier') }}:** {{ $courier }}<br>
**{{ __('mail.tracking_number') }}:** {{ $order->tracking_number }}
@endif
</x-mail::panel>

@if (in_array($type, ['placed', 'paid', 'admin_paid'], true))
<x-mail::table>
| Item | Qty | {{ __('mail.total') }} |
| :--- | :-: | ---: |
@foreach ($order->items as $item)
| {{ $item->product_name }}<br><small>{{ __('mail.left') }} {{ $item->left_diopter_label }} · {{ __('mail.right') }} {{ $item->right_diopter_label }}</small> | {{ $item->quantity }} {{ __('mail.pair') }} | {{ $rp($item->total_price) }} |
@endforeach
| {{ __('mail.subtotal') }} | | {{ $rp($order->subtotal) }} |
@if ((float) $order->discount_amount > 0)
| {{ __('mail.discount') }}{{ $order->voucher_code ? ' ('.$order->voucher_code.')' : '' }} | | -{{ $rp($order->discount_amount) }} |
@endif
| {{ __('mail.shipping') }} ({{ $courier }}) | | {{ $rp($order->shipping_cost) }} |
| **{{ __('mail.total') }}** | | **{{ $rp($order->total_amount) }}** |
</x-mail::table>

**{{ __('mail.address') }}:**<br>
{{ $order->customer_name }}, {{ $order->customer_phone }}<br>
{{ $order->shipping_address }}, {{ $order->city_name }}, {{ $order->province_name }} {{ $order->postal_code }}
@endif

@if ($type === 'placed' && $paymentUrl)
<x-mail::button :url="$paymentUrl">
{{ __('mail.placed.cta') }}
</x-mail::button>
@elseif ($type === 'completed')
{{ __('mail.completed.review') }}

<x-mail::button :url="$trackUrl">
{{ __('mail.completed.cta') }}
</x-mail::button>
@elseif ($type === 'admin_paid')
<x-mail::button :url="$adminUrl">
{{ __('mail.admin_paid.cta') }}
</x-mail::button>
@else
<x-mail::button :url="$trackUrl">
{{ __('mail.track_cta') }}
</x-mail::button>
@endif

@if (in_array($type, ['placed', 'paid', 'shipped'], true))
{{ __("mail.{$type}.outro") }}
@endif

@unless ($type === 'admin_paid')
{{ __('mail.help') }}

{{ __('mail.signoff') }}<br>
{{ __('mail.team') }}
@endunless
</x-mail::message>
