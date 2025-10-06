# Quick Start After Refactoring

## 🚀 Getting Started

### 1. Clear All Caches
```bash
php artisan optimize:clear
# or individually:
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### 2. Verify Configuration
```bash
# Check if config loads correctly
php artisan config:cache

# Check if routes load correctly
php artisan route:list
```

### 3. Run Diagnostics (Optional)
```bash
# If you have PHPStan or Psalm installed
./vendor/bin/phpstan analyse

# If you have tests
php artisan test
```

---

## 🧪 Manual Testing Guide

### Test 1: User Registration (Security Fix)
```
1. Visit: /registreren
2. Register a new user
3. Check database: users table
4. Verify: role = 'user' (NOT 'admin')
✅ Pass: User cannot set their own role
```

### Test 2: Complaint Creation (Geocoding Service)
```
1. Visit: /klacht/indienen
2. Fill form with address (no GPS)
3. Submit complaint
4. Check: Coordinates should be auto-filled
✅ Pass: Geocoding service works
```

### Test 3: Admin Dashboard (Repository Pattern)
```
1. Login as admin
2. Visit: /admin/dashboard
3. Check: Statistics display correctly
4. Check: Complaints list loads
✅ Pass: Repository pattern works
```

### Test 4: Status Update (Observer Pattern)
```
1. As admin, update complaint status
2. Check: Status history is created
3. Check: Cache is cleared automatically
✅ Pass: Observer handles events
```

### Test 5: Authorization (Policy)
```
1. Login as regular user
2. Try to visit: /admin/dashboard
3. Should be redirected/denied
✅ Pass: Policy prevents unauthorized access
```

### Test 6: File Upload (Service)
```
1. Create complaint with 3 photos
2. Check: Photos are uploaded
3. Check: Photos are processed
✅ Pass: File upload service works
```

---

## 🔍 Verification Commands

### Check if Observer is Registered
```bash
php artisan tinker
>>> \App\Models\Klacht::getObservableEvents()
# Should show: creating, created, updating, updated, etc.
```

### Check if Policy is Registered
```bash
php artisan tinker
>>> Gate::getPolicyFor(\App\Models\Klacht::class)
# Should return: App\Policies\KlachtPolicy
```

### Check if Repository is Bound
```bash
php artisan tinker
>>> app(\App\Repositories\KlachtRepositoryInterface::class)
# Should return: App\Repositories\KlachtRepository instance
```

### Test Geocoding Service
```bash
php artisan tinker
>>> $service = app(\App\Services\GeocodingService::class)
>>> $service->geocodeAddress('Amsterdam')
# Should return: ['latitude' => ..., 'longitude' => ...]
```

### Test Repository Statistics
```bash
php artisan tinker
>>> $repo = app(\App\Repositories\KlachtRepositoryInterface::class)
>>> $repo->getStatistics()
# Should return: ['total' => ..., 'nieuw' => ..., etc.]
```

---

## 📊 Performance Comparison

### Before: Dashboard Statistics (4 queries)
```sql
SELECT COUNT(*) FROM klachten WHERE archived_at IS NULL;
SELECT COUNT(*) FROM klachten WHERE archived_at IS NULL AND status = 'open';
SELECT COUNT(*) FROM klachten WHERE archived_at IS NULL AND status = 'in_behandeling';
SELECT COUNT(*) FROM klachten WHERE archived_at IS NULL AND status = 'gesloten';
```

### After: Dashboard Statistics (1 query)
```sql
SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as nieuw,
    SUM(CASE WHEN status = 'in_behandeling' THEN 1 ELSE 0 END) as in_behandeling,
    SUM(CASE WHEN status = 'gesloten' THEN 1 ELSE 0 END) as opgelost
FROM klachten 
WHERE archived_at IS NULL;
```

**Result: 75% fewer queries!**

---

## 🐛 Troubleshooting

### Issue: "Class not found" errors
```bash
# Solution: Regenerate autoload files
composer dump-autoload
```

### Issue: "Policy not found" errors
```bash
# Solution: Clear config cache
php artisan config:clear
php artisan cache:clear
```

### Issue: "Repository not bound" errors
```bash
# Solution: Check AppServiceProvider
# Verify this line exists in register():
$this->app->bind(
    \App\Repositories\KlachtRepositoryInterface::class,
    \App\Repositories\KlachtRepository::class
);
```

### Issue: Observer not firing
```bash
# Solution: Check AppServiceProvider
# Verify this line exists in boot():
\App\Models\Klacht::observe(\App\Observers\KlachtObserver::class);
```

### Issue: Geocoding not working
```bash
# Solution: Check config
php artisan config:cache
# Verify config/services.php has 'geocoding' section
```

---

## 📝 Code Examples

### Using the Repository in a New Controller
```php
use App\Repositories\KlachtRepositoryInterface;

class MyController extends Controller
{
    public function __construct(
        protected KlachtRepositoryInterface $klachtRepository
    ) {}

    public function index()
    {
        $complaints = $this->klachtRepository->findActive();
        return view('my.view', compact('complaints'));
    }
}
```

### Using the Geocoding Service
```php
use App\Services\GeocodingService;

class MyController extends Controller
{
    public function __construct(
        protected GeocodingService $geocodingService
    ) {}

    public function geocode(Request $request)
    {
        $coords = $this->geocodingService->geocodeAddress($request->address);
        return response()->json($coords);
    }
}
```

### Checking Authorization with Policy
```php
public function update(Request $request, Klacht $klacht)
{
    // Automatic authorization
    $this->authorize('update', $klacht);
    
    // Or manual check
    if (Gate::denies('update', $klacht)) {
        abort(403);
    }
    
    // Update logic...
}
```

---

## ✅ Success Indicators

You'll know the refactoring is successful when:

1. ✅ All pages load without errors
2. ✅ User registration creates users with 'user' role only
3. ✅ Complaint creation works with geocoding
4. ✅ Admin dashboard shows correct statistics
5. ✅ Status updates create history entries
6. ✅ Cache clears automatically on model changes
7. ✅ Authorization prevents unauthorized access
8. ✅ File uploads work correctly
9. ✅ No N+1 query warnings in logs
10. ✅ All diagnostics pass

---

## 🎯 Next Steps

1. **Test thoroughly** - Go through all user flows
2. **Monitor logs** - Check for any errors
3. **Check performance** - Dashboard should load faster
4. **Add tests** - Write unit tests for new classes
5. **Deploy** - Deploy to staging first

---

## 📚 Additional Resources

- [Laravel Policies Documentation](https://laravel.com/docs/authorization#creating-policies)
- [Repository Pattern in Laravel](https://laravel.com/docs/eloquent#introduction)
- [Laravel Service Container](https://laravel.com/docs/container)
- [Eloquent Observers](https://laravel.com/docs/eloquent#observers)

---

## 💡 Tips

- **Use type hints** - They help catch errors early
- **Use repositories** - Don't query models directly in controllers
- **Use policies** - Don't put authorization logic in controllers
- **Use services** - Extract complex business logic
- **Use observers** - Handle model events cleanly
- **Use config** - Don't hardcode values

---

**Happy coding!** 🚀

*If you have any questions or issues, refer to REFACTORING_PROGRESS.md for detailed information.*
