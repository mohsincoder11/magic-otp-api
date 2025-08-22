<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>OTP Verification</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, Helvetica, sans-serif; background-color:#f9f9f9;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f9f9f9; padding:20px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden; padding:30px;">

                    <!-- Logo -->
                    <tr>
                        <td align="center" style="padding-bottom:20px;">
                            <img src="https://yourdomain.com/logo.png" alt="Woliba" style="height:50px;">
                        </td>
                    </tr>

                    <!-- Greeting -->
                    <tr>
                        <td style="font-size:18px; font-weight:bold; color:#002b45; padding-bottom:10px;">
                            Hi {{ $name ?? 'User' }},
                        </td>
                    </tr>

                    <!-- Message -->
                    <tr>
                        <td style="font-size:15px; color:#333; line-height:1.6; padding-bottom:20px;">
                            Here is your One Time Password (OTP).<br>
                            Please use the verification code below to sign in for Woliba.<br>
                            <strong>OTP will expire in 15 minutes.</strong>
                        </td>
                    </tr>

                    <!-- OTP Box -->
                    <tr>
                        <td align="center" style="padding: 25px 0;">
                            <table cellpadding="10" cellspacing="10">
                                <tr>
                                    @foreach(str_split($otp) as $digit)
                                        <td style="background:#eef4ff; border-radius:6px; font-size:20px; font-weight:bold; color:#002b45; text-align:center; width:40px; height:40px;">
                                            {{ $digit }}
                                        </td>
                                    @endforeach
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="font-size:14px; color:#555; line-height:1.5; padding-top:20px;">
                            If you didn’t request this, you can ignore this email.
                            <br><br>
                            <strong>In Health & Wellness,</strong><br>
                            The Woliba team
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
