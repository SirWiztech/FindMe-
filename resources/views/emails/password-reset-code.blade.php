<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Your FindMe password reset code</title>
</head>
<body style="margin:0;padding:16px;background-color:#ffffff;color:#111111;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.5;">
    <p>Hi {{ $name }},</p>

    <p>Your FindMe password reset code is:</p>

    <p style="font-size:28px;font-weight:bold;letter-spacing:4px;">{{ $code }}</p>

    <p>Type this code on the FindMe password reset page, then choose a new password. The code expires in {{ $expiresInMinutes }} minutes.</p>

    <p>If you did not request a password reset, you can ignore this email — your password will not be changed.</p>

    <p>FindMe</p>
</body>
</html>
