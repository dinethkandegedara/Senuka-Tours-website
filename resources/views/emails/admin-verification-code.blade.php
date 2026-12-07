<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Senuka Tours Control Center Verification Code</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f7f5; font-family: Arial, Helvetica, sans-serif; color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:28px 16px;">
        <tr>
            <td align="center">
                <table width="560" cellpadding="0" cellspacing="0" style="max-width:560px; width:100%; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #dce5df;">
                    <tr>
                        <td style="background:#144230; padding:24px 28px; color:#ffffff;">
                            <div style="font-size:12px; letter-spacing:1.2px; text-transform:uppercase; color:#f3c46b; font-weight:bold;">Senuka Tours · Control Center Security</div>
                            <h1 style="margin:8px 0 0; font-size:20px;">2-Step Verification Code</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 14px; font-size:15px;">Hello {{ $adminName }},</p>
                            <p style="margin:0 0 20px; font-size:15px; line-height:1.65;">
                                @if($purpose === \App\Models\AdminVerificationCode::PURPOSE_PASSWORD_RESET)
                                    Use the 6-digit verification code below to reset your Senuka Tours Control Center password:
                                @elseif($purpose === \App\Models\AdminVerificationCode::PURPOSE_ACCOUNT_PASSWORD_CHANGE)
                                    Use the 6-digit verification code below to confirm changing your Senuka Tours Control Center password:
                                @else
                                    Use the 6-digit verification code below to complete your sign-in to the Senuka Tours Control Center:
                                @endif
                            </p>

                            <div style="text-align:center; margin:24px 0;">
                                <div style="display:inline-block; padding:16px 32px; background:#f4f8f5; border:2px dashed #144230; border-radius:12px; font-size:32px; font-weight:bold; letter-spacing:8px; color:#144230; font-family: 'Courier New', monospace;">
                                    {{ $code }}
                                </div>
                            </div>

                            <p style="margin:0 0 14px; font-size:13.5px; color:#55655e; line-height:1.6;">
                                This code expires in <strong>{{ $ttlMinutes }} minutes</strong> and can only be used once.
                            </p>
                            <p style="margin:0; font-size:13px; color:#6b7280; line-height:1.6;">
                                If you did not request this code, please ignore this email and ensure your administrator account password is secure.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
