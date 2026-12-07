<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $replySubject }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f7f5; font-family: Arial, Helvetica, sans-serif; color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:28px 16px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #dce5df;">
                    <tr>
                        <td style="background:#144230; padding:24px 28px; color:#ffffff;">
                            <div style="font-size:12px; letter-spacing:1.2px; text-transform:uppercase; color:#f3c46b; font-weight:bold;">Senuka Tours · Sri Lanka</div>
                            <h1 style="margin:8px 0 0; font-size:20px; line-height:1.35;">{{ $replySubject }}</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 14px; font-size:15px; line-height:1.65;">Dear {{ $customerName }},</p>

                            <div style="margin:0 0 22px; font-size:15px; line-height:1.72; color:#1f2937; white-space:pre-line;">{{ $replyBody }}</div>

                            @if($referenceLabel)
                                <div style="margin:0 0 20px; padding:12px 16px; background:#f8fbf9; border-left:4px solid #144230; border-radius:6px; font-size:13.5px; color:#4b5b54;">
                                    <strong>Regarding:</strong> {{ $referenceLabel }}
                                </div>
                            @endif

                            <hr style="border:none; border-top:1px solid #e5ece8; margin:22px 0;">

                            <p style="margin:0; font-size:14px; line-height:1.65; color:#4b5b54;">
                                Warm regards,<br>
                                <strong style="color:#144230;">Senuka Tours</strong><br>
                                Phone &amp; WhatsApp: <a href="tel:+94718075933" style="color:#144230; text-decoration:none;">0718075933</a> &nbsp;|&nbsp;
                                Email: <a href="mailto:info@senukatours.lk" style="color:#144230; text-decoration:none;">info@senukatours.lk</a><br>
                                <span style="font-size:12.5px; color:#6b7280;">Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522</span>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
