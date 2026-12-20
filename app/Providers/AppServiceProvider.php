<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Nama hari/bulan & diffForHumans dalam bahasa Indonesia.
        Carbon::setLocale(config('app.locale'));

        // Di luar produksi: lazy loading (N+1), atribut yang tidak di-select,
        // dan mass assignment yang dibuang diam-diam langsung jadi error.
        Model::shouldBeStrict(! $this->app->isProduction());
    }
}
