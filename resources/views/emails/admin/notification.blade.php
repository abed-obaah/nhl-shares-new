<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: sans-serif;
            line-height: 1.6;
            color: #1a1a1a;
            background-color: #f9f9f9;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header {
            border-bottom: 2px solid #FCA311;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .footer {
            font-size: 0.75rem;
            color: #6b7280;
            margin-top: 30px;
            text-align: center;
        }

        .content {
            font-size: 1rem;
            color: #374151;
            white-space: pre-wrap;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2 style="margin: 0; color: #111827;">System Notification</h2>
        </div>
        <div class="content">
            {{ $bodyContent }}
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} NHL IceShares Admin Dashboard. Automated System Message.
        </div>
    </div>
</body>

</html>