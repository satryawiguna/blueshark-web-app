<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Console\Commands\RequestPayment;
use Illuminate\Support\Facades\Schedule;
use App\Console\Commands\TestCommandRunning;
use App\Console\Commands\RequestFirstPayment;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::command(TestCommandRunning::class)->everyMinute();
Schedule::command(RequestFirstPayment::class)->dailyAt('14:10');
Schedule::command(RequestPayment::class)->dailyAt('14:20');
