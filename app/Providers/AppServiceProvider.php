<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // İlan Bekçisi
        \App\Models\Listing::observe(\App\Observers\ListingObserver::class);
        
        // Mesaj ve Soru-Cevap Bekçisi (İkisi de aynı motoru kullanıyor)
        \App\Models\Message::observe(\App\Observers\MessageObserver::class);
        \App\Models\Question::observe(\App\Observers\MessageObserver::class);
    }
}