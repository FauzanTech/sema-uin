<?php

namespace App\Providers;

use App\Enums\Role;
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

        // Super Admin lolos semua policy kecuali yang eksplisit menolak semua orang
        // (audit log tidak bisa diubah/dihapus siapa pun).
        Gate::before(function (User $user, string $ability, array $args = []) {
            $model = $args[0] ?? null;
            $targetAudit = $model === Activity::class || $model instanceof Activity;

            if ($targetAudit && ! in_array($ability, ['viewAny', 'view'], true)) {
                return null;
            }

            return $user->hasRole(Role::SuperAdmin->value) ? true : null;
        });
        Event::listen(Login::class, function (Login $event) {
            if ($event->user instanceof User) {
                $event->user->forceFill(['last_login_at' => now()])->saveQuietly();
            }
        });

        Gate::policy(Activity::class, ActivityPolicy::class);

        // Limiter route GET unduhan dokumen. Kunci = HMAC IP, bukan IP mentah.
        // (Form Livewire memakai RateLimiter langsung di komponennya.)
        RateLimiter::for('unduh', fn (Request $request) => Limit::perMinute(60)
            ->by(app(AnonymityHasher::class)->hash($request->ip())));
    }
}
