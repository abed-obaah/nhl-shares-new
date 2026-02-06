Purchase confirmed: {{ $order->quantity }} x {{ $order->asset->name }} @ ${{ number_format($order->limit_price, 2) }}.
Total ${{ number_format($transaction->amount, 2) }}.