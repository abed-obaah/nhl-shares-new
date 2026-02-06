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
    <div style="display:none;font-size:1px;line-height:1px;max-height:0px;max-width:0px;opacity:0;overflow:hidden;">
        We’re reviewing your deposit proof.</div>
    <p>Hi {{ $user->first_name }},</p>
    <p>We’ve received your deposit of {{ $transaction->amount }} XRP (submitted:
        {{ $transaction->created_at->format('Y-m-d H:i') }}).
    </p>
    <p><strong>Status: Under Review</strong></p>
    <p>We’ll notify you once approved.</p>

    <div class="footer">
        <p>Deposit of {{ $transaction->amount }} XRP received. Under review.</p>
    </div>
</body>

</html>