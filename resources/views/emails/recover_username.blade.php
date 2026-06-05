<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Recover Username</title>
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

        .username-box {
            font-size: 24px;
            font-weight: bold;
            color: #EC1313;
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
                <img src="{{ asset('admin_assets/site_logo.png') }}" alt="{{env('APP_NAME')}}" height="50">
            </div>
            
            <div class="content">
                <p>Hi <strong>{{ $name }}</strong>,</p>

                <p>We received a request to help you recover your Indulge Pass username.</p>

                <p>Your registered username is:</p>
                
                <div class="username-box">
                    {{ $username }}
                </div>

                <p>You can use this username to sign in to your Indulge Pass account.</p>

                <p>If you didn’t request this email, please ignore it—your account remains secure.</p>

                <div class="footer">
                    <p>For further assistance, feel free to contact our support team.<br><br>
                    Thanks<br>
                    <strong>Team Indulge Pass</strong></p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
