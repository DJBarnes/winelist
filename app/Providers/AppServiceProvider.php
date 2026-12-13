<?php

namespace App\Providers;

use App\Support\Form;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\AliasLoader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Lets the views call Form::text(...) as they did in Laravel 4.
        AliasLoader::getInstance()->alias('Form', Form::class);
    }

    public function boot(): void
    {
        // Slow down password guessing: 5 attempts a minute per username and IP.
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)
            ->by(strtolower((string) $request->input('username')).'|'.$request->ip()));
    }
}
