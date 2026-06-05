<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Redeemed Successfully - Indulge Pass</title>
    <style>
        body { margin:0; padding:0; background:#000000; font-family: Arial, Helvetica, sans-serif; color:#333; }
        .card { max-width:600px; margin:10px auto; border-radius:10px; overflow:hidden; background:#ffffff; border:1px solid #000000; border-bottom: 6px solid #EC1313; }
        .content { padding:20px 30px; font-size:14px; line-height:1.5; color:#333; }
        .footer { margin-top:30px; font-size:12px; color:#666; }
        .details-box { background: #f9f9f9; padding: 15px; border-radius: 8px; margin: 20px 0; }
        .details-item { margin-bottom: 8px; }
        .details-label { font-weight: bold; }
    </style>
</head>
<body style="background: #000000;">
    <div style="background: #000000; width: 100%; padding: 15px 0;">
        <div class="card">
            <div style="background:#171717; padding: 20px; text-align: center;">
                <img src="{{ asset('admin_assets/site_logo.png') }}" alt="{{env('APP_NAME')}}" height="50">
            </div>
            
            <div class="content">
                <p>Dear <strong>{{ $user_name }}</strong>,</p>

                <p>We’re pleased to inform you that your voucher has been successfully redeemed.</p>

                <div class="details-box">
                    <div style="margin-bottom: 10px; font-weight: bold; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Voucher Details:</div>
                    
                    <div class="details-item">
                        <span class="details-label">Voucher Code:</span> {{ $coupon_code }}
                    </div>
                    <div class="details-item">
                        <span class="details-label">Offer:</span> {{ $discount_amount }}
                    </div>
                    <div class="details-item">
                        <span class="details-label">Amount Saved:</span> {{ $saved_amount }}
                    </div>
                    <div class="details-item">
                        <span class="details-label">Date of Redemption:</span> {{ $redemption_date }}
                    </div>
                </div>

                <p>We hope you enjoy the benefits of this offer. If you have any questions or need further assistance, please feel free to contact us.</p>

                <p>Thank you for choosing us. We look forward to serving you again!</p>

                <div class="footer">
                    <p>Best regards,<br>
                    <strong>Anil Navis</strong></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
