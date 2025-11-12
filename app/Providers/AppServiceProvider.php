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
        
        $this->app->bind(
            \App\Services\Contracts\KlachtFotoServiceInterface::class,
            \App\Services\KlachtFotoService::class
        );
        
        $this->app->bind(
            \App\Services\Contracts\CacheServiceInterface::class,
            \App\Services\CacheService::class
        );
        
        $this->app->bind(
            \App\Services\Contracts\DataExportServiceInterface::class,
            \App\Services\DataExportService::class
        );
        
        $this->app->bind(
            \App\Services\Contracts\AdminNotitieServiceInterface::class,
            \App\Services\AdminNotitieService::class
        );
        
        $this->app->bind(
            \App\Services\Contracts\KlachtTrackingServiceInterface::class,
            \App\Services\KlachtTrackingService::class
        );
        
        $this->app->bind(
            \App\Services\Contracts\PersonalDataServiceInterface::class,
            \App\Services\PersonalDataService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register model observers
        \App\Models\Klacht::observe(\App\Observers\KlachtObserver::class);
        \App\Models\KlachtFoto::observe(\App\Observers\KlachtFotoObserver::class);
        
        // Register route model binding for KlachtFoto
        \Illuminate\Support\Facades\Route::model('foto', \App\Models\KlachtFoto::class);
    }
}
