<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Boot the route service provider.
     */
    public function boot(): void
    {
        // 
        //  تعريف Rate Limiter لعملية تسجيل الدخول
        // 
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->ip());
        });

        // 
        // تحميل ملفات الراوت
        // 
        $this->routes(function () {

            // API routes
            Route::middleware('api')
            ->middleware('aspect') // passing requests in aspect
                ->prefix('api')
                ->group(base_path('routes/api.php'));
                

            // Web routes
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
