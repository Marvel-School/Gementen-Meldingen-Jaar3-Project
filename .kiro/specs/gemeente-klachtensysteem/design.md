# Design Document

## Overview

Het Gemeente Klachtensysteem is een Laravel 12 webapplicatie die bestaat uit twee hoofdcomponenten: een publieke interface voor burgers om klachten in te dienen en een beveiligde beheerdersinterface voor gemeentemedewerkers. Het systeem gebruikt moderne webtechnologieën en volgt Laravel best practices voor beveiliging, performance en onderhoudbaarheid.

## Architecture

### High-Level Architecture

```mermaid
graph TB
    A[Browser] --> B[Laravel Application]
    B --> C[Authentication Middleware]
    B --> D[Public Routes]
    B --> E[Admin Routes]
    C --> E
    B --> F[Database Layer]
    B --> G[File Storage]
    B --> H[External APIs]
    
    F --> I[(MySQL/PostgreSQL)]
    G --> J[Laravel Storage]
    H --> K[OpenStreetMap/Nominatim]
    
    subgraph "Frontend Layer"
        L[Blade Templates]
        M[Tailwind CSS]
        N[JavaScript/Leaflet]
    end
    
    A --> L
    L --> M
    L --> N
```

### Technology Stack

- **Backend Framework**: Laravel 12 (PHP 8.2+)
- **Frontend**: Blade Templates met Tailwind CSS
- **Database**: MySQL/PostgreSQL (configureerbaar)
- **Maps**: OpenStreetMap met Leaflet.js
- **File Storage**: Laravel Storage systeem
- **Authentication**: Laravel's ingebouwde authenticatie
- **Geocoding**: Nominatim API (OpenStreetMap)

## Components and Interfaces

### 1. Models

#### Klacht Model
```php
class Klacht extends Model
{
    protected $table = 'klachten';
    protected $fillable = [
        'naam', 'email', 'categorie', 'beschrijving', 
        'adres', 'latitude', 'longitude', 'status', 'ip_adres'
    ];
    
    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'archived_at' => 'datetime'
    ];
    
    // Relationships
    public function fotos(): HasMany
    public function notities(): HasMany
    
    // Scopes
    public function scopeOpen($query)
    public function scopeNietGearchiveerd($query)
    
    // Accessors/Mutators
    public function getStatusLabelAttribute(): string
    public function getKorteDescriptieAttribute(): string
}
```

#### KlachtFoto Model
```php
class KlachtFoto extends Model
{
    protected $table = 'klacht_fotos';
    protected $fillable = ['klacht_id', 'bestandsnaam', 'originele_naam'];
    
    public function klacht(): BelongsTo
    public function getUrlAttribute(): string
}
```

#### AdminNotitie Model
```php
class AdminNotitie extends Model
{
    protected $table = 'admin_notities';
    protected $fillable = ['klacht_id', 'user_id', 'notitie'];
    
    public function klacht(): BelongsTo
    public function user(): BelongsTo
}
```

### 2. Controllers

#### HomeController
- `index()`: Homepage weergave
- Eenvoudige controller voor statische content

#### KlachtController
- `create()`: Klachtenformulier weergave
- `store(KlachtRequest $request)`: Klacht opslaan met validatie
- Handles file uploads en GPS data processing

#### AdminController
- `dashboard()`: Dashboard met statistieken
- `kaart()`: Kaartweergave met alle klachten
- `klachtDetail($id)`: Gedetailleerde klachtweergave
- `updateStatus(Request $request, $id)`: Status wijzigen
- `zoeken(Request $request)`: Zoekfunctionaliteit

### 3. Form Requests

#### KlachtRequest
```php
class KlachtRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'naam' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'categorie' => 'required|in:straatverlichting,zwerfvuil,groenvoorziening,wegdek,overig',
            'beschrijving' => 'required|string|max:500',
            'adres' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'fotos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:5120'
        ];
    }
}
```

### 4. Middleware

#### AdminMiddleware
- Controleert of gebruiker geauthenticeerd is
- Implementeert session timeout (30 minuten)
- Redirect naar login bij ongeautoriseerde toegang

#### RateLimitMiddleware
- Beperkt klachtenindiening tot 5 per IP per uur
- Gebruikt Laravel's rate limiting functionaliteit

## Data Models

### Database Schema

#### klachten tabel
```sql
CREATE TABLE klachten (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    naam VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    categorie ENUM('straatverlichting', 'zwerfvuil', 'groenvoorziening', 'wegdek', 'overig') NOT NULL,
    beschrijving TEXT NOT NULL,
    adres VARCHAR(255) NULL,
    latitude DECIMAL(10,8) NULL,
    longitude DECIMAL(11,8) NULL,
    status ENUM('open', 'in_behandeling', 'gesloten') DEFAULT 'open',
    ip_adres VARCHAR(45) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    archived_at TIMESTAMP NULL,
    
    INDEX idx_status (status),
    INDEX idx_categorie (categorie),
    INDEX idx_created_at (created_at),
    INDEX idx_archived_at (archived_at)
);
```

