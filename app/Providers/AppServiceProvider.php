<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\UserService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(UserService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //If you want all routes with an id parameter to accept only numeric values, define a global pattern
    //     Route::pattern('id', '[0-9]+');
    //     //Rate Limiting controls how many requests a user can make within a particular time
    //     RateLimiter::for('global', function (Request $request) {
    //     return Limit::perMinute(5);
    // });
    }
}
