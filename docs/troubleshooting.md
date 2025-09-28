# Troubleshooting Guide - Gemeente Klachtensysteem

## Inhoudsopgave

1. [Algemene Problemen](#algemene-problemen)
2. [Installatie Problemen](#installatie-problemen)
3. [Database Problemen](#database-problemen)
4. [File Upload Problemen](#file-upload-problemen)
5. [Performance Problemen](#performance-problemen)
6. [Security Problemen](#security-problemen)
7. [Frontend Problemen](#frontend-problemen)
8. [Admin Interface Problemen](#admin-interface-problemen)
9. [Email Problemen](#email-problemen)
10. [Logging en Debugging](#logging-en-debugging)

## Algemene Problemen

### 500 Internal Server Error

**Symptomen**: Witte pagina of "500 Internal Server Error"

**Mogelijke Oorzaken**:
- PHP syntax errors
- Missing dependencies
- Permission problemen
- Database connectie problemen

**Oplossingen**:
```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Check permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Reinstall dependencies
composer install --no-dev --optimize-autoloader
```

### 404 Not Found Errors

**Symptomen**: Pagina's geven 404 errors

**Mogelijke Oorzaken**:
- Web server configuratie
- .htaccess problemen
- Route caching issues

**Oplossingen**:

**Apache**:
```bash
# Enable mod_rewrite
sudo a2enmod rewrite
sudo systemctl restart apache2

# Check .htaccess in public folder
# Ensure AllowOverride All in virtual host
```

**Nginx**:
```nginx
# Add to server block
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

**Laravel**:
```bash
# Clear route cache
php artisan route:clear
php artisan route:cache
```

### Class Not Found Errors

**Symptomen**: "Class 'X' not found" errors

**Oplossingen**:
```bash
# Regenerate autoloader
composer dump-autoload

# Clear compiled files
php artisan clear-compiled

# Reinstall dependencies
rm -rf vendor/
composer install
```

## Installatie Problemen

### Composer Install Fails

**Symptomen**: Composer install geeft errors

**Mogelijke Oorzaken**:
- PHP version incompatibility
- Missing PHP extensions
- Memory limits
- Network issues

**Oplossingen**:
```bash
# Check PHP version
php -v

# Check required extensions
php -m | grep -E "(pdo|mbstring|tokenizer|xml|ctype|json|bcmath|fileinfo|openssl)"

# Increase memory limit
php -d memory_limit=512M composer install

# Use specific PHP version
/usr/bin/php8.2 composer install
```

### NPM Install Fails

**Symptomen**: npm install geeft errors

**Oplossingen**:
```bash
# Clear npm cache
npm cache clean --force

# Delete node_modules and reinstall
rm -rf node_modules package-lock.json
npm install

# Use specific Node version
nvm use 18
npm install
```

### Database Migration Fails

**Symptomen**: php artisan migrate geeft errors

**Oplossingen**:
```bash
# Check database connection
php artisan tinker
DB::connection()->getPdo();

# Reset migrations (CAUTION: destroys data)
php artisan migrate:reset
php artisan migrate

# Check migration status
php artisan migrate:status

# Run specific migration
php artisan migrate --path=/database/migrations/specific_migration.php
```

## Database Problemen

### Connection Refused

**Symptomen**: "Connection refused" of "Access denied"

**Oplossingen**:
```bash
# Check database service
sudo systemctl status mysql
sudo systemctl start mysql

# Test connection manually
mysql -u username -p -h localhost

# Check .env configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gemeente_klachten
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Charset/Collation Issues

**Symptomen**: Character encoding problemen

**Oplossingen**:
```sql
-- Check database charset
SHOW CREATE DATABASE gemeente_klachten;

-- Fix charset
ALTER DATABASE gemeente_klachten CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Fix table charset
ALTER TABLE klachten CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Query Performance Issues

**Symptomen**: Langzame database queries

**Oplossingen**:
```bash
# Enable query logging
# Add to .env
DB_LOG_QUERIES=true

# Check slow queries
tail -f storage/logs/laravel.log | grep "Slow query"

# Optimize database
php artisan db:optimize

# Add indexes if needed
php artisan make:migration add_indexes_to_klachten_table
```

## File Upload Problemen

### Upload Size Limits

**Symptomen**: "File too large" errors

**Oplossingen**:

**PHP Configuration** (php.ini):
```ini
upload_max_filesize = 10M
post_max_size = 10M
max_file_uploads = 20
memory_limit = 256M
```

**Laravel Configuration**:
```env
MAX_FILE_SIZE=5120
MAX_FILES_PER_COMPLAINT=3
```

**Web Server Limits**:

**Nginx**:
```nginx
client_max_body_size 10M;
```

**Apache**:
```apache
LimitRequestBody 10485760
```

### File Permission Issues

**Symptomen**: Cannot write files, permission denied

**Oplossingen**:
```bash
# Set correct permissions
chmod -R 775 storage/
chown -R www-data:www-data storage/

# Check storage link
php artisan storage:link

# Verify disk configuration
php artisan tinker
Storage::disk('klacht_fotos')->exists('test.txt');
```

### MIME Type Validation Fails

**Symptomen**: Valid images rejected

**Oplossingen**:
```bash
# Check PHP fileinfo extension
php -m | grep fileinfo

# Install if missing (Ubuntu/Debian)
sudo apt-get install php-fileinfo

# Restart web server
sudo systemctl restart apache2
```

## Performance Problemen

### Slow Page Load Times

**Symptomen**: Pagina's laden langzaam

**Oplossingen**:
```bash
# Enable caching (production)
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Enable OPcache (php.ini)
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=4000
```

### High Memory Usage

**Symptomen**: Out of memory errors

**Oplossingen**:
```bash
# Increase PHP memory limit
memory_limit = 256M

# Optimize queries (avoid N+1)
# Use eager loading in models
$klachten = Klacht::with(['fotos', 'notities'])->get();

# Use pagination for large datasets
$klachten = Klacht::paginate(20);
```

### Database Performance

**Symptomen**: Langzame database queries

**Oplossingen**:
```sql
-- Add missing indexes
CREATE INDEX idx_klachten_status ON klachten(status);
CREATE INDEX idx_klachten_created_at ON klachten(created_at);
CREATE INDEX idx_klachten_categorie ON klachten(categorie);

-- Analyze query performance
EXPLAIN SELECT * FROM klachten WHERE status = 'open';
```

## Security Problemen

### CSRF Token Mismatch

**Symptomen**: "CSRF token mismatch" errors

**Oplossingen**:
```bash
# Clear sessions
php artisan session:clear

# Check session configuration
# Ensure APP_KEY is set
php artisan key:generate

# Verify CSRF middleware
# Check app/Http/Kernel.php
```

### Rate Limiting Issues

**Symptomen**: "Too many requests" errors

**Oplossingen**:
```bash
# Check rate limit configuration
# In config/rate-limiting.php

# Clear rate limit cache
php artisan cache:clear

# Adjust limits if needed
RATE_LIMIT_COMPLAINTS_MAX=10
RATE_LIMIT_COMPLAINTS_DECAY=60
```

### File Security Issues

**Symptomen**: Uploaded files accessible directly

**Oplossingen**:
```bash
# Ensure files are stored privately
# Check config/filesystems.php
'klacht_fotos' => [
    'driver' => 'local',
    'root' => storage_path('app/private/klacht_fotos'),
    'visibility' => 'private',
],

# Serve files through controller
Route::get('/klacht/foto/{foto}', [KlachtFotoController::class, 'show']);
```

## Frontend Problemen

### CSS/JS Not Loading

**Symptomen**: Styling ontbreekt, JavaScript werkt niet

**Oplossingen**:
```bash
# Rebuild assets
npm run dev

# For production
npm run build

# Clear browser cache
# Check network tab in browser dev tools

# Verify asset paths
php artisan route:list | grep assets
```

### Map Not Loading

**Symptomen**: Kaart toont niet of laadt niet

**Oplossingen**:
```javascript
// Check browser console for errors
// Common issues:

// 1. Network connectivity
// Check if OpenStreetMap tiles load

// 2. JavaScript errors
// Check browser console

// 3. CSP headers blocking external resources
// Check Content-Security-Policy headers
```

**CSP Configuration**:
```php
// In config/security.php
'csp' => [
    'img-src' => "'self' data: https://*.openstreetmap.org https://*.tile.openstreetmap.org",
    'script-src' => "'self' 'unsafe-inline'",
],
```

### Mobile Responsiveness Issues

**Symptomen**: Layout problemen op mobiel

**Oplossingen**:
```bash
# Rebuild CSS with latest Tailwind
npm run build

# Check viewport meta tag
<meta name="viewport" content="width=device-width, initial-scale=1">

# Test responsive classes
# Use browser dev tools device emulation
```

## Admin Interface Problemen

### Cannot Login

**Symptomen**: Login fails met correcte credentials

**Oplossingen**:
```bash
# Check user exists and has admin role
php artisan tinker
User::where('email', 'admin@gemeente.nl')->first();

# Reset admin password
php artisan tinker
$user = User::where('email', 'admin@gemeente.nl')->first();
$user->password = bcrypt('newpassword');
$user->save();

# Check admin middleware
# Verify role field in users table
```

### Session Timeout Issues

**Symptomen**: Frequent logouts

**Oplossingen**:
```env
# Increase session lifetime
SESSION_LIFETIME=120

# Check session driver
SESSION_DRIVER=file

# For production, consider database sessions
SESSION_DRIVER=database
php artisan session:table
php artisan migrate
```

### Dashboard Statistics Wrong

**Symptomen**: Incorrect numbers on dashboard

**Oplossingen**:
```bash
# Clear application cache
php artisan cache:clear

# Check database queries
php artisan tinker
Klacht::count();
Klacht::where('status', 'open')->count();

# Verify soft deletes
Klacht::withTrashed()->count();
```

## Email Problemen

### Emails Not Sending

**Symptomen**: Notification emails niet verzonden

**Oplossingen**:
```env
# Check mail configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls

# Test email configuration
php artisan tinker
Mail::raw('Test email', function($msg) {
    $msg->to('test@example.com')->subject('Test');
});
```

### Queue Issues

**Symptomen**: Emails in queue maar niet verzonden

**Oplossingen**:
```bash
# Check queue configuration
QUEUE_CONNECTION=database

# Create jobs table
php artisan queue:table
php artisan migrate

# Process queue
php artisan queue:work

# Check failed jobs
php artisan queue:failed
php artisan queue:retry all
```

## Logging en Debugging

### Enable Debug Mode

**Voor Development**:
```env
APP_DEBUG=true
LOG_LEVEL=debug
```

**BELANGRIJK**: Zet `APP_DEBUG=false` in productie!

### Log Locations

```bash
# Application logs
tail -f storage/logs/laravel.log

# Web server logs
tail -f /var/log/apache2/error.log
tail -f /var/log/nginx/error.log

# PHP logs
tail -f /var/log/php8.2-fpm.log
```

### Debug Commands

```bash
# Check application status
php artisan about

# Check configuration
php artisan config:show

# Check routes
php artisan route:list

# Check database connection
php artisan db:show

# Check scheduled tasks
php artisan schedule:list
```

### Performance Profiling

```bash
# Enable query logging
DB_LOG_QUERIES=true

# Use Laravel Telescope (development)
composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate
```

## Monitoring en Alerting

### Health Checks

```bash
# Create health check endpoint
Route::get('/health', function() {
    return response()->json([
        'status' => 'ok',
        'database' => DB::connection()->getPdo() ? 'connected' : 'disconnected',
        'storage' => Storage::disk('klacht_fotos')->exists('.') ? 'accessible' : 'inaccessible',
    ]);
});
```

### Log Monitoring

```bash
# Monitor for errors
tail -f storage/logs/laravel.log | grep ERROR

# Monitor for slow queries
tail -f storage/logs/laravel.log | grep "Slow query"

# Monitor disk space
df -h
```

### Automated Monitoring

**Cron Job voor Health Check**:
```bash
# Add to crontab
*/5 * * * * curl -f http://your-domain.com/health || echo "Health check failed" | mail -s "Alert" admin@gemeente.nl
```

## Emergency Procedures

### Site Down

1. **Check server status**
   ```bash
   systemctl status apache2
   systemctl status mysql
   ```

2. **Check disk space**
   ```bash
   df -h
   ```

3. **Check logs**
   ```bash
   tail -100 storage/logs/laravel.log
   ```

4. **Enable maintenance mode**
   ```bash
   php artisan down --message="Onderhoud in uitvoering"
   ```

### Data Recovery

1. **Database backup restore**
   ```bash
   mysql -u username -p gemeente_klachten < backup.sql
   ```

2. **File backup restore**
   ```bash
   tar -xzf storage_backup.tar.gz -C storage/
   ```

### Security Incident

1. **Enable maintenance mode**
2. **Change all passwords**
3. **Check logs for suspicious activity**
4. **Update system and dependencies**
5. **Notify stakeholders**

## Contact Informatie

### Technische Ondersteuning
- **Email**: it-support@gemeente.nl
- **Telefoon**: [nummer]
- **Beschikbaarheid**: 24/7 voor kritieke issues

### Escalatie
- **Level 1**: Systeembeheerder
- **Level 2**: IT Manager
- **Level 3**: External vendor

---

*Laatste update: [Datum]*
*Voor de meest recente versie, check: [repository URL]*