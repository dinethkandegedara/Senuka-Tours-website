<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>New Tour Inquiry</title></head>
<body style="font-family: Arial, Helvetica, sans-serif; background:#f4f6f8; margin:0; padding:24px; color:#1f2937;">
    <div style="max-width:620px; margin:0 auto; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb;">
        <div style="background:#144230; color:#ffffff; padding:22px 28px; border-bottom:4px solid #D2912A;">
            <h2 style="margin:0; font-size:20px;">New Tour Inquiry Received</h2>
            <p style="margin:6px 0 0; font-size:13px; opacity:0.85;">Senuka Tours Control Center Notification</p>
        </div>
        <div style="padding:26px 28px;">
            <p style="margin-top:0;">A new customer inquiry has been submitted for the following tour:</p>
            <div style="background:#ebf5f0; border-left:4px solid #144230; padding:12px 16px; border-radius:6px; margin-bottom:20px;">
                <strong style="font-size:16px; color:#144230;">{{ $inquiry->tour?->title ?? 'Tour #' . $inquiry->tour_id }}</strong>
                @if($inquiry->tour?->formatted_price)
                    <div style="font-size:13px; color:#4b5563; margin-top:4px;">{{ $inquiry->tour->duration_text }} • {{ $inquiry->tour->formatted_price }}</div>
                @endif
            </div>

            <table style="width:100%; border-collapse:collapse; font-size:14px;">
                <tr><td style="padding:8px 0; color:#6b7280; width:165px;">Full Name</td><td style="padding:8px 0; font-weight:600;">{{ $inquiry->name }}</td></tr>
                <tr><td style="padding:8px 0; color:#6b7280;">Email Address</td><td style="padding:8px 0;"><a href="mailto:{{ $inquiry->email }}" style="color:#144230;">{{ $inquiry->email }}</a></td></tr>
                <tr><td style="padding:8px 0; color:#6b7280;">Phone / WhatsApp</td><td style="padding:8px 0; font-weight:600;">{{ $inquiry->phone }}</td></tr>
                <tr><td style="padding:8px 0; color:#6b7280;">Preferred Contact</td><td style="padding:8px 0;">{{ $inquiry->contact_method_label }}</td></tr>
                <tr><td style="padding:8px 0; color:#6b7280;">Preferred Travel Date</td><td style="padding:8px 0;">{{ $inquiry->travel_date ? $inquiry->travel_date->format('F j, Y') : 'Not specified' }}</td></tr>
                <tr><td style="padding:8px 0; color:#6b7280;">Travellers</td><td style="padding:8px 0;">{{ $inquiry->travellers ?? 'Not specified' }}</td></tr>
            </table>

            @if($inquiry->message)
                <div style="margin-top:18px; padding:14px; background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px;">
                    <div style="font-size:12px; text-transform:uppercase; color:#6b7280; font-weight:700; margin-bottom:6px;">Additional Message</div>
                    <p style="margin:0; font-size:14px; line-height:1.6; white-space:pre-line;">{{ $inquiry->message }}</p>
                </div>
            @endif

            <div style="margin-top:24px;">
                <a href="{{ route('admin.inquiries.show', $inquiry) }}" style="display:inline-block; background:#144230; color:#ffffff; text-decoration:none; padding:11px 22px; border-radius:8px; font-weight:600; font-size:14px;">
                    View Inquiry in Admin Panel
                </a>
            </div>
        </div>
    </div>
</body>
</html>
