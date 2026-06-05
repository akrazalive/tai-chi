<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Upload Bucket: " . config('global.upload_bucket') . "\n";
echo "Storage Path (app/public): " . storage_path('app/public') . "\n";
echo "Public Path: " . public_path() . "\n";
echo "Filesystem Disks: \n";
print_r(config('filesystems.disks'));
