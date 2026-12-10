<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Schedule::command('calendar:send-reminders')
    ->everyMinute()
    ->withoutOverlapping();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('auth:clear-legacy-reset-tokens', function () {
    $deleted = DB::table(config('auth.passwords.users.table'))->delete();

    $this->info("Cleared {$deleted} legacy password reset token(s).");
})->purpose('Clear email-keyed reset tokens before rolling back to an older image');
