<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Tour Inquiry Received</title></head>
<body style="font-family: Arial, Helvetica, sans-serif; background:#f4f6f8; margin:0; padding:24px; color:#1f2937;">
    <div style="max-width:620px; margin:0 auto; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb;">
        <div style="background:#144230; color:#ffffff; padding:22px 28px; border-bottom:4px solid #D2912A;">
            <h2 style="margin:0; font-size:20px;">Thank You for Your Inquiry, {{ $inquiry->name }}!</h2>
            <p style="margin:6px 0 0; font-size:13px; opacity:0.85;">Senuka Tours — Curated Sri Lanka Travel Experiences</p>
        </div>
        <div style="padding:26px 28px; font-size:14px; line-height:1.65;">
            <p style="margin-top:0;">We have received your inquiry regarding:</p>
            <div style="background:#ebf5f0; border-left:4px solid #144230; padding:12px 16px; border-radius:6px; margin-bottom:20px;">
                <strong style="font-size:16px; color:#144230;">{{ $inquiry->tour?->title ?? 'Sri Lanka Tour Package' }}</strong>
            </div>

            <p>One of our Sri Lanka travel specialists will review your preferences and get in touch with you shortly via <strong>{{ $inquiry->contact_method_label }}</strong>.</p>

            <div style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:14px 18px; margin:18px 0;">
                <div style="font-size:12px; font-weight:700; text-transform:uppercase; color:#6b7280; margin-bottom:8px;">Your Submitted Details</div>
                <div><strong>Name:</strong> {{ $inquiry->name }}</div>
                <div><strong>Phone / WhatsApp:</strong> {{ $inquiry->phone }}</div>
                @if($inquiry->travel_date)<div><strong>Preferred Travel Date:</strong> {{ $inquiry->travel_date->format('F j, Y') }}</div>@endif
                @if($inquiry->travellers)<div><strong>Travellers:</strong> {{ $inquiry->travellers }}</div>@endif
                @if($inquiry->message)<div style="margin-top:6px;"><strong>Message:</strong> {{ $inquiry->message }}</div>@endif
            </div>

            <p style="font-size:12.5px; color:#6b7280; margin-bottom:0;">
                <em>Please note: This email confirms receipt of your tour inquiry only and does not constitute a confirmed booking or payment obligation.</em>
            </p>
        </div>
    </div>
</body>
</html>
