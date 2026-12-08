<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join the Force4Good community</title>
</head>
<body style="margin:0;padding:0;background-color:#F7F8F8;font-family:Arial,Helvetica,sans-serif;color:#252525;">
<table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F7F8F8;padding:40px 15px;">
    <tr>
        <td align="center">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:620px;background-color:#ffffff;border-radius:12px;overflow:hidden;">
                <tr>
                    <td style="height:6px;background-color:#F7931E;font-size:0;line-height:0;"></td>
                </tr>
                <tr>
                    <td style="padding:30px 35px;background-color:#214478;">
                        <div style="font-size:27px;font-weight:bold;color:#ffffff;">Force<span style="color:#F7931E;">4</span>Good</div>
                        <div style="margin-top:8px;font-size:13px;color:#DCE6F2;">Awards &amp; Recognition</div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:35px 40px 40px;">
                        <h1 style="margin:0 0 12px;font-size:24px;color:#214478;">Your Force4Good certificate is ready</h1>
                        <p style="margin:0 0 18px;font-size:15px;line-height:1.6;color:#666666;">
                            Hi {{ $volunteer->name }}, thank you for taking part in The Hans Foundation Hackathon. You have been recognised for 16 hours (8 hours plus 8 bonus hours), and your certificate is now on the Force4Good awards page and your profile.
                        </p>
                        <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#666666;">
                            You can accept or decline joining the Force4Good community using the personal links below.
                        </p>
                        <p style="margin:0 0 12px;">
                            <a href="{{ $inviteUrl }}" style="display:inline-block;background:#214478;color:#ffffff;text-decoration:none;padding:12px 20px;border-radius:8px;font-weight:700;">View your certificate</a>
                        </p>
                        <p style="margin:0 0 12px;">
                            <a href="{{ $acceptUrl }}" style="display:inline-block;background:#10b981;color:#ffffff;text-decoration:none;padding:12px 20px;border-radius:8px;font-weight:700;">Accept community invite</a>
                        </p>
                        <p style="margin:0;">
                            <a href="{{ $declineUrl }}" style="display:inline-block;background:#ef4444;color:#ffffff;text-decoration:none;padding:12px 20px;border-radius:8px;font-weight:700;">Decline community invite</a>
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
