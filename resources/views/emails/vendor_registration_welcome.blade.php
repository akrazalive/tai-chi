<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Vendor registration confirmation email" />
    <title>Welcome to Indulge Pass - Registration Pending Approval</title>
    <style>
        /* Basic email-safe styles */
        body { margin:0; padding:0; background:#000000; font-family: Arial, Helvetica, sans-serif; color:#333; }
        table { border-collapse:collapse; }
        img { border:0; display:block; max-width:100%; height:auto; }
        .container { width:100%; background:#000000; padding:15px 0; }
        .card { max-width:600px; margin:10px auto; border-radius:10px; overflow:hidden; background:#ffffff; border:1px solid #000000; }
        .content { padding:20px 30px; font-size:13px; line-height:1.5; color:#333; }
        h1 { margin:0 0 10px; font-size:24px; text-align:center; }
        h3 { margin:0 0 10px; font-size:17px; }
        .info-box { background:#f9f9f9; padding:15px; border-radius:8px; margin:15px 0; }
        .info-row { padding:6px 0; }
        .small { font-size:12px; color:#666; }
        .cta { color:#EC1313; font-weight:600; text-decoration:none; }
        .footer-icons img { height:35px; }
    </style>
</head>
<body>
    <div class="container" role="article" aria-label="Vendor registration confirmation" style="background: #000000;">
        <div class="card" role="presentation">
            <table width="100%" role="presentation">
                <tr>
                    <td align="center" style="background:#171717;">
                        <img src="https://dxbitprojects.com/indulge/public/admin_assets/banner-015048063.png" alt="Indulge Pass" title="Indulge Pass" style="display:block; width:100%; max-width:600px;">
                    </td>
                </tr>
                <tr>
                    <td class="content">
                        <h1 style="padding-bottom: 20px;">Welcome to Indulge Pass! 🎉</h1>

                        <p style="margin:8px 0;">Hi <strong>{{ $vendor_name }}</strong>,</p>

                        <p style="margin:8px 0;">Thank you for registering as a vendor on <strong>Indulge Pass</strong>.</p>

                        <p style="margin:8px 0;">Your registration has been successfully submitted and is currently <strong>pending admin approval</strong>. Once our admin team reviews and activates your account, you will receive a confirmation email with login access.</p>

                        <div class="info-box">
                            <div class="info-row">
                                <strong>Registered Business Name:</strong> {{ $business_name }}
                            </div>
                            <div class="info-row">
                                <strong>Registered Email:</strong> {{ $email_id }}
                            </div>
                        </div>

                        <p style="margin:8px 0;"><strong>No action is required from your side at this moment.</strong></p>

                        <p style="margin:8px 0;">If you have any questions or need support, feel free to contact our team.</p>

                        <p style="margin:8px 0;">We appreciate your interest and look forward to working with you soon! 😊</p>

                        <hr style="border:none; border-top:1px solid #eee; margin:18px 0;">

                        <div class="footer">
                            <p>Regards, <br>
                            <strong>Team Indulge Pass</strong></p>
                        </div>

                        <p class="small">Do you still have questions? We are always at your service. You can email us at <a href="mailto:{{ $support_email }}" class="cta">{{ $support_email }}</a></p>

                        <hr style="border:none; border-top:1px solid #eee; margin:18px 0;">

                        <table width="100%" role="presentation">
                            <tr>
                                <td style="width:50%; padding-right:10px;">
                                    <h3>Get the Indulge Pass <br> App now!</h3>
                                    <p style="font-size:15px; margin:8px 0;">IndulgePass gives you access to exclusive restaurant offers, premium dining deals, and curated food experiences. Save more every time you dine, with handpicked restaurants and unbeatable discounts.</p>
                                    <table width="100%" role="presentation">
                                        <tr>
                                            <td style="padding-right:8px;"><a href="{{ $app_store_link }}" target="_blank"><img src="https://dxbitprojects.com/indulge/public/admin_assets/email-appstore-btn.png" alt="App Store" style="width:100%;"></a></td>
                                            <td><a href="{{ $play_store_link }}" target="_blank"><img src="https://dxbitprojects.com/indulge/public/admin_assets/email-playstore-btn.png" alt="Play Store" style="width:100%;"></a></td>
                                        </tr>
                                    </table>
                                </td>
                                <td style="width:50%;"><img src="https://dxbitprojects.com/indulge/public/admin_assets/email-mobile-app.png" alt="Mobile App" style="width:100%;"></td>
                            </tr>
                        </table>

                        <div style="text-align:center; padding-top:16px;">
                            <p style="margin:0 0 8px;">Follow us:</p>
                            <table align="center" role="presentation" style="width:40%; margin:0 auto;">
                                <tr class="footer-icons" style="text-align:center;">
                                    @if($facebook_url)
                                    <td><a href="{{ $facebook_url }}" target="_blank"><img src="https://dxbitprojects.com/indulge/public/admin_assets/email-facebook.png" alt="Facebook"></a></td>
                                    @endif
                                    @if($instagram_url)
                                    <td><a href="{{ $instagram_url }}" target="_blank"><img src="https://dxbitprojects.com/indulge/public/admin_assets/email-inta.png" alt="Instagram"></a></td>
                                    @endif
                                    @if($linkedin_url)
                                    <td><a href="{{ $linkedin_url }}" target="_blank"><img src="https://dxbitprojects.com/indulge/public/admin_assets/email-linkedin.png" alt="LinkedIn"></a></td>
                                    @endif
                                </tr>
                            </table>
                        </div>

                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
