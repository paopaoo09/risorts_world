<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Reset your password</title>
</head>
<body style="margin:0;padding:0;background:#f4f1ec;font-family:Arial,Helvetica,sans-serif;color:#243247;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;background:#f4f1ec;">
        <tr>
            <td align="center" style="padding:36px 16px;">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="width:100%;max-width:600px;border-collapse:separate;border-spacing:0;background:#ffffff;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td align="center" style="padding:28px 24px;background:#1d3b6e;border-bottom:5px solid #9b111e;">
                            <img src="{{ asset('images/amalogo-trim.png') }}" width="150" alt="Amaryllis Cove Resorts" style="display:block;width:150px;max-width:100%;height:auto;margin:0 auto 12px;">
                            <p style="margin:0;color:#ffffff;font-family:Georgia,'Times New Roman',serif;font-size:13px;letter-spacing:2px;text-transform:uppercase;">Amaryllis Cove Resorts</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 40px 32px;">
                            <p style="margin:0 0 12px;color:#243247;font-size:16px;line-height:1.6;">Hello {{ $userName }},</p>
                            <h1 style="margin:0 0 16px;color:#1d3b6e;font-family:Georgia,'Times New Roman',serif;font-size:26px;line-height:1.25;">Reset your password</h1>
                            <p style="margin:0 0 24px;color:#536174;font-size:15px;line-height:1.7;">
                                We received a request to reset the password for your Amaryllis Cove Resorts account. Use the button below to choose a new password.
                            </p>
                            <table role="presentation" cellspacing="0" cellpadding="0" style="margin:0 auto 24px;border-collapse:collapse;">
                                <tr>
                                    <td align="center" style="border-radius:8px;background:#9b111e;">
                                        <a href="{{ $url }}" style="display:inline-block;padding:14px 28px;border:1px solid #9b111e;border-radius:8px;color:#ffffff;font-size:15px;font-weight:bold;text-decoration:none;">Reset Password</a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:0 0 18px;color:#536174;font-size:14px;line-height:1.7;">
                                This link expires in {{ $expiresIn }} minutes and can only be used once. If you did not request a reset, you can safely ignore this email; your password will remain unchanged.
                            </p>
                            <p style="margin:0 0 8px;color:#718096;font-size:12px;line-height:1.6;">If the button doesn't work, copy and paste this address into your browser:</p>
                            <p style="margin:0;word-break:break-all;font-size:12px;line-height:1.6;"><a href="{{ $url }}" style="color:#1d3b6e;">{{ $url }}</a></p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:18px 24px;background:#f8fafc;border-top:1px solid #e5eaf0;">
                            <p style="margin:0;color:#7a8798;font-size:11px;line-height:1.6;">Amaryllis Cove Resorts - This is an automated account security email.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
