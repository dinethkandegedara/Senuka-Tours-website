<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Enquiry — Senuka Tours</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f7f5; font-family: Arial, Helvetica, sans-serif; color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:28px 16px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #dce5df;">
                    <tr>
                        <td style="background:#144230; padding:24px 28px; color:#ffffff;">
                            <div style="font-size:12px; letter-spacing:1.2px; text-transform:uppercase; color:#f3c46b; font-weight:bold;">Senuka Tours · Contact Enquiry</div>
                            <h1 style="margin:8px 0 0; font-size:22px; line-height:1.3;">New Website Enquiry Received</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 18px; font-size:15px; line-height:1.6;">
                                A new contact enquiry has been submitted through the Senuka Tours website.
                            </p>

                            <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse; font-size:14px; border:1px solid #e5ece8;">
                                <tr style="background:#f8fbf9;">
                                    <td style="width:180px; font-weight:bold; border-bottom:1px solid #e5ece8;">Reference Number</td>
                                    <td style="border-bottom:1px solid #e5ece8; color:#144230; font-weight:bold;">{{ $inquiry->reference_number }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold; border-bottom:1px solid #e5ece8;">Customer Name</td>
                                    <td style="border-bottom:1px solid #e5ece8;">{{ $inquiry->name }}</td>
                                </tr>
                                <tr style="background:#f8fbf9;">
                                    <td style="font-weight:bold; border-bottom:1px solid #e5ece8;">Customer Email</td>
                                    <td style="border-bottom:1px solid #e5ece8;"><a href="mailto:{{ $inquiry->email }}" style="color:#144230;">{{ $inquiry->email }}</a></td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold; border-bottom:1px solid #e5ece8;">Phone / WhatsApp</td>
                                    <td style="border-bottom:1px solid #e5ece8;">{{ $inquiry->phone }}</td>
                                </tr>
                                <tr style="background:#f8fbf9;">
                                    <td style="font-weight:bold; border-bottom:1px solid #e5ece8;">Enquiry Subject</td>
                                    <td style="border-bottom:1px solid #e5ece8;">{{ $inquiry->subject }}</td>
                                </tr>
                                @if($inquiry->travel_date)
                                <tr>
                                    <td style="font-weight:bold; border-bottom:1px solid #e5ece8;">Preferred Travel Date</td>
                                    <td style="border-bottom:1px solid #e5ece8;">{{ $inquiry->travel_date->format('F j, Y') }}</td>
                                </tr>
                                @endif
                                @if($inquiry->travellers)
                                <tr style="background:#f8fbf9;">
                                    <td style="font-weight:bold; border-bottom:1px solid #e5ece8;">Number of Travellers</td>
                                    <td style="border-bottom:1px solid #e5ece8;">{{ $inquiry->travellers }}</td>
                                </tr>
                                @endif
                            </table>

                            <div style="margin-top:22px; padding:16px 18px; background:#f8fbf9; border-left:4px solid #144230; border-radius:6px;">
                                <div style="font-size:12px; text-transform:uppercase; font-weight:bold; color:#55655e; margin-bottom:8px;">Customer Message</div>
                                <div style="font-size:14.5px; line-height:1.65; white-space:pre-line;">{{ $inquiry->message }}</div>
                            </div>

                            <p style="margin:22px 0 0; font-size:13px; color:#6b7280;">
                                Submitted on {{ $inquiry->created_at?->format('F j, Y \a\t H:i') ?? now()->format('F j, Y \a\t H:i') }}.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
