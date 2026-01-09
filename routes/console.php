<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('email:send-monthly-create-new-budget-notification')
    ->hourly()
    ->monthlyOn(25, '00:00')
    ->lastDayOfMonth('00:00');

Schedule::command('email:send-weekly-bill-due-notification')
    ->hourly()
    ->weekly()
    ->mondays()
    ->at('00:00');
