<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Force4Good community response</title>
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
                    </td>
                </tr>
                <tr>
                    <td style="padding:35px 40px 40px;">
                        @if ($status === 'accepted')
                            <h1 style="margin:0 0 12px;font-size:24px;color:#214478;">Welcome to the Force4Good community</h1>
                            <p style="margin:0;font-size:15px;line-height:1.6;color:#666666;">
                                Hi {{ $volunteer->name }}, you have accepted the invitation to join the Force4Good community. Your certificate remains on your profile and the awards page.
                            </p>
                        @else
                            <h1 style="margin:0 0 12px;font-size:24px;color:#214478;">We received your response</h1>
                            <p style="margin:0;font-size:15px;line-height:1.6;color:#666666;">
                                Hi {{ $volunteer->name }}, you declined joining the Force4Good community. Your hackathon certificate remains on your profile.
                            </p>
                        @endif
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
