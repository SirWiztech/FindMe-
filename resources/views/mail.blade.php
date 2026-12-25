<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>You joined the {{ $city }} FindMe waitlist</title>
</head>
<body style="margin:0;padding:0;background-color:#f2f2f2;font-family:Arial,Helvetica,sans-serif;">
<div style="display:none;max-height:0;overflow:hidden;mso-hide:all;">You joined the {{ $city }} FindMe VCF waitlist. Open this email for your confirmation and WhatsApp waitlist invite.</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f2f2f2;">
    <tr>
        <td align="center" style="padding:24px 12px;">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;background-color:#ffffff;border:1px solid #e5e5e5;">
                <tr>
                    <td style="background-color:#111111;padding:24px 32px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td style="color:#ffffff;font-size:24px;font-weight:bold;">FindMe<span style="color:#FFC629;">.</span></td>
                                <td align="right" style="color:#ffffff;font-size:13px;">{{ $city }} contact file</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td align="center" style="padding:32px 32px 8px 32px;">
                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td width="64" height="64" align="center" valign="middle" style="width:64px;height:64px;border-radius:999px;background-color:#25D366;color:#ffffff;font-size:32px;font-weight:bold;">&#10003;</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td style="padding:8px 40px 0 40px;text-align:center;">
                        <p style="margin:0;color:#128C4B;font-size:12px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;">Confirmation</p>
                        <h1 style="margin:10px 0 12px 0;color:#111111;font-size:30px;line-height:36px;">You joined the {{ $city }} VCF waitlist</h1>
                        <p style="margin:0;color:#444444;font-size:16px;line-height:24px;">
                            <strong>{{ $businessName }}</strong> is now on the {{ $city }} FindMe contact file waitlist.
                            We will use this email only to confirm your place and share your next steps.
                        </p>
                    </td>
                </tr>

                <tr>
                    <td style="padding:24px 40px 8px 40px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f7f7f7;border:1px solid #e7e7e7;">
                            <tr>
                                <td style="padding:16px 20px;border-bottom:1px solid #e7e7e7;color:#555555;font-size:14px;">City</td>
                                <td align="right" style="padding:16px 20px;border-bottom:1px solid #e7e7e7;color:#111111;font-size:14px;font-weight:bold;">{{ $city }}</td>
                            </tr>
                            <tr>
                                <td style="padding:16px 20px;border-bottom:1px solid #e7e7e7;color:#555555;font-size:14px;">Business</td>
                                <td align="right" style="padding:16px 20px;border-bottom:1px solid #e7e7e7;color:#111111;font-size:14px;font-weight:bold;">{{ $businessName }}</td>
                            </tr>
                            <tr>
                                <td style="padding:16px 20px;color:#555555;font-size:14px;">People in this file</td>
                                <td align="right" style="padding:16px 20px;color:#111111;font-size:14px;font-weight:bold;">{{ number_format($count) }} / {{ number_format($target ?? 1000) }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td style="padding:16px 40px 0 40px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f0f4f1;border:1px solid #dfe8e2;">
                            <tr>
                                <td style="padding:20px;">
                                    <p style="margin:0 0 6px 0;color:#111111;font-size:17px;font-weight:bold;">Join the WhatsApp waitlist</p>
                                    <p style="margin:0 0 14px 0;color:#555555;font-size:14px;line-height:20px;">Tap the button below to preview the group invite and join the {{ $city }} WhatsApp waitlist.</p>

                                    @if (!empty($whatsappUrl))
                                        <p style="margin:0 0 16px 0;padding:12px;background-color:#ffffff;color:#128C4B;font-size:13px;line-height:18px;word-break:break-all;">{{ $whatsappUrl }}</p>
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td bgcolor="#25D366" style="border-radius:999px;background-color:#25D366;">
                                                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" style="display:inline-block;padding:14px 28px;color:#052e16;font-size:15px;font-weight:bold;text-decoration:none;">Join WhatsApp waitlist</a>
                                                </td>
                                            </tr>
                                        </table>
                                    @else
                                        <p style="margin:0;padding:12px;background-color:#ffffff;color:#555555;font-size:13px;line-height:18px;">The WhatsApp invite link will be shared here once it is ready.</p>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td style="padding:24px 40px 32px 40px;text-align:center;">
                        <p style="margin:0;color:#777777;font-size:13px;line-height:19px;">
                            @if ($count >= ($target ?? 1000))
                                This {{ $city }} file is full. Keep your confirmation email safe for your private file link.
                            @else
                                There are {{ number_format(max(0, ($target ?? 1000) - $count)) }} spots left in this {{ $city }} file.
                            @endif
                        </p>
                    </td>
                </tr>

                <tr>
                    <td style="background-color:#f7f7f7;padding:20px 32px;border-top:1px solid #e7e7e7;text-align:center;">
                        <p style="margin:0;color:#888888;font-size:12px;line-height:18px;">
                            FindMe helps Nigerian businesses grow WhatsApp status views by saving each other's contacts city by city.
                        </p>
                        <p style="margin:8px 0 0 0;color:#888888;font-size:12px;line-height:18px;">
                            If you did not join FindMe, you can ignore this email.
                            @if (!empty($email))
                                This confirmation was sent to {{ $email }}.
                            @endif
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

</body>
</html>
