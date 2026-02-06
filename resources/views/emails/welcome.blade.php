<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-right: 10px;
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
    <p>Your email is confirmed. To unlock buying and selling, complete ID verification and make your first XRP deposit.
    </p>

    <p>
        <a href="{{ route('verification.upload') }}" class="button">Verify ID</a>
        <a href="{{ route('wallet.deposit') }}" class="button" style="background-color: #17a2b8;">Deposit XRP</a>
    </p>

    <p>Need help? <a href="{{ route('contact') }}">Support is 1 click away.</a></p>

    <div class="footer">
        <p>Plain text fallback: Email confirmed. Next: verify ID, then deposit XRP to start.</p>
    </div>
</body>

</html>