<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
| winelist:reset puts the database back to the starting wine list and demo
| user, undoing every change. For a public demo, set WINELIST_NIGHTLY_RESET=true
| and it runs every night at 3:00 (the scheduler container runs it).
*/
Artisan::command('winelist:reset {--force : Skip the confirmation}', function () {
    if (! $this->option('force') && ! $this->confirm('Erase all changes and reload the starting data?')) {
        return 1;
    }

    $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
    $this->info('The database is back to the starting data.');

    return 0;
})->purpose('Reset the database to the starting wine list and demo user');

Schedule::command('winelist:reset --force')
    ->dailyAt('03:00')
    ->when(fn () => config('winelist.nightly_reset'));
