<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\ActivityPolicy;
use App\Services\AnonymityHasher;
use Carbon\Carbon;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Spatie\Activitylog\Models\Activity;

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

        Paginator::defaultView('pagination.sema');

        Event::listen(Login::class, function (Login $event) {
            if ($event->user instanceof User) {
                $event->user->forceFill(['last_login_at' => now()])->saveQuietly();
            }
        });

        // Hanya satu admin dengan akses penuh, jadi penemuan policy otomatis dimatikan.
        // File policy lama (versi multi-role) yang mungkin masih tertinggal di folder
        // app/Policies tidak akan pernah dipakai. Satu-satunya policy: audit log hanya-baca.
        Gate::guessPolicyNamesUsing(fn () => []);
        Gate::policy(Activity::class, ActivityPolicy::class);

        // Limiter route GET unduhan dokumen. Kunci = HMAC IP, bukan IP mentah.
        // (Form Livewire memakai RateLimiter langsung di komponennya.)
        RateLimiter::for('unduh', fn (Request $request) => Limit::perMinute(60)
            ->by(app(AnonymityHasher::class)->hash($request->ip())));
    }
}
