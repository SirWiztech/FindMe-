<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Your FindMe code</title>
</head>
<body style="margin:0;padding:16px;background-color:#ffffff;color:#111111;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.5;">
    <p>Hi {{ $name }},</p>

    <p>Your FindMe code is:</p>

    <p style="font-size:28px;font-weight:bold;letter-spacing:4px;">{{ $code }}</p>

    <p>Type this code on the FindMe verification page. The code expires in {{ $expiresInMinutes }} minutes.</p>

    <p>If you did not sign up for FindMe, you can ignore this email.</p>

    <p>FindMe</p>
</body>
</html>
