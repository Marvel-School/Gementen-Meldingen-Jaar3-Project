# Deployment Guide - Gemeente Klachtensysteem

## Inhoudsopgave

1. [Deployment Overzicht](#deployment-overzicht)
2. [Server Vereisten](#server-vereisten)
3. [Production Setup](#production-setup)
4. [Security Configuratie](#security-configuratie)
5. [Performance Optimalisatie](#performance-optimalisatie)
6. [Monitoring Setup](#monitoring-setup)
7. [Backup Strategie](#backup-strategie)
8. [Maintenance Procedures](#maintenance-procedures)

## Deployment Overzicht

### Deployment Architectuur

```
[Load Balancer] → [Web Server] → [Application] → [Database]
                      ↓              ↓
                 [File Storage] [Cache/Sessions]
```

### Deployment Environments

1. **Development**: Lokale ontwikkelomgeving
2. **Staging**: Test omgeving (mirror van productie)
3. **Production**: Live omgeving

## Server Vereisten

### Minimum Specificaties

**Web Server**:
- CPU: 2 cores
- RAM: 4GB
- Storage: 50GB SSD
- OS: Ubuntu 22.04 LTS / CentOS 8

**Database Server**:
- CPU: 2 cores
- RAM: 8GB
- Storage: 100GB SSD (met backup storage)

### Software Vereisten

**Web Server**:
- PHP 8.2+
- Nginx 1.18+ of Apache 2.4+
- Composer 2.x
- Node.js 18+
- Git

**Database**:
- MySQL 8.0+ of PostgreSQL 13+

**Optioneel**:
- Redis (voor caching/sessions)
- Elasticsearch (voor zoekfunctionaliteit)

## Production Setup

### 1. Server Voorbereiding

**Ubuntu 22.04 Setup**:
```bash
# Update systeem
sudo apt update && sudo apt upgrade -y

# Installeer basis packages
sudo apt install -y curl wget git unzip software-properties-common

# Installeer PHP 8.2
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.2 php8.2-fpm php8.2-mysql php8.2-pgsql \
    php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip php8.2-gd \
    php8.2-bcmath php8.2-intl php8.2-redis php8.2-imagick

# Installeer Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Installeer Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs

# Installeer Nginx
sudo apt install -y nginx

# Installeer MySQL
sudo apt install -y mysql-server
sudo mysql_secure_installation
```

### 2. Database Setup

**MySQL Configuration**:
```sql
-- Maak database en gebruiker
CREATE DATABASE gemeente_klachten CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'klachten_user'@'localhost' IDENTIFIED BY 'secure_password_here';
GRANT ALL PRIVILEGES ON gemeente_klachten.* TO 'klachten_user'@'localhost';
FLUSH PRIVILEGES;
```

**MySQL Optimalisatie** (/etc/mysql/mysql.conf.d/mysqld.cnf):
```ini
[mysqld]
# Performance optimizations
innodb_buffer_pool_size = 2G
innodb_log_file_size = 256M
innodb_flush_log_at_trx_commit = 2
innodb_flush_method = O_DIRECT

# Character set
character-set-server = utf8mb4
collation-server = utf8mb4_unicode_ci

# Security
bind-address = 127.0.0.1
```

### 3. Application Deployment

**Directory Structure**:
```
/var/www/
├── gemeente-klachtensysteem/
│   ├── current/          # Symlink naar huidige versie
│   ├── releases/         # Versie directories
│   │   ├── 20240101120000/
│   │   └── 20240102120000/
│   ├── shared/           # Gedeelde bestanden
│   │   ├── storage/
│   │   ├── .env
│   │   └── uploads/
│   └── repo/            # Git repository
```

**Deployment Script** (deploy.sh):
```bash
#!/bin/bash

# Configuration
DEPLOY_PATH="/var/www/gemeente-klachtensysteem"
REPO_URL="https://github.com/your-org/gemeente-klachtensysteem.git"
BRANCH="main"
TIMESTAMP=$(date +%Y%m%d%H%M%S)
RELEASE_PATH="$DEPLOY_PATH/releases/$TIMESTAMP"

# Create release directory
mkdir -p $RELEASE_PATH

# Clone repository
git clone --depth 1 --branch $BRANCH $REPO_URL $RELEASE_PATH

# Install dependencies
cd $RELEASE_PATH
composer install --no-dev --optimize-autoloader
npm ci --production
npm run build

# Link shared files
ln -nfs $DEPLOY_PATH/shared/.env $RELEASE_PATH/.env
ln -nfs $DEPLOY_PATH/shared/storage $RELEASE_PATH/storage

# Set permissions
chown -R www-data:www-data $RELEASE_PATH
chmod -R 755 $RELEASE_PATH

# Run migrations (with backup)
php artisan migrate --force

# Update symlink
ln -nfs $RELEASE_PATH $DEPLOY_PATH/current

# Restart services
sudo systemctl reload php8.2-fpm
sudo systemctl reload nginx

# Clear caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Cleanup old releases (keep last 5)
cd $DEPLOY_PATH/releases
ls -t | tail -n +6 | xargs rm -rf

echo "Deployment completed: $TIMESTAMP"
```

### 4. Web Server Configuratie

**Nginx Configuration** (/etc/nginx/sites-available/gemeente-klachten):
```nginx
server {
    listen 80;
    server_name klachten.gemeente.nl;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name klachten.gemeente.nl;
    root /var/www/gemeente-klachtensysteem/current/public;
    index index.php;

    # SSL Configuration
    ssl_certificate /etc/letsencrypt/live/klachten.gemeente.nl/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/klachten.gemeente.nl/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers ECDHE-RSA-AES256-GCM-SHA512:DHE-RSA-AES256-GCM-SHA512:ECDHE-RSA-AES256-GCM-SHA384:DHE-RSA-AES256-GCM-SHA384;
    ssl_prefer_server_ciphers off;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    # File upload limits
    client_max_body_size 10M;

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript application/javascript application/xml+rss application/json;

    # Static file caching
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|woff|woff2|ttf|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # PHP handling
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    # Security
    location ~ /\.(?!well-known).* {
        deny all;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    # Logging
    access_log /var/log/nginx/gemeente-klachten.access.log;
    error_log /var/log/nginx/gemeente-klachten.error.log;
}
```

**PHP-FPM Configuration** (/etc/php/8.2/fpm/pool.d/gemeente-klachten.conf):
```ini
[gemeente-klachten]
user = www-data
group = www-data
listen = /var/run/php/php8.2-fpm-gemeente-klachten.sock
listen.owner = www-data
listen.group = www-data
listen.mode = 0660

pm = dynamic
pm.max_children = 20
pm.start_servers = 2
pm.min_spare_servers = 1
pm.max_spare_servers = 3
pm.max_requests = 500

; PHP settings
php_admin_value[upload_max_filesize] = 10M
php_admin_value[post_max_size] = 10M
php_admin_value[memory_limit] = 256M
php_admin_value[max_execution_time] = 60
```

### 5. Environment Configuration

**Production .env**:
```env
APP_NAME="Gemeente Klachtensysteem"
APP_ENV=production
APP_KEY=base64:your-generated-key-here
APP_DEBUG=false
APP_URL=https://klachten.gemeente.nl
APP_LOCALE=nl

LOG_CHANNEL=daily
LOG_LEVEL=warning
LOG_DAYS=14

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gemeente_klachten
DB_USERNAME=klachten_user
DB_PASSWORD=secure_password_here

BROADCAST_DRIVER=log
CACHE_DRIVER=redis
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
SESSION_DRIVER=redis
SESSION_LIFETIME=120

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=smtp.gemeente.nl
MAIL_PORT=587
MAIL_USERNAME=klachten@gemeente.nl
MAIL_PASSWORD=mail_password_here
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=klachten@gemeente.nl
MAIL_FROM_NAME="${APP_NAME}"

# File Upload Settings
MAX_FILE_SIZE=5120
MAX_FILES_PER_COMPLAINT=3
ALLOWED_FILE_TYPES=jpg,jpeg,png

# Rate Limiting
RATE_LIMIT_COMPLAINTS_MAX=5
RATE_LIMIT_COMPLAINTS_DECAY=60

# Privacy Settings
PRIVACY_IP_HASH_DAYS=30
PRIVACY_DATA_RETENTION_MONTHS=6

# Map Settings
MAP_DEFAULT_LAT=52.3676
MAP_DEFAULT_LNG=4.9041
MAP_DEFAULT_ZOOM=10
```

## Security Configuratie

### 1. SSL/TLS Setup

**Let's Encrypt Certificate**:
```bash
# Installeer Certbot
sudo apt install -y certbot python3-certbot-nginx

# Verkrijg certificaat
sudo certbot --nginx -d klachten.gemeente.nl

# Auto-renewal setup
sudo crontab -e
# Voeg toe: 0 12 * * * /usr/bin/certbot renew --quiet
```

### 2. Firewall Configuration

**UFW Setup**:
```bash
# Enable firewall
sudo ufw enable

# Allow SSH
sudo ufw allow ssh

# Allow HTTP/HTTPS
sudo ufw allow 80
sudo ufw allow 443

# Allow MySQL (alleen lokaal)
sudo ufw allow from 127.0.0.1 to any port 3306

# Check status
sudo ufw status
```

### 3. Fail2Ban Setup

```bash
# Installeer Fail2Ban
sudo apt install -y fail2ban

# Configuratie (/etc/fail2ban/jail.local)
[DEFAULT]
bantime = 3600
findtime = 600
maxretry = 5

[nginx-http-auth]
enabled = true

[nginx-limit-req]
enabled = true

[sshd]
enabled = true
```

### 4. Security Hardening

**File Permissions**:
```bash
# Set correct ownership
sudo chown -R www-data:www-data /var/www/gemeente-klachtensysteem

# Set directory permissions
find /var/www/gemeente-klachtensysteem -type d -exec chmod 755 {} \;

# Set file permissions
find /var/www/gemeente-klachtensysteem -type f -exec chmod 644 {} \;

# Secure sensitive files
chmod 600 /var/www/gemeente-klachtensysteem/shared/.env
```

**Hide Server Information**:
```nginx
# In nginx.conf
server_tokens off;
```

```ini
# In php.ini
expose_php = Off
```

## Performance Optimalisatie

### 1. Caching Setup

**Redis Installation**:
```bash
sudo apt install -y redis-server

# Configure Redis (/etc/redis/redis.conf)
maxmemory 1gb
maxmemory-policy allkeys-lru
```

**Application Caching**:
```bash
# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Clear cache when needed
php artisan cache:clear
```

### 2. Database Optimization

**MySQL Tuning**:
```sql
-- Add indexes for performance
CREATE INDEX idx_klachten_status_created ON klachten(status, created_at);
CREATE INDEX idx_klachten_categorie_status ON klachten(categorie, status);
CREATE INDEX idx_admin_notities_klacht_created ON admin_notities(klacht_id, created_at);

-- Analyze tables
ANALYZE TABLE klachten, klacht_fotos, admin_notities;
```

### 3. File Storage Optimization

**Storage Configuration**:
```php
// config/filesystems.php
'klacht_fotos' => [
    'driver' => 'local',
    'root' => storage_path('app/private/klacht_fotos'),
    'visibility' => 'private',
    'url' => env('APP_URL').'/klacht/foto',
],
```

## Monitoring Setup

### 1. Application Monitoring

**Health Check Endpoint**:
```php
// routes/web.php
Route::get('/health', function () {
    $checks = [
        'database' => false,
        'storage' => false,
        'cache' => false,
    ];

    try {
        DB::connection()->getPdo();
        $checks['database'] = true;
    } catch (Exception $e) {}

    try {
        Storage::disk('klacht_fotos')->exists('.');
        $checks['storage'] = true;
    } catch (Exception $e) {}

    try {
        Cache::put('health_check', true, 60);
        $checks['cache'] = Cache::get('health_check');
    } catch (Exception $e) {}

    $status = array_reduce($checks, function($carry, $check) {
        return $carry && $check;
    }, true);

    return response()->json([
        'status' => $status ? 'healthy' : 'unhealthy',
        'checks' => $checks,
        'timestamp' => now()->toISOString(),
    ], $status ? 200 : 503);
});
```

### 2. Log Monitoring

**Logrotate Configuration** (/etc/logrotate.d/gemeente-klachten):
```
/var/www/gemeente-klachtensysteem/current/storage/logs/*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
}
```

### 3. System Monitoring

**Basic Monitoring Script** (monitor.sh):
```bash
#!/bin/bash

# Check disk space
DISK_USAGE=$(df / | tail -1 | awk '{print $5}' | sed 's/%//')
if [ $DISK_USAGE -gt 80 ]; then
    echo "WARNING: Disk usage is ${DISK_USAGE}%" | mail -s "Disk Space Alert" admin@gemeente.nl
fi

# Check memory usage
MEM_USAGE=$(free | grep Mem | awk '{printf("%.0f", $3/$2 * 100.0)}')
if [ $MEM_USAGE -gt 80 ]; then
    echo "WARNING: Memory usage is ${MEM_USAGE}%" | mail -s "Memory Alert" admin@gemeente.nl
fi

# Check application health
HTTP_STATUS=$(curl -s -o /dev/null -w "%{http_code}" https://klachten.gemeente.nl/health)
if [ $HTTP_STATUS -ne 200 ]; then
    echo "ERROR: Application health check failed (HTTP $HTTP_STATUS)" | mail -s "Application Alert" admin@gemeente.nl
fi
```

## Backup Strategie

### 1. Database Backup

**Automated Backup Script** (backup-db.sh):
```bash
#!/bin/bash

BACKUP_DIR="/var/backups/gemeente-klachten"
DATE=$(date +%Y%m%d_%H%M%S)
DB_NAME="gemeente_klachten"
DB_USER="klachten_user"
DB_PASS="secure_password_here"

# Create backup directory
mkdir -p $BACKUP_DIR

# Create database backup
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/db_backup_$DATE.sql.gz

# Keep only last 30 days
find $BACKUP_DIR -name "db_backup_*.sql.gz" -mtime +30 -delete

# Upload to remote storage (optional)
# aws s3 cp $BACKUP_DIR/db_backup_$DATE.sql.gz s3://gemeente-backups/
```

### 2. File Backup

**File Backup Script** (backup-files.sh):
```bash
#!/bin/bash

BACKUP_DIR="/var/backups/gemeente-klachten"
DATE=$(date +%Y%m%d_%H%M%S)
SOURCE_DIR="/var/www/gemeente-klachtensysteem/shared/storage"

# Create backup
tar -czf $BACKUP_DIR/files_backup_$DATE.tar.gz -C $SOURCE_DIR .

# Keep only last 7 days for file backups
find $BACKUP_DIR -name "files_backup_*.tar.gz" -mtime +7 -delete
```

### 3. Backup Cron Jobs

```bash
# Add to crontab
0 2 * * * /usr/local/bin/backup-db.sh
0 3 * * * /usr/local/bin/backup-files.sh
```

## Maintenance Procedures

### 1. Regular Maintenance Tasks

**Weekly Tasks**:
```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Clear old logs
php artisan log:clear --days=30

# Optimize database
php artisan db:optimize

# Clear expired sessions
php artisan session:gc
```

**Monthly Tasks**:
```bash
# Archive old complaints
php artisan klachten:archive

# Hash old IP addresses
php artisan privacy:hash-ips

# Cleanup orphaned files
php artisan storage:cleanup

# Update SSL certificates
sudo certbot renew
```

### 2. Update Procedure

**Application Updates**:
```bash
# 1. Backup current version
cp -r /var/www/gemeente-klachtensysteem/current /var/backups/pre-update-$(date +%Y%m%d)

# 2. Run deployment script
./deploy.sh

# 3. Test application
curl -f https://klachten.gemeente.nl/health

# 4. Monitor logs
tail -f /var/www/gemeente-klachtensysteem/current/storage/logs/laravel.log
```

### 3. Rollback Procedure

```bash
# 1. Identify previous release
ls -la /var/www/gemeente-klachtensysteem/releases/

# 2. Switch symlink to previous version
ln -nfs /var/www/gemeente-klachtensysteem/releases/PREVIOUS_VERSION /var/www/gemeente-klachtensysteem/current

# 3. Restart services
sudo systemctl reload php8.2-fpm nginx

# 4. Rollback database if needed (CAUTION!)
mysql -u klachten_user -p gemeente_klachten < /var/backups/db_backup_TIMESTAMP.sql
```

## Disaster Recovery

### 1. Complete System Recovery

**Recovery Steps**:
1. Setup new server with same specifications
2. Restore database from latest backup
3. Restore application files from backup
4. Reconfigure web server and services
5. Update DNS if necessary
6. Test all functionality

### 2. Data Recovery

**Database Recovery**:
```bash
# Restore from backup
gunzip < /var/backups/gemeente-klachten/db_backup_TIMESTAMP.sql.gz | mysql -u klachten_user -p gemeente_klachten
```

**File Recovery**:
```bash
# Restore files
tar -xzf /var/backups/gemeente-klachten/files_backup_TIMESTAMP.tar.gz -C /var/www/gemeente-klachtensysteem/shared/storage/
```

## Performance Benchmarks

### Expected Performance Metrics

- **Page Load Time**: < 2 seconds
- **Database Query Time**: < 100ms average
- **File Upload Time**: < 30 seconds for 5MB file
- **Concurrent Users**: 100+ simultaneous users
- **Uptime**: 99.9%

### Load Testing

```bash
# Install Apache Bench
sudo apt install apache2-utils

# Test homepage
ab -n 1000 -c 10 https://klachten.gemeente.nl/

# Test complaint form
ab -n 100 -c 5 -p complaint.json -T application/json https://klachten.gemeente.nl/klacht/indienen
```

---

*Voor vragen over deployment, neem contact op met het IT team.*
*Laatste update: [Datum]*