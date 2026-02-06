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
    <p>We’ve received your withdrawal request of {{ $transaction->amount }} XRP
        ({{ $transaction->created_at->format('Y-m-d H:i') }}).</p>
    <p><strong>Status: In Progress</strong></p>
    <p>Transaction ID: {{ $transaction->tx_id }}</p>

    <div class="footer">
        <p>Withdrawal request of {{ $transaction->amount }} XRP received.</p>
    </div>
</body>

</html>