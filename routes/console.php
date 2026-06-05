<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('subscriptions:close-expired', function () {
    $this->call('subscriptions:close-expired');
})->purpose('Close subscriptions that have passed their end date');

Artisan::command('subscriptions:clear-tokens', function () {
    $this->call('subscriptions:clear-tokens');
})->purpose('Clear access tokens for companies with expired subscriptions');
