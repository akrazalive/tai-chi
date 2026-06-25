<?php

$config['server_mode'] = 'live'; //live

$config['site_name'] = env("APP_NAME", 'EDUWING');
$config['date_timezone'] = 'Asia/Dubai';
$config['datetime_format'] = 'M d, Y h:i A';
$config['date_format'] = 'M d, Y';
$config['date_format_excel'] = 'd/m/Y';
$config['default_currency_code'] = 'AED';
$config['booking_prefix'] = 'ING-';
$config['user_prefix'] = 'ING';
$config['device_prefix'] = "ING-";

$config['upload_bucket'] = env('APP_ENV') === 'local' ? 'local' : 's3'; // local dev saves locally, production uses S3
$config['upload_path'] = 'storage/';
$config['user_image_upload_dir'] = 'taichai/users/';
$config['plan_icon_upload_dir'] = 'taichai/plans/';
$config['category_image_upload_dir'] = 'taichai/categories/';
$config['voucher_image_upload_dir'] = 'taichai/vouchers/';
$config['banner_image_upload_dir'] = 'taichai/banners/';
$config['home_section_icon_upload_dir'] = 'taichai/home_sections/';
$config['vendor_docs_upload_dir'] = 'taichai/users/'; // stored path includes folder
$config['public_notification_upload_dir'] = 'taichai/public_notifications/';
$config['body_type_image_upload_dir'] = 'taichai/body_types/';
$config['special_occasion_image_upload_dir'] = 'taichai/special_occasions/';
$config['workout_image_upload_dir'] = 'taichai/workouts/images/';
$config['workout_video_upload_dir'] = 'taichai/workouts/videos/';
$config['exercise_video_upload_dir'] = 'taichai/exercises/videos/';

$config['app_allowed_roles'] = ['2', '3', '4', '5'];

$config['app_api_token'] = env('API_TOKEN', 'developerschoice');
$config['google_map_key'] = env('GOOGLE_API_KEY');
$config['google_map_key_api_call'] = env('GOOGLE_API_KEY');

$config['target_zones'] = [
    '1' => "Back",
    '2' => "Chest",
    '3' => "Arms",
    '4' => "Abs",
    '5' => "Legs"
];

$config['avoid_training_zones'] = [
    '1' => "Shoulder",
    '2' => "Back",
    '3' => "Wrist",
    '4' => "Hip",
    '5' => "Knee",
    '6' => "Ankle"
];

define('PAYMENT_TYPE_CARD', 1);
define('PAYMENT_TYPE_CASH', 2);
define('PAYMENT_TYPE_WALLET', 3);
define('PAYMENT_TYPE_APPLE_PAY', 4);
define('PAYMENT_TYPE_GOOGLE_PAY', 5);



return $config;
