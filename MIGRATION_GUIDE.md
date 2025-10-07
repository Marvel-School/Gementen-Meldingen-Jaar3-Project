# Migration Guide - Refactoring Changes

## Quick Reference for Route Changes

### Admin Routes

| Old Route | New Route | Controller |
|-----------|-----------|------------|
| `admin.klacht.detail` | `admin.klacht.show` | AdminKlachtController@show |
| `admin.dashboard` | `admin.dashboard` | AdminDashboardController@index |
| `admin.kaart` | `admin.kaart` | AdminDashboardController@kaart |
| `admin.api.klachten` | `admin.api.klachten` | AdminDashboardController@getKlachtenMarkers |
| `admin.klacht.update-status` | `admin.klacht.update-status` | AdminKlachtController@updateStatus |
| `admin.klacht.archive` | `admin.klacht.archive` | AdminKlachtController@archive |
| `admin.klacht.delete` | `admin.klacht.delete` | AdminKlachtController@destroy |
| `admin.klacht.add-notitie` | `admin.klacht.add-notitie` | AdminNotitieController@store |
| `admin.export.data` | `admin.export.data` | AdminExportController@exportData |

## Code Migration Examples

### 1. Using AdminNotitieService

**Before:**
```php
AdminNotitie::create([
    'klacht_id' => $klachtId,
    'notitie' => $notitie,
    'user_id' => auth()->id()
]);
```

**After:**
```php
// Inject service in constructor
public function __construct(
    protected AdminNotitieServiceInterface $notitieService
) {}

// Use service method
$this->notitieService->create($klachtId, $notitie);
```

### 2. Using KlachtRepository

**Before:**
```php
$klacht = Klacht::create([
    'naam' => $data['naam'],
    // ...
]);
```

**After:**
```php
// Inject repository in constructor
public function __construct(
    protected KlachtRepositoryInterface $klachtRepository
) {}

// Use repository method
$klacht = $this->klachtRepository->create([
    'naam' => $data['naam'],
    // ...
]);
```

### 3. Custom Validation Rule

**Before:**
```php
public function withValidator($validator)
{
    $validator->after(function ($validator) {
        $klacht = Klacht::find($this->klacht_id);
        if ($klacht && $klacht->archived_at) {
            $validator->errors()->add('klacht_id', 'Message');
        }
    });
}
```

**After:**
```php
public function rules(): array
{
    return [
        'klacht_id' => ['required', 'exists:klachten,id', new NotArchivedKlacht],
    ];
}
```

### 4. KlachtFoto File Size

**Before:**
```php
$fileSize = $foto->file_size; // Accessor
```

**After:**
```php
// Inject service
public function __construct(
    protected KlachtFotoServiceInterface $fotoService
) {}

// Use service method
$fileSize = $this->fotoService->getFileSize($foto);
```

### 5. User Relationships

**New capability:**
```php
// Eager load user's complaints
$user->load('klachten');

// Get user's notes
$user->adminNotities;

// Query through relationship
$user->klachten()->where('status', 'open')->get();
```

## View Updates

### Update Blade Templates

**Before:**
```blade
<a href="{{ route('admin.klacht.detail', $klacht->id) }}">View</a>
```

**After:**
```blade
<a href="{{ route('admin.klacht.show', $klacht->id) }}">View</a>
```

## Testing Updates

### Update Controller Tests

**Before:**
```php
$response = $this->get(route('admin.klacht.detail', $klacht->id));
```

**After:**
```php
$response = $this->get(route('admin.klacht.show', $klacht->id));
```

### New Service Tests

```php
// Test AdminNotitieService
public function test_creates_notitie()
{
    $service = app(AdminNotitieServiceInterface::class);
    $notitie = $service->create(1, 'Test note');
    
    $this->assertDatabaseHas('admin_notities', [
        'klacht_id' => 1,
        'notitie' => 'Test note'
    ]);
}
```

## Configuration Changes

### Service Provider Bindings

New binding added to `AppServiceProvider`:
```php
$this->app->bind(
    \App\Services\Contracts\AdminNotitieServiceInterface::class,
    \App\Services\AdminNotitieService::class
);
```

## Backward Compatibility

### Breaking Changes
- Route name `admin.klacht.detail` changed to `admin.klacht.show`
- `KlachtFoto::file_size` accessor removed

### Non-Breaking Changes
- All other changes are internal refactoring
- Public API remains the same
- Database schema unchanged

## Rollback Plan

If needed, you can rollback by:
1. Reverting route changes in `routes/web.php`
2. Restoring old controller methods
3. Removing new service files

However, we recommend keeping the improvements as they significantly enhance code quality.

## Support

For questions or issues with the migration:
1. Check `REFACTORING_SUMMARY.md` for detailed changes
2. Review the original code review document
3. Test thoroughly in development environment first
