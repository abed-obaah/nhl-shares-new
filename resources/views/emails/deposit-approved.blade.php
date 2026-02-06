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
    <p>Your deposit of {{ $transaction->amount }} XRP has been approved and credited to your wallet.</p>
    <p><strong>Status: Completed</strong></p>

    <div class="footer">
        <p>Deposit of {{ $transaction->amount }} XRP approved. Status: Completed.</p>
    </div>
</body>

</html>