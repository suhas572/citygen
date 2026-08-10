<?php

use App\Console\Commands\HeartbeatCommand;
use App\Console\Commands\ProcessReportAgingCommand;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command(HeartbeatCommand::class)->everyFiveMinutes();
Schedule::command(ProcessReportAgingCommand::class)->everyFifteenMinutes();
