#!/bin/bash

# Gemeente Klachtensysteem Maintenance Script
# This script provides common maintenance tasks

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_header() {
    echo -e "${BLUE}[TASK]${NC} $1"
}

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    print_error "This script must be run from the Laravel project root directory"
    exit 1
fi

# Function to show usage
show_usage() {
    echo "Usage: $0 [COMMAND]"
    echo ""
    echo "Available commands:"
    echo "  backup          Create database and file backup"
    echo "  cleanup         Run cleanup tasks (archive old data, hash IPs, etc.)"
    echo "  logs            Show recent log entries"
    echo "  clear-logs      Clear old log files"
    echo "  permissions     Fix file permissions"
    echo "  optimize        Optimize application (cache, autoloader, etc.)"
    echo "  status          Show application status"
    echo "  test            Run application tests"
    echo "  all             Run all maintenance tasks"
    echo ""
}

# Function to create backup
create_backup() {
    print_header "Creating backup..."
    
    BACKUP_DIR="backups/$(date +%Y%m%d_%H%M%S)"
    mkdir -p "$BACKUP_DIR"
    
    # Database backup
    print_status "Creating database backup..."
    DB_CONNECTION=$(php artisan tinker --execute="echo config('database.default');")
    
    if [ "$DB_CONNECTION" = "mysql" ]; then
        DB_HOST=$(php artisan tinker --execute="echo config('database.connections.mysql.host');")
        DB_PORT=$(php artisan tinker --execute="echo config('database.connections.mysql.port');")
        DB_DATABASE=$(php artisan tinker --execute="echo config('database.connections.mysql.database');")
        DB_USERNAME=$(php artisan tinker --execute="echo config('database.connections.mysql.username');")
        
        mysqldump -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USERNAME" -p "$DB_DATABASE" > "$BACKUP_DIR/database.sql"
    elif [ "$DB_CONNECTION" = "sqlite" ]; then
        DB_PATH=$(php artisan tinker --execute="echo config('database.connections.sqlite.database');")
        cp "$DB_PATH" "$BACKUP_DIR/database.sqlite"
    fi
    
    # File backup
    print_status "Creating file backup..."
    tar -czf "$BACKUP_DIR/storage.tar.gz" storage/app/
    
    print_status "Backup created in: $BACKUP_DIR"
}

# Function to run cleanup tasks
run_cleanup() {
    print_header "Running cleanup tasks..."
    
    print_status "Archiving old complaints..."
    php artisan klachten:archive
    
    print_status "Hashing old IP addresses..."
    php artisan privacy:hash-ips
    
    print_status "Cleaning up orphaned files..."
    php artisan storage:cleanup
    
    print_status "Cleaning up abuse data..."
    php artisan abuse:cleanup
    
    print_status "Cleanup completed!"
}

# Function to show logs
show_logs() {
    print_header "Recent log entries..."
    
    if [ -f "storage/logs/laravel.log" ]; then
        tail -n 50 storage/logs/laravel.log
    else
        print_warning "No log file found"
    fi
}

# Function to clear logs
clear_logs() {
    print_header "Clearing old logs..."
    
    # Keep only last 14 days of logs
    find storage/logs/ -name "*.log" -type f -mtime +14 -delete
    
    # Truncate current log if it's too large (>100MB)
    if [ -f "storage/logs/laravel.log" ]; then
        if [ $(stat -f%z "storage/logs/laravel.log" 2>/dev/null || stat -c%s "storage/logs/laravel.log") -gt 104857600 ]; then
            print_status "Truncating large log file..."
            tail -n 1000 storage/logs/laravel.log > storage/logs/laravel.log.tmp
            mv storage/logs/laravel.log.tmp storage/logs/laravel.log
        fi
    fi
    
    print_status "Log cleanup completed!"
}

# Function to fix permissions
fix_permissions() {
    print_header "Fixing file permissions..."
    
    chmod -R 775 storage bootstrap/cache
    
    if [ "$EUID" -eq 0 ]; then
        chown -R www-data:www-data storage bootstrap/cache
        print_status "Ownership set to www-data:www-data"
    else
        print_warning "Run as root to set proper ownership"
    fi
    
    print_status "Permissions fixed!"
}

# Function to optimize application
optimize_app() {
    print_header "Optimizing application..."
    
    print_status "Clearing caches..."
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
    php artisan cache:clear
    
    print_status "Caching configuration..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    
    print_status "Optimizing autoloader..."
    composer dump-autoload --optimize
    
    print_status "Optimization completed!"
}

# Function to show application status
show_status() {
    print_header "Application Status"
    
    echo "PHP Version: $(php -v | head -n1)"
    echo "Laravel Version: $(php artisan --version)"
    
    # Database status
    if php artisan migrate:status >/dev/null 2>&1; then
        echo "Database: ✅ Connected"
    else
        echo "Database: ❌ Connection failed"
    fi
    
    # Storage link status
    if [ -L "public/storage" ]; then
        echo "Storage Link: ✅ Created"
    else
        echo "Storage Link: ❌ Missing"
    fi
    
    # Cache status
    if [ -f "bootstrap/cache/config.php" ]; then
        echo "Config Cache: ✅ Cached"
    else
        echo "Config Cache: ❌ Not cached"
    fi
    
    # Disk usage
    echo "Disk Usage:"
    du -sh storage/logs/ 2>/dev/null || echo "  Logs: N/A"
    du -sh storage/app/ 2>/dev/null || echo "  Files: N/A"
    
    # Recent complaints count
    RECENT_COUNT=$(php artisan tinker --execute="echo App\\Models\\Klacht::where('created_at', '>=', now()->subDays(7))->count();")
    echo "Complaints (last 7 days): $RECENT_COUNT"
}

# Function to run tests
run_tests() {
    print_header "Running tests..."
    
    php artisan test --parallel
    
    print_status "Tests completed!"
}

# Function to run all maintenance tasks
run_all() {
    print_header "Running all maintenance tasks..."
    
    create_backup
    echo ""
    run_cleanup
    echo ""
    clear_logs
    echo ""
    fix_permissions
    echo ""
    optimize_app
    echo ""
    show_status
    
    print_status "All maintenance tasks completed!"
}

# Main script logic
case "${1:-}" in
    backup)
        create_backup
        ;;
    cleanup)
        run_cleanup
        ;;
    logs)
        show_logs
        ;;
    clear-logs)
        clear_logs
        ;;
    permissions)
        fix_permissions
        ;;
    optimize)
        optimize_app
        ;;
    status)
        show_status
        ;;
    test)
        run_tests
        ;;
    all)
        run_all
        ;;
    *)
        show_usage
        exit 1
        ;;
esac