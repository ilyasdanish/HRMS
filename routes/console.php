<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Foundation\Inspiring;

/*
|--------------------------------------------------------------------------
| Custom Artisan Commands with Purpose
|--------------------------------------------------------------------------
*/

// Example: Built-in inspire command
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ----- Hourly tasks -----
Artisan::command('run:demotions', function () {
    $this->call('demotions:apply');
})->purpose('Apply demotions based on performance or criteria');

Artisan::command('run:promotions', function () {
    $this->call('promotions:apply');
})->purpose('Apply promotions based on performance or criteria');

Artisan::command('run:attendance-check', function () {
    $this->call('attendance:check-missing');
})->purpose('Check and create attendance records for missed clock-ins');

Artisan::command('run:notify-expiry', function () {
    $this->call('notify:document-expiry');
})->purpose('Notify employees about expiring documents');

// ----- Daily tasks -----
Artisan::command('run:reset-leave', function () {
    $this->call('leave:reset-leave-balances');
})->purpose('Reset annual leave balances for all employees');

Artisan::command('run:assign-surveys', function () {
    $this->call('surveys:assign-repeat');
})->purpose('Assign repeat surveys to employees');

// ----- Weekly tasks -----
Artisan::command('run:create-weekly-activities', function () {
    $this->call('activities:create-weekly');
})->purpose('Create weekly activities for the upcoming week');


/*
|--------------------------------------------------------------------------
| Scheduling
|--------------------------------------------------------------------------
| Added withoutOverlapping() where re-entrancy could cause problems.
*/

// ----- Hourly -----
Schedule::command('inspire')->hourly();
Schedule::command('run:demotions')->hourly()->withoutOverlapping();
Schedule::command('run:promotions')->hourly()->withoutOverlapping();
Schedule::command('run:attendance-check')->hourly()->withoutOverlapping();
Schedule::command('run:notify-expiry')->hourly()->withoutOverlapping();

// ----- Daily -----
Schedule::command('run:reset-leave')->daily()->withoutOverlapping();
Schedule::command('run:assign-surveys')->daily()->withoutOverlapping();

// ----- Weekly -----
Schedule::command('run:create-weekly-activities')->sundays()->at('00:01')->withoutOverlapping();
