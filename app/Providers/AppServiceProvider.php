<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Locale Bahasa Indonesia untuk Carbon (hari/bulan dalam terjemahan)
        Carbon::setLocale('id');
        setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'Indonesian');

        // Lindungi dari lazy loading di production, aktifkan strict mode
        Model::shouldBeStrict(! app()->isProduction());

        // Default password rules
        Password::defaults(fn () => Password::min(8));
    }
}

