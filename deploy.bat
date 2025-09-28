@echo off
REM Gemeente Klachtensysteem Deployment Script for Windows
REM This script handles the deployment process for the application

setlocal enabledelayedexpansion

echo 🚀 Starting deployment of Gemeente Klachtensysteem...

REM Check if we're in the right directory
if not exist "artisan" (
    echo [ERROR] This script must be run from the Laravel project root directory
    exit /b 1
)

REM Check if .env file exists
if not exist ".env" (
    echo [ERROR] .env file not found. Please copy .env.example to .env and configure it first.
    exit /b 1
)

REM Put application in maintenance mode
echo [INFO] Putting application in maintenance mode...
php artisan down --retry=60 --secret=gemeente-deploy-%random%

REM Install/update Composer dependencies
echo [INFO] Installing/updating Composer dependencies...
composer install --no-dev --optimize-autoloader
if errorlevel 1 (
    echo [ERROR] Composer install failed
    php artisan up
    exit /b 1
)

REM Install/update NPM dependencies
echo [INFO] Installing/updating NPM dependencies...
npm ci
if errorlevel 1 (
    echo [ERROR] NPM install failed
    php artisan up
    exit /b 1
)

REM Build frontend assets
echo [INFO] Building frontend assets...
npm run build
if errorlevel 1 (
    echo [ERROR] Asset build failed
    php artisan up
    exit /b 1
)

REM Clear and cache configuration
echo [INFO] Optimizing configuration...
php artisan config:clear
php artisan config:cache

REM Clear and cache routes
echo [INFO] Optimizing routes...
php artisan route:clear
php artisan route:cache

REM Clear and cache views
echo [INFO] Optimizing views...
php artisan view:clear
php artisan view:cache

REM Run database migrations
echo [INFO] Running database migrations...
php artisan migrate --force
if errorlevel 1 (
    echo [ERROR] Database migration failed
    php artisan up
    exit /b 1
)

REM Clear application cache
echo [INFO] Clearing application cache...
php artisan cache:clear

REM Optimize autoloader
echo [INFO] Optimizing autoloader...
composer dump-autoload --optimize

REM Create storage link if it doesn't exist
if not exist "public\storage" (
    echo [INFO] Creating storage link...
    php artisan storage:link
)

REM Queue restart (if using queue workers)
echo [INFO] Restarting queue workers...
php artisan queue:restart

REM Bring application back online
echo [INFO] Bringing application back online...
php artisan up

echo [INFO] ✅ Deployment completed successfully!
echo [WARNING] Don't forget to:
echo [WARNING]   - Test the application functionality
echo [WARNING]   - Check error logs: type storage\logs\laravel.log
echo [WARNING]   - Monitor application performance

echo.
echo 🎉 Gemeente Klachtensysteem is now deployed and ready!

pause