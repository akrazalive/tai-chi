<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registration Verified</title>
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

        .welcome-title {
            font-size: 20px;
            font-weight: bold;
            color: #EC1313;
            margin-bottom: 20px;
            text-align: center;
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
                <img src="{{ asset('admin_assets/site_logo.png') }}" alt="{{env('APP_NAME')}}" height="50">
            </div>
            
            <div class="content">
                <p>Hi <strong>{{ $vendor->business_name }}</strong>,</p>

                <p class="welcome-title">Registration Verified! 🎉</p>

                <p>Great news! Your vendor registration with Indulge Pass has been successfully verified.</p>
                
                <p>Your account is now one step closer to going live. Once your account status is set to Active, you will be able to fully access all platform features.</p>

                <p>If you have any questions, please contact the Indulge Pass support team.</p>

                <div class="footer">
                    <p>Best regards,<br>
                    <strong>Indulge Pass Team</strong></p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
