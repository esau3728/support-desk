<?php

namespace App\Providers;

use App\Support\TicketStats;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(TicketStats::class);
    }

    public function boot(): void
    {
        // Fail loudly on N+1 queries and mistyped attributes while developing.
        Model::shouldBeStrict(! $this->app->isProduction());

        URL::forceHttps($this->app->isProduction());

        $this->configureRateLimits();
    }

    private function configureRateLimits(): void
    {
        // The first limit slows guessing one account, the second slows trying many accounts.
        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(5)->by('account:'.Str::lower($request->string('email')).'|'.$request->ip()),
            Limit::perMinute(20)->by('ip:'.$request->ip()),
        ]);

        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(60)
            ->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('webhook', fn (Request $request) => Limit::perMinute(120)->by($request->ip()));
    }
}
