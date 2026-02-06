<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .footer {
            margin-top: 20px;
            font-size: 0.8em;
            color: #777;
        }
    </style>
</head>

<body>
    <div style="display:none;font-size:1px;line-height:1px;max-height:0px;max-width:0px;opacity:0;overflow:hidden;">Your
        proceeds have been added to your wallet (pending approval, if applicable).</div>
    <p>Hi {{ $user->first_name }},</p>
    {{-- Estimating total based on last known price since this is a market sell order usually --}}
    @php
        $price = $order->limit_price ?? $order->asset->initial_price;
        $total = $order->quantity * $price;
    @endphp
    <p>You sold {{ $order->quantity }} of {{ $order->asset->name }} for ~${{ number_format($total, 2) }}.</p>
    <p>Order ID: {{ $order->order_id }}</p>
    <p><strong>Status: {{ ucfirst(str_replace('_', ' ', $order->status)) }}</strong> (Proceeds move to wallet once
        approved.)</p>

    <div class="footer">
        <p>Sale confirmed: {{ $order->quantity }} {{ $order->asset->name }}. Proceeds ~${{ number_format($total, 2) }}.
            Status: {{ ucfirst(str_replace('_', ' ', $order->status)) }}.</p>
    </div>
</body>

</html>