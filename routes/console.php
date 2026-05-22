<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
use Illuminate\Support\Facades\Schedule;

// Temizlik robotumuz her gece saat 03:00'te uyanıp eski ilanları silsin
Schedule::command('ilanlar:arsivle')->dailyAt('03:00');