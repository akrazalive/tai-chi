<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registration OTP</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #000000;
            font-family: Arial, Helvetica, sans-serif;
            color: #333;
        }

        .card {
            max-width: 600px;
            margin: 10px auto;
            border-radius: 10px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #000000;
            border-bottom: 6px solid #EC1313;
        }

        .content {
            padding: 20px 30px;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
        }

        .otp-code {
            font-size: 32px;
            font-weight: bold;
            color: #EC1313;
            letter-spacing: 5px;
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 8px;
        }

        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>

<body style="background: #000000;">
    <div style="background: #000000; width: 100%; padding: 15px 0;">
        <div class="card">
            <div style="background:#171717; padding: 20px; text-align: center;">
                <!-- <h2 style="color: #fff; margin: 0;">{{ config('app.name') }}</h2> -->
                <img src="{{ asset('admin_assets/site_logo.png') }}" alt="{{env('APP_NAME')}}" height="50">
            </div>
            
            <div class="content">
                <p>Hi <strong>{{ $username }}</strong>,</p>

                <p>Your One-Time Password (OTP) to verify your account is:</p>

                <div class="otp-code">
                    {{ $otp }}
                </div>

                <p>Please do not share this code with anyone for security reasons.</p>

                <p>If you didn’t request this, you can safely ignore this email.</p>

                <div class="footer">
                    <p>Thanks,<br>
                    <strong>Indulge Pass Team</strong></p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
