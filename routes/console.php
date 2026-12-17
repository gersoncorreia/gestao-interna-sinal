<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Backup automático diário do banco de dados às 02:30 (mantém os últimos 14 dias)
Schedule::command('db:backup --keep=14')
    ->dailyAt('02:30')
    ->withoutOverlapping()
    ->onOneServer();
