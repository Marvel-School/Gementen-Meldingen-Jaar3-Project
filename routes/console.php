<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Scheduled tasks for data retention and maintenance
Schedule::command('klachten:archive')->daily()->at('02:00');
Schedule::command('privacy:hash-ips')->daily()->at('03:00');
Schedule::command('storage:cleanup')->weekly()->sundays()->at('04:00');
Schedule::command('abuse:cleanup')->daily()->at('05:00');
