<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You for Contacting Senuka Tours</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f7f5; font-family: Arial, Helvetica, sans-serif; color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:28px 16px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #dce5df;">
                    <tr>
                        <td style="background:#144230; padding:26px 28px; color:#ffffff;">
                            <div style="font-size:12px; letter-spacing:1.2px; text-transform:uppercase; color:#f3c46b; font-weight:bold;">Senuka Tours · Sri Lanka</div>
                            <h1 style="margin:8px 0 0; font-size:22px; line-height:1.3;">Thank You for Getting in Touch</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 14px; font-size:15px; line-height:1.65;">Dear {{ $inquiry->name }},</p>
                            <p style="margin:0 0 18px; font-size:15px; line-height:1.65;">
                                Thank you for contacting <strong>Senuka Tours</strong>. We have received your enquiry and our team will review your travel details and respond as soon as possible.
                            </p>

                            <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse; font-size:14px; border:1px solid #e5ece8; margin-bottom:20px;">
                                <tr style="background:#f8fbf9;">
                                    <td style="width:180px; font-weight:bold; border-bottom:1px solid #e5ece8;">Reference Number</td>
                                    <td style="border-bottom:1px solid #e5ece8; color:#144230; font-weight:bold;">{{ $inquiry->reference_number }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold; border-bottom:1px solid #e5ece8;">Enquiry Type</td>
                                    <td style="border-bottom:1px solid #e5ece8;">{{ $inquiry->subject }}</td>
                                </tr>
                                @if($inquiry->travel_date)
                                <tr style="background:#f8fbf9;">
                                    <td style="font-weight:bold; border-bottom:1px solid #e5ece8;">Preferred Travel Date</td>
                                    <td style="border-bottom:1px solid #e5ece8;">{{ $inquiry->travel_date->format('F j, Y') }}</td>
                                </tr>
                                @endif
                                @if($inquiry->travellers)
                                <tr>
                                    <td style="font-weight:bold; border-bottom:1px solid #e5ece8;">Travellers</td>
                                    <td style="border-bottom:1px solid #e5ece8;">{{ $inquiry->travellers }}</td>
                                </tr>
                                @endif
                            </table>

                            <p style="margin:0 0 18px; font-size:14.5px; line-height:1.65;">
                                If you would like to reach us directly right away, you can call or message us on WhatsApp at <strong>+94 71 807 5933</strong>.
                            </p>

                            <p style="margin:0; font-size:14.5px; line-height:1.65;">
                                Warm regards,<br>
                                <strong>Senuka Tours</strong><br>
                                <span style="color:#6b7280; font-size:13px;">Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522</span>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
