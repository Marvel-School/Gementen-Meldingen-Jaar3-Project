# Gemeente Klachtensysteem

Een webapplicatie waarmee burgers klachten over hun omgeving kunnen indienen bij de gemeente. Het systeem biedt een gebruiksvriendelijke publieke interface voor burgers en een beveiligde beheerdersinterface voor gemeentemedewerkers.

## Functionaliteiten

### Voor Burgers

-   Klachten indienen met foto's (max 3 stuks, 5MB per foto)
-   Automatische GPS-locatie detectie of handmatige adresinvoer
-   Categorieën: Straatverlichting, Zwerfvuil, Groenvoorziening, Wegdek, Overig
-   Gebruiksvriendelijke interface met responsive design

### Voor Gemeentemedewerkers

-   Beveiligd admin dashboard met klachtenstatistieken
-   Kaartweergave van alle klachten met kleurcodering
-   Klachtbeheer: status wijzigen, notities toevoegen
-   Zoek- en filterfunctionaliteit
-   Automatische archivering na 6 maanden

## Technische Specificaties

-   **Framework**: Laravel 12 (PHP 8.2+)
-   **Frontend**: Blade Templates met Tailwind CSS
-   **Database**: MySQL/PostgreSQL (configureerbaar)
-   **Kaarten**: OpenStreetMap met Leaflet.js
-   **Geocoding**: Nominatim API
-   **Beveiliging**: CSRF, XSS preventie, rate limiting
-   **Privacy**: AVG/GDPR compliant

## Systeemvereisten

-   PHP 8.2 of hoger
-   Composer
-   Node.js en npm
-   MySQL 8.0+ of PostgreSQL 13+
-   Web server (Apache/Nginx)

## Installatie

### 1. Project Setup

```bash
# Clone het project
git clone <repository-url>
cd gemeente-klachtensysteem

# Installeer PHP dependencies
composer install

# Installeer Node.js dependencies
npm install
```

### 2. Environment Configuratie

```bash
# Kopieer environment file
cp .env.example .env

# Genereer application key
php artisan key:generate
```

### 3. Database Setup

Bewerk `.env` met je database instellingen:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gemeente_klachten
DB_USERNAME=root
DB_PASSWORD=your_password
```

Voor SQLite (development):

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### 4. Database Migratie en Seeding

```bash
# Maak database aan (MySQL)
mysql -u root -p -e "CREATE DATABASE gemeente_klachten CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Of voor SQLite
touch database/database.sqlite

# Run migraties
php artisan migrate

# Seed database met test data en admin user
php artisan db:seed
```

### 5. Storage Setup

```bash
# Maak storage link
php artisan storage:link

# Zet juiste permissies (Linux/Mac)
chmod -R 775 storage bootstrap/cache
```

### 6. Frontend Assets

```bash
# Compileer assets voor development
npm run dev

# Of voor production
npm run build
```

### 7. Scheduled Tasks (Optioneel)

Voor automatische data retention, voeg toe aan crontab:

```bash
# Bewerk crontab
crontab -e

# Voeg deze regel toe:
* * * * * cd /path/to/gemeente-klachtensysteem && php artisan schedule:run >> /dev/null 2>&1
```

### 8. Web Server Configuratie

#### Apache (.htaccess is al geconfigureerd)

Zorg dat `mod_rewrite` is ingeschakeld en document root wijst naar `/public`.

#### Nginx

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/gemeente-klachtensysteem/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## Configuratie

### Belangrijke Environment Variabelen

```env
# Applicatie
APP_NAME="Gemeente Klachtensysteem"
APP_URL=http://localhost
APP_LOCALE=nl

# Database
DB_CONNECTION=mysql
DB_DATABASE=gemeente_klachten

# File Uploads
MAX_FILE_SIZE=5120
MAX_FILES_PER_COMPLAINT=3
ALLOWED_FILE_TYPES=jpg,jpeg,png

