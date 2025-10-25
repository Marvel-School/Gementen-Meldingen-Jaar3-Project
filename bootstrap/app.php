<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Apply security headers globally
        $middleware->append(\App\Http\Middleware\SecurityHeadersMiddleware::class);
        
        // Middleware aliases
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'user' => \App\Http\Middleware\UserMiddleware::class,
            'rate.limit.complaints' => \App\Http\Middleware\RateLimitMiddleware::class,
            'abuse.detection' => \App\Http\Middleware\AbuseDetectionMiddleware::class,
            'csp' => \App\Http\Middleware\ContentSecurityPolicyMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->withSchedule(function ($schedule) {
        // Hash IP addresses older than 30 days (runs daily at 2 AM)
        $schedule->command('privacy:hash-old-ips')
            ->dailyAt('02:00')
            ->withoutOverlapping()
            ->runInBackground();
            
        // Archive complaints older than 6 months (runs daily at 1 AM)
        $schedule->command('klachten:archive-old')
            ->dailyAt('01:00')
            ->withoutOverlapping()
            ->runInBackground();
            
        // Clean up old abuse detection data (runs daily at 3 AM)
        $schedule->command('security:cleanup-abuse-data')
            ->dailyAt('03:00')
            ->withoutOverlapping()
            ->runInBackground();
    })
    ->create();
