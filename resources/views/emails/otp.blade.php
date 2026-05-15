<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Code</title>
</head>
<body style="margin:0;padding:0;background-color:#f0fdf4;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f0fdf4;padding:40px 20px;">
        <tr>
            <td align="center">
                <table width="480" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">
                    {{-- Header --}}
                    <tr>
                        <td style="background: linear-gradient(135deg, #047857, #059669, #065F46); padding: 32px 40px; text-align: center;">
                            <h2 style="color:#FBBF24;font-size:20px;font-weight:800;letter-spacing:3px;margin:0 0 4px 0;text-transform:uppercase;">ADSSU</h2>
                            <p style="color:#ffffff;font-size:14px;font-weight:600;margin:0;">Online Voting System</p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:40px;">
                            <p style="color:#374151;font-size:15px;margin:0 0 8px 0;">Hello <strong>{{ $fullName }}</strong>,</p>
                            <p style="color:#6B7280;font-size:14px;line-height:1.6;margin:0 0 28px 0;">
                                You're almost there! Use the verification code below to complete your voter registration.
                            </p>

                            {{-- OTP Code --}}
                            <div style="background:linear-gradient(135deg,#ECFDF5,#D1FAE5);border:2px solid #A7F3D0;border-radius:16px;padding:28px;text-align:center;margin:0 0 28px 0;">
                                <p style="color:#059669;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:2px;margin:0 0 12px 0;">Your Verification Code</p>
                                <p style="color:#047857;font-size:36px;font-weight:900;letter-spacing:12px;margin:0;font-family:'Courier New',monospace;">{{ $otp }}</p>
                            </div>

                            <p style="color:#9CA3AF;font-size:12px;line-height:1.5;margin:0 0 8px 0;">
                                ⏱ This code will expire in <strong>10 minutes</strong>.
                            </p>
                            <p style="color:#9CA3AF;font-size:12px;line-height:1.5;margin:0;">
                                🔒 If you did not request this code, please ignore this email. Do not share this code with anyone.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color:#F9FAFB;padding:20px 40px;border-top:1px solid #E5E7EB;text-align:center;">
                            <p style="color:#9CA3AF;font-size:11px;margin:0;">&copy; {{ date('Y') }} Agusan Del Sur State University</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