#### klacht_fotos tabel
```sql
CREATE TABLE klacht_fotos (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    klacht_id BIGINT UNSIGNED NOT NULL,
    bestandsnaam VARCHAR(255) NOT NULL,
    originele_naam VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    
    FOREIGN KEY (klacht_id) REFERENCES klachten(id) ON DELETE CASCADE,
    INDEX idx_klacht_id (klacht_id)
);
```

#### admin_notities tabel
```sql
CREATE TABLE admin_notities (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    klacht_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    notitie TEXT NOT NULL,
    created_at TIMESTAMP NULL,
    
    FOREIGN KEY (klacht_id) REFERENCES klachten(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_klacht_id (klacht_id)
);
```

### Data Relationships

```mermaid
erDiagram
    KLACHTEN ||--o{ KLACHT_FOTOS : heeft
    KLACHTEN ||--o{ ADMIN_NOTITIES : heeft
    USERS ||--o{ ADMIN_NOTITIES : schrijft
    
    KLACHTEN {
        bigint id PK
        string naam
        string email
        enum categorie
        text beschrijving
        string adres
        decimal latitude
        decimal longitude
        enum status
        string ip_adres
        timestamp created_at
        timestamp updated_at
        timestamp archived_at
    }
    
    KLACHT_FOTOS {
        bigint id PK
        bigint klacht_id FK
        string bestandsnaam
        string originele_naam
        timestamp created_at
    }
    
    ADMIN_NOTITIES {
        bigint id PK
        bigint klacht_id FK
        bigint user_id FK
        text notitie
        timestamp created_at
    }
    
    USERS {
        bigint id PK
        string name
        string email
        timestamp email_verified_at
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }
```

## Error Handling

### Client-Side Error Handling
- JavaScript validatie voor formulieren
- Real-time feedback voor gebruikersinvoer
- Graceful degradation bij JavaScript uitgeschakeld
- User-friendly error messages in het Nederlands

### Server-Side Error Handling
- Laravel's exception handling systeem
- Custom exception classes voor business logic
- Logging van alle errors voor debugging
- Gebruiksvriendelijke error pages (404, 500, etc.)

### File Upload Error Handling
- MIME type validatie
- File size controle
- Malware scanning (optioneel)
- Graceful handling van upload failures

### API Error Handling
- Timeout handling voor geocoding API
- Fallback mechanismen bij API failures
- Rate limiting error responses

## Testing Strategy

### Unit Tests
- Model tests voor alle business logic
- Form Request validatie tests
- Helper function tests
- Service class tests

### Feature Tests
- Complete user flows testen
- Authentication flow tests
- File upload functionality tests
- API integration tests

### Browser Tests (Laravel Dusk)
- End-to-end user scenarios
- JavaScript functionality tests
- Cross-browser compatibility tests
- Mobile responsiveness tests

### Security Tests
- CSRF protection tests
- XSS prevention tests
- SQL injection prevention tests
- File upload security tests
- Rate limiting tests

### Performance Tests
- Database query optimization tests
- Page load time tests
- File upload performance tests
- Concurrent user tests

### Accessibility Tests
- WCAG 2.1 AA compliance tests
- Keyboard navigation tests
- Screen reader compatibility tests
- Color contrast tests

## Security Implementation

### Authentication & Authorization
- Laravel Sanctum voor API authentication (indien nodig)
- Role-based access control voor admin functies
- Session management met secure cookies
- Password hashing met bcrypt

### Data Protection
- Input sanitization via Laravel's validation
- Output escaping via Blade templates
- SQL injection prevention via Eloquent ORM
- CSRF protection op alle forms

### File Security
- Strict MIME type checking
- File size limitations
- Secure file storage buiten web root
- Virus scanning integration (optioneel)

### Privacy Compliance (AVG/GDPR)
- Data minimization principes
- Automatic data retention policies
- IP address hashing after 30 days
- Right to be forgotten implementation
- Privacy by design architecture

## Performance Optimization

### Database Optimization
- Proper indexing strategy
- Eager loading voor relationships
- Query optimization
- Database connection pooling

### Caching Strategy
- Route caching
- View caching
- Configuration caching
- Redis voor session storage (optioneel)

### Frontend Optimization
- Asset compilation met Vite
- Image optimization
- Lazy loading voor kaarten
- Progressive enhancement

### File Storage Optimization
- Efficient file organization
- Image resizing/compression
- CDN integration (optioneel)

## Deployment Considerations

### Environment Configuration
- Separate configs voor development/staging/production
- Environment-specific database settings
- Secure secret management
- Logging configuration

### Monitoring & Maintenance
- Application monitoring
- Error tracking (Sentry integration)
- Performance monitoring
- Automated backups

### Scalability
- Horizontal scaling considerations
- Load balancer compatibility
- Database replication support
- File storage scaling options