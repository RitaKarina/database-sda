<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        Paginator::useBootstrapFive();

        Gate::define('view-admin-monitoring', static fn (User $user): bool => $user->isAdmin());

        RateLimiter::for('pengaduan-bencana', function (Request $request): Limit {
            return Limit::perMinutes(10, 5)
                ->by($request->ip() ?? 'unknown')
                ->response(static function (Request $request, array $headers) {
                    $message = 'Terlalu banyak pengiriman. Silakan coba kembali dalam 10 menit.';

                    if ($request->expectsJson()) {
                        return response()->json(['message' => $message], 429, $headers);
                    }

                    return redirect()
                        ->route('pengaduan-bencana.create')
                        ->withErrors(['rate_limit' => $message])
                        ->setStatusCode(429);
                });
        });
        RateLimiter::for('cek-tiket-pengaduan', function (Request $request): Limit {
            return Limit::perMinute(10)
                ->by($request->ip() ?? 'unknown');
        });
    }
}
