# GitHub Copilot Instructions

## Project Overview

This is a **Laravel 12** (PHP 8.2+) municipal complaint management system ("Gemeente Klachtensysteem") for citizens to report issues like broken streetlights, litter, road damage, etc. The system has a public citizen interface and a secure admin dashboard for municipality staff.

**Key Technologies**: Laravel 12, Blade templates, Tailwind CSS v4, Vite, MySQL/PostgreSQL, OpenStreetMap/Leaflet.js, Vitest for JS testing, PHPUnit for PHP testing.

## Architecture & Patterns

### Service Layer Pattern
Controllers are thin and delegate business logic to services. All services follow the **interface-first approach**:
- Service interfaces live in `app/Services/Contracts/`
- Implementations in `app/Services/`
- Register bindings in `AppServiceProvider::register()`
- Example: `GeocodingServiceInterface` → `GeocodingService`

### Repository Pattern
Data access is abstracted through repositories:
- Interface: `app/Repositories/KlachtRepositoryInterface.php`
- Implementation: `app/Repositories/KlachtRepository.php`
- Bound in `AppServiceProvider::register()`

### Model Observers
Critical business logic is handled via Eloquent observers:
- `KlachtObserver`: Auto-tracks status history changes, invalidates caches on create/update/delete
- `KlachtFotoObserver`: Auto-deletes physical files from storage when photo records are deleted
- Register observers in `AppServiceProvider::boot()`

### Configuration-Driven
Hardcoded values are prohibited. Use config files:
- `config/complaints.php`: Categories, max photos (3), max file size (5MB), image dimensions, archive settings (180 days)
- `config/security.php`: Rate limiting, CSP policies
- `config/services.php`: Geocoding API settings (Nominatim)

### Enum Usage
Status values use PHP 8.2 backed enums:
- `App\Enums\KlachtStatus`: `OPEN`, `IN_BEHANDELING`, `GESLOTEN`
- Provides `label()`, `options()`, `values()` helper methods
- Never use string literals for status values

## Key Domain Concepts

**Klacht (Complaint)**: Central model with relationships to `KlachtFoto` (photos), `AdminNotitie` (admin notes), `KlachtStatusHistory` (audit trail), and optional `User` (if logged in).

**Automatic Archiving**: Complaints auto-archive after 6 months (configured in `config/complaints.php`). Use `findActive()` from repository to exclude archived records.

**Geocoding**: Two-way geocoding via `GeocodingService`:
- Forward: Address → coordinates (for manual address entry)
- Reverse: Coordinates → address (for GPS submissions)
- Uses OpenStreetMap Nominatim API

**Photo Processing**: `KlachtFotoService` handles uploads with automatic:
- Image compression (max 1920x1080, 85% JPEG quality)
- Storage in `storage/app/public/klachten`
- Validation (max 3 photos, 5MB each, JPG/PNG only)

## Development Workflows

### Running the App
```bash
# Preferred: Run all services concurrently
composer dev   # Starts: Laravel server, queue worker, logs, and Vite

# Or manually:
php artisan serve          # Laravel on localhost:8000
npm run dev                # Vite dev server
php artisan queue:listen   # For queued jobs (if any)
php artisan pail           # Real-time log viewing
```

### Database
```bash
php artisan migrate              # Run migrations
php artisan db:seed              # Seed with test data + admin user
php artisan migrate:fresh --seed # Reset and reseed
```

### Testing
```bash
composer test           # PHPUnit (clears config first)
npm run test           # Vitest watch mode
npm run test:run       # Vitest single run
npm run test:performance  # Performance benchmarks
```

### Building Assets
```bash
npm run build             # Production build
npm run build:analyze     # Bundle size analysis
```

## Frontend Architecture

### Tailwind CSS v4
- **NO hardcoded colors or inline styles** - everything goes through CSS variables
- Theme defined in `resources/css/app.css` via `@theme` directive
- Custom CSS variables: `--color-gemeente-blauw`, `--color-gemeente-groen`, `--color-gemeente-oranje`
- **NEVER use `!important`** - proper specificity and cascade only
- Load order matters: themes → components → page-specific styles

### JavaScript Lazy Loading
`resources/js/app.js` uses dynamic imports to load modules only when DOM elements require them:
- GPS functionality: Only loads if `[data-gps-enabled]` exists
- Form validation: Only loads if `form[data-validate]` exists
- Keep this pattern when adding new features

### Component System
Reusable Blade components in `resources/views/components/`:
- Custom select component (accessible, keyboard navigable)
- Status badges with color coding
- Follow existing patterns for new components

## Code Style & Conventions

### PHP
- Laravel conventions: PSR-12, camelCase methods, StudlyCase classes
- Use type hints everywhere (PHP 8.2 features encouraged)
- Constructor property promotion for DI
- Readonly properties for immutable services

### Blade Templates
- Dutch language for user-facing content
- Component-based structure: `<x-component-name>`
- Pass data via attributes, not direct variables when possible

### Request Validation
Use Form Request classes (`app/Http/Requests/`):
- `KlachtRequest`: Complaint submission
- `StatusUpdateRequest`: Admin status changes
- `NotitieRequest`: Admin notes
- Never validate in controllers

### Policies
Authorization via `KlachtPolicy`:
- `viewAny`: Admin only
- `view`: Admin or complaint owner
- `update`: Admin only
- Use `authorize()` in controllers

## Security & Privacy

- **GDPR/AVG Compliant**: IP hashing after 30 days, automatic archiving, data export endpoints
- **CSP Middleware**: Apply `csp` middleware to all public forms
- **Rate Limiting**: Apply `throttle` middleware to submission endpoints (e.g., `throttle:5,60`)
- **CSRF Protection**: Auto-applied to all POST/PUT/DELETE routes
- **File Upload Security**: Strict validation in `FileUploadHelper`, images stored with hashed names

## Testing Specifics

### PHPUnit (Feature Tests)
- Test from user perspective: full HTTP request cycle
- Use `RefreshDatabase` trait
- Seed necessary data in test methods
- Test file uploads with `UploadedFile::fake()`

### Vitest (JS Tests)
- Mock DOM elements with `jsdom`
- Test lazy loading logic
- Test form validation behavior
- Performance tests in separate config

## Common Pitfalls

1. **Don't bypass the repository** - Always use `KlachtRepositoryInterface` methods, never query `Klacht` model directly in controllers
2. **Don't forget cache invalidation** - `KlachtObserver` handles this, but be aware when manually manipulating data
3. **Don't use hardcoded status strings** - Use `KlachtStatus` enum
4. **Don't create config values without documentation** - Add comments in config files explaining purpose and default values
5. **Don't skip form requests** - Validation belongs in dedicated request classes

## Documentation Policy

- **DO NOT** create summary files, change logs, or documentation files after making code changes unless explicitly requested
- **DO NOT** create files like `CHANGES.md`, `SUMMARY.md`, `FIXES.md`, `UPDATES.md`, etc. automatically
- Focus on making code changes and let the user decide if documentation is needed
- Keep responses concise and focused on the task
- Don't ask permission for routine operations like file edits or running tests

## Essential Files to Reference

- **Architecture**: `app/Providers/AppServiceProvider.php` (service bindings)
- **Routes**: `routes/web.php` (public, admin, auth routes)
- **Config**: `config/complaints.php` (business rules)
- **Docs**: `docs/testing-guide.md`, `docs/css-architecture.md`, `CONTRIBUTING.md`
