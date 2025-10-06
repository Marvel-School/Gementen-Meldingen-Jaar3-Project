<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register policies
        \Illuminate\Support\Facades\Gate::policy(
            \App\Models\Klacht::class,
            \App\Policies\KlachtPolicy::class
        );

        // Register repositories
        $this->app->bind(
            \App\Repositories\KlachtRepositoryInterface::class,
            \App\Repositories\KlachtRepository::class
        );

        // Register services
        $this->app->bind(
            \App\Services\Contracts\GeocodingServiceInterface::class,
            \App\Services\GeocodingService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register model observers
        \App\Models\Klacht::observe(\App\Observers\KlachtObserver::class);
    }
}