# Rate Limiting
RATE_LIMIT_COMPLAINTS_MAX=5
RATE_LIMIT_COMPLAINTS_DECAY=60

# Kaart Instellingen
MAP_DEFAULT_LAT=52.3676
MAP_DEFAULT_LNG=4.9041
MAP_DEFAULT_ZOOM=10

# Privacy
PRIVACY_IP_HASH_DAYS=30
PRIVACY_DATA_RETENTION_MONTHS=6

# Admin Account
DEFAULT_ADMIN_EMAIL=admin@gemeente.nl
DEFAULT_ADMIN_PASSWORD=admin123
```

### Admin Account

Na seeding is er een admin account beschikbaar:

-   **Email**: admin@gemeente.nl
-   **Wachtwoord**: admin123

**BELANGRIJK**: Wijzig dit wachtwoord direct na installatie!

## Onderhoud

### Database Maintenance

```bash
# Archiveer oude klachten (ouder dan 6 maanden)
php artisan klachten:archive

# Hash IP adressen (ouder dan 30 dagen)
php artisan privacy:hash-ips

# Cleanup orphaned files
php artisan storage:cleanup
```

### Backup

```bash
# Database backup
mysqldump -u username -p gemeente_klachten > backup_$(date +%Y%m%d).sql

# File backup
tar -czf storage_backup_$(date +%Y%m%d).tar.gz storage/app/
```

### Logs

```bash
# Bekijk logs
tail -f storage/logs/laravel.log

# Clear logs
php artisan log:clear
```

## Testing

```bash
# Run alle tests
php artisan test

# Run specifieke test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run tests met coverage
php artisan test --coverage
```

## Troubleshooting

### Veelvoorkomende Problemen

#### 1. "Class not found" errors

```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

#### 2. Permission errors

```bash
# Linux/Mac
sudo chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Of voor development
sudo chown -R $USER:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

#### 3. Database connection errors

-   Controleer database credentials in `.env`
-   Zorg dat database service draait
-   Controleer firewall instellingen

#### 4. File upload errors

-   Controleer `upload_max_filesize` en `post_max_size` in php.ini
-   Controleer storage permissions
-   Controleer disk space

#### 5. Map niet zichtbaar

-   Controleer internet connectie voor OpenStreetMap tiles
-   Controleer browser console voor JavaScript errors
-   Controleer CSP headers in security config

### Debug Mode

Voor development, zet in `.env`:

```env
APP_DEBUG=true
LOG_LEVEL=debug
```

**BELANGRIJK**: Zet `APP_DEBUG=false` in productie!

### Performance Optimalisatie

```bash
# Cache configuratie (productie)
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Clear cache (development)
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

## Beveiliging

### Security Checklist

-   [ ] `APP_DEBUG=false` in productie
-   [ ] Sterke database wachtwoorden
-   [ ] HTTPS configuratie
-   [ ] Firewall configuratie
-   [ ] Regular security updates
-   [ ] Backup strategie
-   [ ] Log monitoring

### Security Headers

Het systeem configureert automatisch security headers:

-   X-Content-Type-Options: nosniff
-   X-Frame-Options: DENY
-   X-XSS-Protection: 1; mode=block
-   Content Security Policy
-   Referrer Policy

## Documentatie

### Uitgebreide Handleidingen

- **[Admin Gebruikershandleiding](docs/admin-manual.md)** - Volledige handleiding voor het admin interface
- **[Deployment Guide](docs/deployment-guide.md)** - Productie deployment en configuratie
- **[Troubleshooting Guide](docs/troubleshooting.md)** - Oplossingen voor veelvoorkomende problemen
- **[Testing Guide](docs/testing-guide.md)** - Handleiding voor het testen van de applicatie

### Feature Documentatie

- **[User Authentication](docs/user-authentication-feature.md)** - Gebruikersregistratie en login systeem
- **[Status Timeline](docs/status-timeline-feature.md)** - Status wijzigingen tracking en timeline

