# Gemeente Klachtensysteem

A personal web application for managing municipal complaints. Citizens can submit complaints about their environment, and administrators can manage and track these complaints through a secure dashboard.

## Features

### For Citizens

-   Submit complaints with photos (max 3 photos, 5MB each)
-   Automatic GPS location detection or manual address input
-   Categories: Street Lighting, Litter, Green Spaces, Road Surface, Other
-   Responsive design

### For Administrators

-   Secure admin dashboard with complaint statistics
-   Map view of all complaints with color coding
-   Complaint management: change status, add notes
-   Search and filter functionality

## Tech Stack

-   **Framework**: Laravel 12 (PHP 8.2+)
-   **Frontend**: Blade Templates with Tailwind CSS
-   **Database**: MySQL/PostgreSQL/SQLite
-   **Maps**: OpenStreetMap with Leaflet.js
-   **Geocoding**: Nominatim API

## Requirements

-   PHP 8.2+
-   Composer
-   Node.js and npm
-   MySQL 8.0+ / PostgreSQL 13+ / SQLite

## Installation

```bash
# Clone and install dependencies
git clone <repository-url>
cd gemeente-klachtensysteem
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env
# For SQLite (quickest):
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# Setup database
touch database/database.sqlite  # For SQLite
php artisan migrate
php artisan db:seed

# Setup storage
php artisan storage:link

# Build assets
npm run build

# Start development server
php artisan serve
```

## Configuration

Key environment variables in `.env`:

```env
APP_NAME="Gemeente Klachtensysteem"
APP_URL=http://localhost

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# File uploads
MAX_FILE_SIZE=5120
MAX_FILES_PER_COMPLAINT=3

# Map settings (default: Amsterdam)
MAP_DEFAULT_LAT=52.3676
MAP_DEFAULT_LNG=4.9041
MAP_DEFAULT_ZOOM=10
```

### Default Admin Account

After seeding:
-   **Email**: admin@gemeente.nl
-   **Password**: admin123

**Change this password immediately after installation!**

## Maintenance

### Logs

```bash
# View logs
tail -f storage/logs/laravel.log
```

### Cache Management

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Testing

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage
```

## Troubleshooting

### Common Issues

**"Class not found" errors:**
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

**Permission errors (Linux/Mac):**
```bash
chmod -R 775 storage bootstrap/cache
```

**Database connection errors:**
- Check database credentials in `.env`
- Ensure database file exists (for SQLite)

**Map not visible:**
- Check internet connection for OpenStreetMap tiles
- Check browser console for JavaScript errors

### Debug Mode

For development, set in `.env`:
```env
APP_DEBUG=true
```

**Important**: Set `APP_DEBUG=false` in production!

## Security

The application includes:
-   CSRF protection
-   XSS prevention
-   Rate limiting
-   Secure file upload validation
-   Security headers (X-Content-Type-Options, X-Frame-Options, CSP)

## API Endpoints

Admin endpoints:
- `GET /admin/api/klachten` - Complaint markers for map display
- `GET /health` - System health check

## Development

```bash
# Start development server
php artisan serve

# Watch and compile assets
npm run dev

# Run tests
php artisan test

# Code formatting
./vendor/bin/pint
```

## Support

- **Logs**: Check `storage/logs/laravel.log`
- **Health Check**: Visit `/health` endpoint
- **Diagrams**: See `docs/` folder for UML diagrams

## License

This is a personal project. All rights reserved.
