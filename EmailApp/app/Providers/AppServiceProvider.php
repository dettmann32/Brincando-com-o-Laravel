<?php

namespace App\Providers;

use App\Events\UserCreated;
use App\Listeners\SendEmailListener;
use Event;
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
        Event::listen( UserCreated::class, SendEmailListener::class );
    }
}
