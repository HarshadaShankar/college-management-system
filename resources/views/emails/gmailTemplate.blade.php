<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
</head>


<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">

    <div style="max-width: 600px; margin: auto; background-color: #ffffff; border: 1px solid #dddddd; border-radius: 8px; padding: 30px;">

        <div style="text-align:center; margin-bottom:16px;">
            <img src="{{ $message->embed(public_path('images/google.png')) }}"
                alt="Google"
                style="width:74px; height:24px;">
        </div>

        <h3 style="color: #333333; text-align:center">
            App password created to sign in to your
            <br>account
        </h3>

        <div style="text-align: center;">
            <table style="margin:0 auto;">
                <tr>
                    <td style="padding-right:8px;">
                        <img src="{{ $message->embed(public_path('images/profile.jpg')) }}"
                            style="width:20px;height:20px;border-radius:50%;">
                    </td>
                    <td>
                        <strong><span style="color:#000000; text-decoration:none;">
                                {{ $user->email }}
                            </span></strong>
                    </td>
                </tr>
            </table>
        </div>

        <hr style="border:none; border-top:1px solid #ddd; margin:20px 0;">

        <p style="color: #555555; line-height: 1.6; ">
            If you didn't generate this password for Laravel, someone might be using your account.
            Check and secure your account now.
        </p>

        <div style="text-align:center;">
            <a href="https://laravel.com/"
                style="display:inline-block;
              padding:12px 20px;
              background-color:#0d6efd;
              color:#ffffff;
              text-decoration:none;
              border-radius:20px;">
                Check Activity
            </a>
        </div>

        <p style="margin-top:20px; color:#555555;  text-align:center;">
            You can also see security activity at:
        </p>

        <p style="text-align:center;">
            <a href="https://myaccount.google.com/notifications"
                style="color:#0d6efd; text-decoration:none;">
                https://myaccount.google.com/notifications
            </a>
        </p>

    </div>

</body>

</html>