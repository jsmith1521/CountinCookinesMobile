<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('email:send-monthly-create-new-budget-notification')->monthlyOn(27, '08:00');

Schedule::command('email:send-weekly-bill-due-notification')->weeklyOn(2, '08:00');
