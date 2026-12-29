<?php

namespace App\Providers;

use App\Models\SiteLink;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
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
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
        
        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->string('email');

            return Limit::perMinute(5)->by($email.$request->ip());
        });

        View::composer('components.footer', function ($view) {
            $view->with('siteLinks', SiteLink::query()->orderBy('order')->get());
        });
    }
}
