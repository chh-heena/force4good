<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Force4Good Contact Enquiry</title>
</head>

<body style="
    margin: 0;
    padding: 0;
    background-color: #F7F8F8;
    font-family: Arial, Helvetica, sans-serif;
    color: #252525;
">

<table width="100%" cellpadding="0" cellspacing="0" border="0"
       style="background-color: #F7F8F8; padding: 40px 15px;">

    <tr>
        <td align="center">

            <!-- Main Container -->
            <table width="100%" cellpadding="0" cellspacing="0" border="0"
                   style="
                       max-width: 620px;
                       background-color: #ffffff;
                       border-radius: 12px;
                       overflow: hidden;
                       box-shadow: 0 4px 20px rgba(33, 68, 120, 0.08);
                   ">

                <!-- Orange Top Border -->
                <tr>
                    <td style="
                        height: 6px;
                        background-color: #F7931E;
                        font-size: 0;
                        line-height: 0;
                    "></td>
                </tr>

                <!-- Header -->
                <tr>
                    <td style="
                        padding: 30px 35px;
                        background-color: #214478;
                    ">

                        <div style="
                            font-size: 27px;
                            font-weight: bold;
                            color: #ffffff;
                            letter-spacing: 0.5px;
                        ">
                            Force<span style="color: #F7931E;">4</span>Good
                        </div>

                        <div style="
                            margin-top: 8px;
                            font-size: 13px;
                            color: #DCE6F2;
                        ">
                            Contact Enquiry Notification
                        </div>

                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding: 35px 40px 40px;">

                        <!-- Title -->
                        <h1 style="
                            margin: 0 0 10px;
                            font-size: 24px;
                            line-height: 1.4;
                            color: #214478;
                        ">
                            New Contact Enquiry
                        </h1>

                        <p style="
                            margin: 0 0 28px;
                            font-size: 15px;
                            line-height: 1.6;
                            color: #666666;
                        ">
                            You have received a new enquiry through the
                            <strong style="color: #247F83;">Force4Good</strong>
                            contact form.
                        </p>

                        <!-- Details Heading -->
                        <div style="
                            margin-bottom: 12px;
                            font-size: 14px;
                            font-weight: 700;
                            color: #247F83;
                            text-transform: uppercase;
                            letter-spacing: 0.6px;
                        ">
                            Enquiry Details
                        </div>

                        <!-- Details Box -->
                        <table width="100%" cellpadding="0" cellspacing="0" border="0"
                               style="
                                   background-color: #F7F8F8;
                                   border-radius: 8px;
                                   overflow: hidden;
                               ">

                            <!-- Name -->
                            <tr>
                                <td style="
                                    padding: 16px 18px;
                                    border-bottom: 1px solid #E5E8EA;
                                    width: 100px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    color: #214478;
                                ">
                                    Name
                                </td>

                                <td style="
                                    padding: 16px 18px;
                                    border-bottom: 1px solid #E5E8EA;
                                    font-size: 14px;
                                    color: #252525;
                                ">
                                    {{ $enquiry->name }}
                                </td>
                            </tr>

                            <tr>
                                <td style="
                                    padding: 16px 18px;
                                    border-bottom: 1px solid #E5E8EA;
                                    width: 100px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    color: #214478;
                                ">
                                    Type
                                </td>
                                <td style="
                                    padding: 16px 18px;
                                    border-bottom: 1px solid #E5E8EA;
                                    font-size: 14px;
                                    color: #252525;
                                ">
                                    {{ $enquiry->type === 'feedback' ? 'Beta feedback' : 'Contact' }}
                                </td>
                            </tr>

                            <!-- Email -->
                            <tr>
                                <td style="
                                    padding: 16px 18px;
                                    width: 100px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    color: #214478;
                                ">
                                    Email
                                </td>
                                <td style="
                                    padding: 16px 18px;
                                    font-size: 14px;
                                    color: #247F83;
                                ">
                                    {{ $enquiry->email }}
                                </td>
                            </tr>

                        </table>

                        <!-- Message Heading -->
                        <div style="
                            margin-top: 30px;
                            margin-bottom: 12px;
                            font-size: 14px;
                            font-weight: 700;
                            color: #247F83;
                            text-transform: uppercase;
                            letter-spacing: 0.6px;
                        ">
                            Message
                        </div>

                        <!-- Message -->
                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td style="
                                    padding: 20px;
                                    background-color: #ffffff;
                                    border: 1px solid #E5E8EA;
                                    border-left: 4px solid #F7931E;
                                    border-radius: 7px;
                                    font-size: 15px;
                                    line-height: 1.7;
                                    color: #252525;
                                ">
                                    {{ $enquiry->message }}
                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td align="center"
                        style="
                            padding: 25px 30px 30px;
                            background-color: #214478;
                        ">

                        <div style="
                            font-size: 18px;
                            font-weight: 700;
                            color: #ffffff;
                        ">
                            Force<span style="color: #F7931E;">4</span>Good
                        </div>

                        <div style="
                            margin-top: 8px;
                            font-size: 12px;
                            color: #DCE6F2;
                        ">
                            New contact enquiry received
                        </div>

                        <div style="
                            margin: 16px auto 0;
                            width: 40px;
                            height: 3px;
                            background-color: #247F83;
                            border-radius: 3px;
                        ">

                        </div>

                        <p style="
                            margin: 16px 0 0;
                            font-size: 11px;
                            color: #B8C7D8;
                        ">
                            © {{ date('Y') }} Force4Good. All rights reserved.
                        </p>

                    </td>
                </tr>

            </table>

        </td>
    </tr>

</table>

</body>
</html>
