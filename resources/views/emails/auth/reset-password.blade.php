<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #FCA311;
            color: #000;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .footer {
            font-size: 0.8em;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Reset Your Password</h2>
        <p>Hello {{ $user->first_name }},</p>
        <p>You are receiving this email because we received a password reset request for your account.</p>
        <p style="text-align: center; margin: 30px 0;">
            <a href="{{ $url }}" class="button">Reset Password</a>
        </p>
        <p>This password reset link will expire in 60 minutes.</p>
        <p>If you did not request a password reset, no further action is required.</p>
        <p>Regards,<br>NHL IceShares Team</p>
        <div class="footer">
            If you're having trouble clicking the "Reset Password" button, copy and paste the URL below into your web
            browser:
            <br>
            <a href="{{ $url }}">{{ $url }}</a>
        </div>
    </div>
</body>

</html>