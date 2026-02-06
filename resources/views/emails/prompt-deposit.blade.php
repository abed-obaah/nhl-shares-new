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
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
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
    <p>You’re verified! Add funds to your Wallet to buy shares across five official categories.</p>

    <ul>
        <li>Deposit XRP</li>
        <li>Track real-time pricing</li>
        <li>Buy & sell with ease</li>
    </ul>

    <div class="footer">
        <p>Your account is verified. Deposit XRP to start buying.</p>
    </div>
</body>

</html>