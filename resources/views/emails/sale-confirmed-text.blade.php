@php
    $price = $order->limit_price ?? $order->asset->initial_price;
    $total = $order->quantity * $price;
@endphp
Sale confirmed: {{ $order->quantity }} {{ $order->asset->name }}. Proceeds ~${{ number_format($total, 2) }}. Status:
{{ ucfirst(str_replace('_', ' ', $order->status)) }}.