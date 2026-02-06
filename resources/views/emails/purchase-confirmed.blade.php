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
    <div style="display:none;font-size:1px;line-height:1px;max-height:0px;max-width:0px;opacity:0;overflow:hidden;">You
        bought {{ $order->quantity }} shares.</div>
    <p>Hi {{ $user->first_name }},</p>
    <p>You purchased {{ $order->quantity }} of {{ $order->asset->name }} at ${{ number_format($order->limit_price, 2) }}
        each.</p>
    <p><strong>Total: ${{ number_format($transaction->amount, 2) }}</strong></p>
    <p>Order ID: {{ $transaction->related_order_id }}</p>
    <p><a href="{{ route('tracker') }}">Track performance in Value Tracker.</a></p>

    <div class="footer">
        <p>Purchase confirmed: {{ $order->quantity }} x {{ $order->asset->name }} @
            ${{ number_format($order->limit_price, 2) }}. Total ${{ number_format($transaction->amount, 2) }}.</p>
    </div>
</body>

</html>