<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Force4Good - Contact Confirmation</title>
</head>

<body style="margin:0; padding:0; background-color:#f5f6f6; font-family:Arial, Helvetica, sans-serif; color:#252525;">

<table width="100%" cellpadding="0" cellspacing="0" border="0" 
       style="background-color:#f5f6f6; padding:35px 15px;">

    <tr>
        <td align="center">

            <!-- Main Container -->
            <table width="600" cellpadding="0" cellspacing="0" border="0"
                   style="max-width:600px; width:100%; background:#ffffff; border-radius:10px; overflow:hidden;">

                <!-- Top Brand Bar -->
                <tr>
                    <td style="height:7px; background-color:#214478; font-size:0; line-height:0;">
                        &nbsp;
                    </td>
                </tr>

                <!-- Header -->
                <tr>
                    <td style="padding:28px 40px; background:#ffffff; border-bottom:1px solid #eeeeee;">

                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td align="left" valign="middle">

                                    <!-- Replace with actual logo -->
                                    <div style="
                                        display:inline-block;
                                        font-size:24px;
                                        font-weight:bold;
                                        color:#F7931E;
                                        line-height:1;
                                    ">
                                        Force<span style="color:#214478;">4</span>Good
                                    </div>

                                    <div style="
                                        margin-top:5px;
                                        font-size:11px;
                                        color:#777777;
                                        letter-spacing:.3px;
                                    ">
                                        Inspiring Employee Giving
                                    </div>

                                </td>

                                <td align="right" valign="middle">
                                    <div style="
                                        width:42px;
                                        height:42px;
                                        line-height:42px;
                                        text-align:center;
                                        border-radius:50%;
                                        background:#F7931E;
                                        color:#ffffff;
                                        font-size:20px;
                                        font-weight:bold;
                                    ">
                                        F4G
                                    </div>
                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>

                <!-- Orange Banner -->
                <tr>
                    <td style="
                        background:#F7931E;
                        padding:38px 40px;
                        text-align:center;
                    ">

                        <div style="
                            color:#ffffff;
                            font-size:13px;
                            font-weight:bold;
                            letter-spacing:.5px;
                            text-transform:uppercase;
                            margin-bottom:15px;
                        ">
                            ✦ Thank You For Contacting Us
                        </div>

                        <div style="
                            color:#ffffff;
                            font-family:Georgia, 'Times New Roman', serif;
                            font-size:32px;
                            line-height:40px;
                            font-weight:bold;
                        ">
                            We've received<br>
                            your message
                        </div>

                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:40px;">

                        <p style="
                            margin:0 0 20px;
                            font-size:16px;
                            line-height:26px;
                            color:#252525;
                        ">
                            Hi <strong>{{ $enquiry->name }}</strong>,
                        </p>

                        <p style="
                            margin:0 0 20px;
                            font-size:15px;
                            line-height:25px;
                            color:#555555;
                        ">
                            Thanks for contacting <strong style="color:#214478;">Force4Good</strong>.
                            We have received your message and a member of our team will be in touch
                            within <strong>2 business days</strong>.
                        </p>

                        <!-- Message Box -->
                        <table width="100%" cellpadding="0" cellspacing="0" border="0"
                               style="margin:28px 0;">

                            <tr>
                                <td style="
                                    background:#f7f8f8;
                                    border-left:5px solid #F7931E;
                                    padding:22px 24px;
                                    border-radius:4px;
                                ">

                                    <div style="
                                        font-size:12px;
                                        font-weight:bold;
                                        color:#214478;
                                        text-transform:uppercase;
                                        letter-spacing:.5px;
                                        margin-bottom:12px;
                                    ">
                                        Your Message
                                    </div>

                                    <div style="
                                        font-size:14px;
                                        line-height:24px;
                                        color:#555555;
                                    ">
                                        {{ $enquiry->message }}
                                    </div>

                                </td>
                            </tr>

                        </table>

                        <p style="
                            margin:25px 0 0;
                            font-size:15px;
                            line-height:25px;
                            color:#555555;
                        ">
                            We appreciate you taking the time to get in touch with us.
                            We're looking forward to connecting with you.
                        </p>

                        <!-- CTA -->
                        <table cellpadding="0" cellspacing="0" border="0" style="margin-top:30px;">
                            <tr>
                                <td style="
                                    background:#214478;
                                    border-radius:5px;
                                ">
                                    <a href="#"
                                       style="
                                        display:inline-block;
                                        padding:14px 25px;
                                        color:#ffffff;
                                        text-decoration:none;
                                        font-size:14px;
                                        font-weight:bold;
                                    ">
                                        Visit Force4Good →
                                    </a>
                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>

                <!-- Teal Section -->
                <tr>
                    <td style="
                        background:#247F83;
                        padding:28px 40px;
                        text-align:center;
                    ">

                        <div style="
                            color:#ffffff;
                            font-family:Georgia, 'Times New Roman', serif;
                            font-size:20px;
                            font-weight:bold;
                            margin-bottom:8px;
                        ">
                            Together, we can make a difference.
                        </div>

                        <div style="
                            color:#e8f5f5;
                            font-size:13px;
                            line-height:21px;
                        ">
                            Thank you for being part of the Force4Good community.
                        </div>

                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="
                        background:#214478;
                        padding:25px 40px;
                        text-align:center;
                    ">

                        <div style="
                            color:#ffffff;
                            font-size:16px;
                            font-weight:bold;
                            margin-bottom:8px;
                        ">
                            Force4Good
                        </div>

                        <div style="
                            color:#cbd5e3;
                            font-size:12px;
                            line-height:20px;
                        ">
                            Inspiring Employee Giving
                        </div>

                        <div style="
                            margin-top:15px;
                            color:#9eafc4;
                            font-size:11px;
                            line-height:18px;
                        ">
                            This is an automated confirmation email.
                            Please do not reply directly to this email.
                        </div>

                    </td>
                </tr>

            </table>

            <!-- Bottom text -->
            <div style="
                max-width:600px;
                padding:18px 10px 0;
                text-align:center;
                color:#999999;
                font-size:11px;
                line-height:18px;
            ">
                © {{ date('Y') }} Force4Good. All rights reserved.
            </div>

        </td>
    </tr>

</table>

</body>
</html>