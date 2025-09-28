#!/bin/bash

# Gemeente Klachtensysteem Deployment Script
# This script handles the deployment process for the application

set -e  # Exit on any error

echo "🚀 Starting deployment of Gemeente Klachtensysteem..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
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

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    print_error "This script must be run from the Laravel project root directory"
    exit 1
fi

# Check if .env file exists
if [ ! -f ".env" ]; then
    print_error ".env file not found. Please copy .env.example to .env and configure it first."
    exit 1
fi

# Put application in maintenance mode
print_status "Putting application in maintenance mode..."
php artisan down --retry=60 --secret="gemeente-deploy-$(date +%s)"

# Function to handle cleanup on exit
cleanup() {
    print_status "Bringing application back online..."
    php artisan up
}
trap cleanup EXIT

# Pull latest changes (if using git)
if [ -d ".git" ]; then
    print_status "Pulling latest changes from git..."
    git pull origin main
fi

# Install/update Composer dependencies
print_status "Installing/updating Composer dependencies..."
composer install --no-dev --optimize-autoloader

# Install/update NPM dependencies
print_status "Installing/updating NPM dependencies..."
npm ci

# Build frontend assets
print_status "Building frontend assets..."
npm run build

# Clear and cache configuration
print_status "Optimizing configuration..."
php artisan config:clear
php artisan config:cache

# Clear and cache routes
print_status "Optimizing routes..."
php artisan route:clear
php artisan route:cache

# Clear and cache views
print_status "Optimizing views..."
php artisan view:clear
php artisan view:cache

# Run database migrations
print_status "Running database migrations..."
php artisan migrate --force

# Clear application cache
print_status "Clearing application cache..."
php artisan cache:clear

# Optimize autoloader
print_status "Optimizing autoloader..."
composer dump-autoload --optimize

# Create storage link if it doesn't exist
if [ ! -L "public/storage" ]; then
    print_status "Creating storage link..."
    php artisan storage:link
fi

# Set proper permissions
print_status "Setting proper permissions..."
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || print_warning "Could not set ownership (run as root if needed)"

# Queue restart (if using queue workers)
print_status "Restarting queue workers..."
php artisan queue:restart

print_status "✅ Deployment completed successfully!"
print_warning "Don't forget to:"
print_warning "  - Test the application functionality"
print_warning "  - Check error logs: tail -f storage/logs/laravel.log"
print_warning "  - Monitor application performance"

echo ""
echo "🎉 Gemeente Klachtensysteem is now deployed and ready!"