### Development Documentatie

- **[Refactoring Summary](REFACTORING_SUMMARY.md)** - Overzicht van recente code verbeteringen
- **[Migration Guide](MIGRATION_GUIDE.md)** - Handleiding voor migratie naar nieuwe structuur

### API Documentatie

Het systeem biedt de volgende API endpoints voor admin gebruik:

- `GET /admin/api/klachten` - Klachten markers voor kaartweergave
- `GET /health` - System health check endpoint

### Configuratie Opties

#### File Upload Configuratie

```env
# Maximum bestandsgrootte in KB
MAX_FILE_SIZE=5120

# Maximum aantal bestanden per klacht
MAX_FILES_PER_COMPLAINT=3

# Toegestane bestandstypen
ALLOWED_FILE_TYPES=jpg,jpeg,png
```

#### Rate Limiting

```env
# Maximum klachten per IP per uur
RATE_LIMIT_COMPLAINTS_MAX=5

# Tijd in minuten voordat limiet reset
RATE_LIMIT_COMPLAINTS_DECAY=60
```

#### Privacy Instellingen

```env
# Dagen voordat IP adressen worden gehashed
PRIVACY_IP_HASH_DAYS=30

# Maanden voordat klachten worden gearchiveerd
PRIVACY_DATA_RETENTION_MONTHS=6
```

#### Kaart Instellingen

```env
# Standaard kaart positie (Amsterdam)
MAP_DEFAULT_LAT=52.3676
MAP_DEFAULT_LNG=4.9041
MAP_DEFAULT_ZOOM=10
```

## Scheduled Tasks

Het systeem gebruikt Laravel's task scheduler voor automatische taken:

```bash
# Voeg toe aan server crontab
* * * * * cd /path/to/gemeente-klachtensysteem && php artisan schedule:run >> /dev/null 2>&1
```

### Beschikbare Commands

```bash
# Archiveer oude klachten (ouder dan 6 maanden)
php artisan klachten:archive

# Hash IP adressen (ouder dan 30 dagen)
php artisan privacy:hash-ips

# Cleanup orphaned files
php artisan storage:cleanup

# Clear old logs
php artisan log:clear --days=30
```

## Development

### Development Setup

```bash
# Clone repository
git clone <repository-url>
cd gemeente-klachtensysteem

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate
php artisan db:seed

# Start development server
php artisan serve
npm run dev
```

### Testing

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run specific test
php artisan test --filter=CompleteWorkflowIntegrationTest
```

### Code Quality

```bash
# PHP CS Fixer
./vendor/bin/pint

# Static analysis
./vendor/bin/phpstan analyse

# Security check
composer audit
```

## Support

### Technische Ondersteuning

1. **Documentatie**: Raadpleeg de uitgebreide handleidingen in de `docs/` folder
2. **Logs**: Controleer de logs in `storage/logs/laravel.log`
3. **Health Check**: Bezoek `/health` endpoint voor system status
4. **Troubleshooting**: Zie [Troubleshooting Guide](docs/troubleshooting.md)

### Contact

- **Email**: it-support@gemeente.nl
- **Telefoon**: 14-[gemeente-nummer]
- **Documentatie**: [Repository Wiki/Docs](docs/)

### Bug Reports

Voor bug reports, gebruik de issue tracker in de repository met:
- Beschrijving van het probleem
- Stappen om te reproduceren
- Verwacht vs werkelijk gedrag
- Screenshots indien relevant
- Log entries

## Licentie

Dit project is gelicenseerd onder de MIT License. Zie het [LICENSE](LICENSE) bestand voor details.

## Changelog

Zie [CHANGELOG.md](CHANGELOG.md) voor een overzicht van wijzigingen per versie.

## Contributing

Zie [CONTRIBUTING.md](CONTRIBUTING.md) voor richtlijnen over bijdragen aan dit project.
