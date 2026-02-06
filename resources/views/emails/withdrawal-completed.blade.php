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
    <p>Hi {{ $user->first_name }},</p>
    <p>Your withdrawal of {{ $transaction->amount }} XRP is complete.</p>
    <p>Transaction ID: {{ $transaction->tx_id }}</p>
    <p><strong>Status: Completed</strong></p>

    <div class="footer">
        <p>Withdrawal of {{ $transaction->amount }} XRP completed. Tx: {{ $transaction->tx_id }}</p>
    </div>
</body>

</html>