@echo off
REM Gemeente Klachtensysteem Maintenance Script for Windows
REM This script provides common maintenance tasks

setlocal enabledelayedexpansion

REM Check if we're in the right directory
if not exist "artisan" (
    echo [ERROR] This script must be run from the Laravel project root directory
    exit /b 1
)

REM Function to show usage
if "%1"=="" goto show_usage
if "%1"=="help" goto show_usage

REM Main script logic
if "%1"=="backup" goto create_backup
if "%1"=="cleanup" goto run_cleanup
if "%1"=="logs" goto show_logs
if "%1"=="clear-logs" goto clear_logs
if "%1"=="optimize" goto optimize_app
if "%1"=="status" goto show_status
if "%1"=="test" goto run_tests
if "%1"=="all" goto run_all

goto show_usage

:show_usage
echo Usage: %0 [COMMAND]
echo.
echo Available commands:
echo   backup          Create database and file backup
echo   cleanup         Run cleanup tasks (archive old data, hash IPs, etc.)
echo   logs            Show recent log entries
echo   clear-logs      Clear old log files
echo   optimize        Optimize application (cache, autoloader, etc.)
echo   status          Show application status
echo   test            Run application tests
echo   all             Run all maintenance tasks
echo.
goto end

:create_backup
echo [TASK] Creating backup...

REM Create backup directory
set BACKUP_DIR=backups\%date:~-4,4%%date:~-10,2%%date:~-7,2%_%time:~0,2%%time:~3,2%%time:~6,2%
set BACKUP_DIR=%BACKUP_DIR: =0%
mkdir "%BACKUP_DIR%" 2>nul

echo [INFO] Creating database backup...
REM Note: Database backup would need to be customized based on the database type
REM For SQLite:
if exist "database\database.sqlite" (
    copy "database\database.sqlite" "%BACKUP_DIR%\database.sqlite"
)

echo [INFO] Creating file backup...
powershell -command "Compress-Archive -Path 'storage\app\*' -DestinationPath '%BACKUP_DIR%\storage.zip'"

echo [INFO] Backup created in: %BACKUP_DIR%
goto end

:run_cleanup
echo [TASK] Running cleanup tasks...

echo [INFO] Archiving old complaints...
php artisan klachten:archive

echo [INFO] Hashing old IP addresses...
php artisan privacy:hash-ips

echo [INFO] Cleaning up orphaned files...
php artisan storage:cleanup

echo [INFO] Cleaning up abuse data...
php artisan abuse:cleanup

echo [INFO] Cleanup completed!
goto end

:show_logs
echo [TASK] Recent log entries...

if exist "storage\logs\laravel.log" (
    powershell -command "Get-Content 'storage\logs\laravel.log' | Select-Object -Last 50"
) else (
    echo [WARNING] No log file found
)
goto end

:clear_logs
echo [TASK] Clearing old logs...

REM Delete log files older than 14 days
forfiles /p storage\logs /s /m *.log /d -14 /c "cmd /c del @path" 2>nul

REM Check if current log is too large (>100MB) and truncate if needed
for %%A in (storage\logs\laravel.log) do (
    if %%~zA gtr 104857600 (
        echo [INFO] Truncating large log file...
        powershell -command "Get-Content 'storage\logs\laravel.log' | Select-Object -Last 1000 | Set-Content 'storage\logs\laravel.log'"
    )
)

echo [INFO] Log cleanup completed!
goto end

:optimize_app
echo [TASK] Optimizing application...

echo [INFO] Clearing caches...
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

echo [INFO] Caching configuration...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo [INFO] Optimizing autoloader...
composer dump-autoload --optimize

echo [INFO] Optimization completed!
goto end

:show_status
echo [TASK] Application Status

php -v | findstr "PHP"
php artisan --version

REM Database status
php artisan migrate:status >nul 2>&1
if errorlevel 1 (
    echo Database: ❌ Connection failed
) else (
    echo Database: ✅ Connected
)

REM Storage link status
if exist "public\storage" (
    echo Storage Link: ✅ Created
) else (
    echo Storage Link: ❌ Missing
)

REM Config cache status
if exist "bootstrap\cache\config.php" (
    echo Config Cache: ✅ Cached
) else (
    echo Config Cache: ❌ Not cached
)

echo Disk Usage:
for /f %%A in ('dir /s /-c storage\logs 2^>nul ^| findstr "bytes"') do echo   Logs: %%A
for /f %%A in ('dir /s /-c storage\app 2^>nul ^| findstr "bytes"') do echo   Files: %%A

goto end

:run_tests
echo [TASK] Running tests...

php artisan test

echo [INFO] Tests completed!
goto end

:run_all
echo [TASK] Running all maintenance tasks...

call :create_backup
echo.
call :run_cleanup
echo.
call :clear_logs
echo.
call :optimize_app
echo.
call :show_status

echo [INFO] All maintenance tasks completed!
goto end

:end
pause