<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Account Activated</title>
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

        .list-items {
            margin: 20px 0;
            padding-left: 20px;
        }
        
        .list-items li {
            margin-bottom: 10px;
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

                <p class="welcome-title">Account Successfully Activated! 🎉</p>

                <p>We’re happy to inform you that your Indulge Pass vendor account is now active.</p>

                <p>You can now log in to your vendor dashboard to:</p>
                <ul class="list-items">
                    <li>Create and manage vouchers</li>
                    <li>Track redemptions</li>
                    <li>Update your business details</li>
                </ul>

                <p><strong>Login URL:</strong> <a href="{{ config('app.url') }}/vendor/login" style="color: #EC1313;">{{ config('app.url') }}/vendor/login</a></p>

                <p>If you need any assistance while getting started, our support team is here to help.</p>
                <p>Welcome aboard, and we look forward to a successful partnership! 🤝</p>

                <div class="footer">
                    <p>Regards,<br>
                    <strong>Indulge Pass Team</strong></p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
