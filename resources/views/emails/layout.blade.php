<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subject ?? 'NAAS Developers' }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f1ea;font-family:Georgia,'Times New Roman',serif;color:#1c2b24;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f4f1ea;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background:#ffffff;border:1px solid #e6e0d4;">
                    <tr>
                        <td style="background:#1c2b24;padding:28px 32px;text-align:left;">
                            <p style="margin:0;font-family:Arial,sans-serif;letter-spacing:0.28em;font-size:13px;color:#c9b37a;">NAAS</p>
                            <p style="margin:6px 0 0;font-family:Arial,sans-serif;letter-spacing:0.22em;font-size:11px;color:#ffffff;">DEVELOPERS</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:4px;background:#c9b37a;font-size:0;line-height:0;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            @yield('content')
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px 28px;border-top:1px solid #eee8dc;font-family:Arial,sans-serif;font-size:12px;line-height:1.6;color:#6b6b6b;">
                            {{ config('naas.address') }}<br>
                            {{ config('naas.phone_display') }} · {{ config('naas.public_email') }}<br>
                            Luxury. Precision. Permanence.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
