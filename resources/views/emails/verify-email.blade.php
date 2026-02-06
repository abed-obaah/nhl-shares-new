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
            background-color: #007bff;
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
    <p>Welcome to NHL IceShares. Please confirm your email to secure your account and continue.</p>

    <p>
        <a href="{{ $url }}" class="button">Verify Email</a>
    </p>

    <p>This link expires in 30 minutes.</p>

    <div class="footer">
        <p>Plain text fallback: Hi {{ $user->first_name }}, verify your email: {{ $url }} (expires in 30 minutes).</p>
    </div>
</body>

</html>