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
    <p>To comply with NHL security and regulations, please complete ID verification.</p>

    <ul>
        <li>Upload a government ID</li>
        <li>Take a quick selfie</li>
    </ul>

    <p>This typically takes minutes.</p>

    <div class="footer">
        <p>Plain text fallback: Complete ID verification to enable trading.</p>
    </div>
</body>

</html>