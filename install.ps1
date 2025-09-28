# Gemeente Klachtensysteem Installation Script for Windows
# This script automates the installation process

param(
    [switch]$SkipNpm,
    [switch]$UseSQLite,
    [string]$DatabaseName = "gemeente_klachten"
)

# Colors for output
$ErrorColor = "Red"
$SuccessColor = "Green"
$WarningColor = "Yellow"
$InfoColor = "Cyan"

function Write-Status {
    param([string]$Message)
    Write-Host "[INFO] $Message" -ForegroundColor $InfoColor
}

function Write-Success {
    param([string]$Message)
    Write-Host "[SUCCESS] $Message" -ForegroundColor $SuccessColor
}

function Write-Warning {
    param([string]$Message)
    Write-Host "[WARNING] $Message" -ForegroundColor $WarningColor
}

function Write-Error {
    param([string]$Message)
    Write-Host "[ERROR] $Message" -ForegroundColor $ErrorColor
}

function Test-Command {
    param([string]$Command)
    try {
        Get-Command $Command -ErrorAction Stop | Out-Null
        return $true
    }
    catch {
        return $false
    }
}

Write-Host "🚀 Starting installation of Gemeente Klachtensysteem..." -ForegroundColor $InfoColor

# Check if we're in the right directory
if (-not (Test-Path "artisan")) {
    Write-Error "This script must be run from the Laravel project root directory"
    exit 1
}

# Check prerequisites
Write-Status "Checking prerequisites..."

if (-not (Test-Command "php")) {
    Write-Error "PHP is not installed or not in PATH"
    exit 1
}

if (-not (Test-Command "composer")) {
    Write-Error "Composer is not installed or not in PATH"
    exit 1
}

if (-not $SkipNpm -and -not (Test-Command "npm")) {
    Write-Error "NPM is not installed or not in PATH. Use -SkipNpm to skip frontend build."
    exit 1
}

Write-Success "Prerequisites check passed!"

# Check PHP version
$phpVersion = php -r "echo PHP_VERSION;"
Write-Status "PHP Version: $phpVersion"

if ([version]$phpVersion -lt [version]"8.2") {
    Write-Error "PHP 8.2 or higher is required. Current version: $phpVersion"
    exit 1
}

# Install Composer dependencies
Write-Status "Installing Composer dependencies..."
try {
    composer install
    Write-Success "Composer dependencies installed!"
}
catch {
    Write-Error "Failed to install Composer dependencies"
    exit 1
}

# Install NPM dependencies (if not skipped)
if (-not $SkipNpm) {
    Write-Status "Installing NPM dependencies..."
    try {
        npm install
        Write-Success "NPM dependencies installed!"
    }
    catch {
        Write-Error "Failed to install NPM dependencies"
        exit 1
    }
}

# Copy environment file
if (-not (Test-Path ".env")) {
    Write-Status "Creating .env file from .env.example..."
    Copy-Item ".env.example" ".env"
    Write-Success ".env file created!"
} else {
    Write-Warning ".env file already exists, skipping..."
}

# Generate application key
Write-Status "Generating application key..."
php artisan key:generate

# Configure database
if ($UseSQLite) {
    Write-Status "Configuring SQLite database..."
    
    # Create SQLite database file
    $dbPath = "database\database.sqlite"
    if (-not (Test-Path $dbPath)) {
        New-Item -ItemType File -Path $dbPath -Force | Out-Null
        Write-Success "SQLite database file created!"
    }
    
    # Update .env for SQLite
    (Get-Content ".env") -replace "DB_CONNECTION=mysql", "DB_CONNECTION=sqlite" | Set-Content ".env"
    (Get-Content ".env") -replace "DB_DATABASE=gemeente_klachten", "DB_DATABASE=database/database.sqlite" | Set-Content ".env"
    
} else {
    Write-Status "Configuring MySQL database..."
    Write-Warning "Please ensure MySQL is running and create the database manually:"
    Write-Warning "  CREATE DATABASE $DatabaseName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    
    # Update .env for MySQL
    (Get-Content ".env") -replace "DB_DATABASE=gemeente_klachten", "DB_DATABASE=$DatabaseName" | Set-Content ".env"
}

# Run database migrations
Write-Status "Running database migrations..."
try {
    php artisan migrate
    Write-Success "Database migrations completed!"
}
catch {
    Write-Error "Database migration failed. Please check your database configuration."
    Write-Warning "You can run 'php artisan migrate' manually after fixing the database connection."
}

# Seed database
Write-Status "Seeding database with initial data..."
try {
    php artisan db:seed
    Write-Success "Database seeded successfully!"
}
catch {
    Write-Warning "Database seeding failed. You can run 'php artisan db:seed' manually later."
}

# Create storage link
Write-Status "Creating storage link..."
try {
    php artisan storage:link
    Write-Success "Storage link created!"
}
catch {
    Write-Warning "Failed to create storage link. You may need to run this manually."
}

# Build frontend assets (if not skipped)
if (-not $SkipNpm) {
    Write-Status "Building frontend assets..."
    try {
        npm run build
        Write-Success "Frontend assets built successfully!"
    }
    catch {
        Write-Warning "Failed to build frontend assets. You can run 'npm run build' manually."
    }
}

# Set up scheduled tasks (Windows Task Scheduler)
Write-Status "Setting up scheduled tasks..."
Write-Warning "To enable automatic data retention, please set up Windows Task Scheduler manually:"
Write-Warning "  1. Open Task Scheduler"
Write-Warning "  2. Create tasks to run these commands daily:"
Write-Warning "     - php artisan klachten:archive (at 2:00 AM)"
Write-Warning "     - php artisan privacy:hash-ips (at 3:00 AM)"
Write-Warning "     - php artisan storage:cleanup (weekly on Sunday at 4:00 AM)"

Write-Success "✅ Installation completed successfully!"

Write-Host ""
Write-Host "🎉 Gemeente Klachtensysteem is now installed!" -ForegroundColor $SuccessColor
Write-Host ""
Write-Host "Next steps:" -ForegroundColor $InfoColor
Write-Host "1. Configure your web server to point to the 'public' directory" -ForegroundColor $WarningColor
Write-Host "2. Update the .env file with your specific settings" -ForegroundColor $WarningColor
Write-Host "3. Test the application by visiting your configured URL" -ForegroundColor $WarningColor
Write-Host "4. Login to admin panel with:" -ForegroundColor $WarningColor
Write-Host "   Email: admin@gemeente.nl" -ForegroundColor $WarningColor
Write-Host "   Password: admin123" -ForegroundColor $WarningColor
Write-Host "5. CHANGE THE DEFAULT ADMIN PASSWORD!" -ForegroundColor $ErrorColor
Write-Host ""
Write-Host "For development, you can start the built-in server:" -ForegroundColor $InfoColor
Write-Host "  php artisan serve" -ForegroundColor $InfoColor
Write-Host ""
Write-Host "For maintenance tasks, use:" -ForegroundColor $InfoColor
Write-Host "  .\maintenance.bat [command]" -ForegroundColor $InfoColor