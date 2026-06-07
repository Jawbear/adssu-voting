<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Closing Soon</title>
</head>
<body style="margin:0;padding:0;background-color:#fefce8;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#fefce8;padding:40px 20px;">
        <tr>
            <td align="center">
                <table width="520" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#92400e,#b45309,#d97706);padding:32px 40px;text-align:center;">
                            <h2 style="color:#FEF3C7;font-size:20px;font-weight:800;letter-spacing:3px;margin:0 0 4px 0;text-transform:uppercase;">ADSSU</h2>
                            <p style="color:#ffffff;font-size:14px;font-weight:600;margin:0;">Online Voting System</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:40px;">
                            <p style="color:#374151;font-size:15px;margin:0 0 8px 0;">Hello <strong>{{ $userName }}</strong>,</p>
                            <p style="color:#6B7280;font-size:14px;line-height:1.6;margin:0 0 24px 0;">
                                This is a friendly reminder that <strong>{{ $election->title }}</strong> is closing soon!
                            </p>

                            <div style="background:linear-gradient(135deg,#FFFBEB,#FEF3C7);border:2px solid #FDE68A;border-radius:16px;padding:28px;text-align:center;margin:0 0 24px 0;">
                                <p style="color:#92400e;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:2px;margin:0 0 8px 0;">Closing Date</p>
                                @if($election->end_date)
                                    <p style="color:#b45309;font-size:24px;font-weight:900;margin:0 0 4px 0;">
                                        {{ $election->end_date->format('F j, Y') }}
                                    </p>
                                @endif
                                <p style="color:#92400e;font-size:13px;font-weight:600;margin:0;">
                                    Don't miss your chance to vote!
                                </p>
                            </div>

                            <table cellpadding="0" cellspacing="0" style="margin:0 auto 24px auto;">
                                <tr>
                                    <td style="background:linear-gradient(135deg,#d97706,#b45309);border-radius:12px;padding:14px 32px;text-align:center;">
                                        <a href="{{ route('login') }}" style="color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;display:inline-block;">
                                            Vote Now
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="color:#9CA3AF;font-size:12px;line-height:1.5;margin:0 0 8px 0;">
                                Every vote counts! Make sure your voice is heard before the polls close.
                            </p>
                            <p style="color:#9CA3AF;font-size:12px;line-height:1.5;margin:0;">
                                🔒 If you have already voted, please ignore this reminder.
                            </p>
                        </td>
                    </tr>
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
