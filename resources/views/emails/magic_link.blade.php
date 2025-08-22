<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Woliba Invitation</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; margin:0; padding:0;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color:#f9f9f9; padding:20px;">
        <tr>
            <td align="center">
                <table width="600" border="0" cellspacing="0" cellpadding="0" style="background-color:#ffffff; border-radius:8px; padding:30px;">
                    <!-- Logo -->
                    <tr>
                        <td align="center" style="padding-bottom:20px;">
                            <img src="https://yourdomain.com/images/woliba-logo.png" alt="Woliba" style="max-width:180px;">
                        </td>
                    </tr>

                    <!-- Greeting -->
                    <tr>
                        <td style="font-size:20px; font-weight:bold; color:#123456; padding-bottom:10px;">
                            Hi {{ $name ?? 'User' }},
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="font-size:16px; color:#333; line-height:1.6; padding-bottom:20px;">
                            Are you ready to kickstart your wellness journey and unlock amazing benefits with Woliba?<br>
                            Just click the button below to get started:
                        </td>
                    </tr>

                    <!-- Button -->
                    <tr>
                        <td align="center" style="padding:20px 0;">
                            <a href="{{ $magicLink }}" 
                               style="background-color:#f97316; color:#fff; padding:12px 30px; 
                                      text-decoration:none; font-size:16px; border-radius:6px; 
                                      display:inline-block;">
                                Register Now
                            </a>
                        </td>
                    </tr>

                    <!-- Footer Note -->
                    <tr>
                        <td style="font-size:14px; color:#333; line-height:1.6; padding-top:10px;">
                            After you register, download the Woliba app then login using your email and password created during registration.
                        </td>
                    </tr>

                    <!-- Signature -->
                    <tr>
                        <td style="font-size:14px; color:#333; padding-top:20px;">
                            In Health & Wellness,<br>
                            <strong>The Woliba team</strong>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
