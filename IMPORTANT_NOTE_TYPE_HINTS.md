# Important Note: Type Hints in Laravel Models

## ⚠️ Issue Encountered and Fixed

### Problem
When adding type hints to Laravel model properties like `$fillable`, `$casts`, `$with`, `$hidden`, and `$guarded`, we encountered this error:

```
Type of App\Models\Klacht::$with must not be defined (as in class Illuminate\Database\Eloquent\Model)
```

### Root Cause
Laravel's base `Illuminate\Database\Eloquent\Model` class already defines these properties **without type hints**. When we try to override them in child classes with type hints, PHP throws a fatal error because:

1. The parent class defines the property without a type
2. The child class tries to redefine it with a type
3. PHP doesn't allow changing the type declaration when overriding properties

### Solution
**Remove type hints from properties that are defined in the parent Model class:**

#### ❌ WRONG (Causes Fatal Error)
```php
class Klacht extends Model
{
    protected array $fillable = ['naam', 'email'];
    protected array $casts = ['created_at' => 'datetime'];
    protected array $with = [];
    protected array $hidden = ['password'];
    protected array $guarded = ['role'];
}
```

#### ✅ CORRECT (Works Fine)
```php
class Klacht extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['naam', 'email'];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = ['created_at' => 'datetime'];
    
    /**
     * The relationships that should always be loaded.
     *
     * @var array<int, string>
     */
    protected $with = [];
    
    /**
     * The attributes that should be hidden.
     *
     * @var array<int, string>
     */
    protected $hidden = ['password'];
    
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = ['role'];
}
```

### Properties That Should NOT Have Type Hints

These properties are defined in Laravel's base Model class and should **not** have type hints:

- `$fillable`
- `$guarded`
- `$hidden`
- `$visible`
- `$casts`
- `$dates`
- `$with`
- `$withCount`
- `$appends`
- `$touches`
- `$observables`
- `$connection`
- `$table`
- `$primaryKey`
- `$keyType`
- `$incrementing`
- `$perPage`
- `$timestamps`

### Properties That CAN Have Type Hints

You can add type hints to:

1. **Custom properties** you define yourself
2. **Method return types** (always recommended)
3. **Method parameters** (always recommended)

#### ✅ Examples of Safe Type Hints
```php
class Klacht extends Model
{
    // Custom property - OK to add type hint
    protected string $customProperty = 'value';
    
    // Method return types - ALWAYS add these
    public function fotos(): HasMany
    {
        return $this->hasMany(KlachtFoto::class);
    }
    
    // Method parameters - ALWAYS add these
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}
```

### Best Practice

Instead of type hints on properties, use **PHPDoc comments** to document the type:

```php
/**
 * The attributes that are mass assignable.
 *
 * @var array<int, string>
 */
protected $fillable = ['naam', 'email'];
```

This provides:
- ✅ IDE autocomplete and type checking
- ✅ Static analysis tool support (PHPStan, Psalm)
- ✅ No runtime errors
- ✅ Compatible with Laravel's base Model class

### Files Fixed

The following files were corrected to remove type hints from Model properties:

1. `app/Models/Klacht.php`
2. `app/Models/User.php`
3. `app/Models/KlachtFoto.php`
4. `app/Models/AdminNotitie.php`
5. `app/Models/KlachtStatusHistory.php`

### Verification

After the fix, run:
```bash
php artisan optimize:clear
```

Should complete successfully without errors.

---

## Summary

**Rule of Thumb:**
- ✅ **DO** add type hints to methods (parameters and return types)
- ✅ **DO** add type hints to custom properties
- ✅ **DO** use PHPDoc comments for Laravel's built-in properties
- ❌ **DON'T** add type hints to properties inherited from Laravel's Model class

This ensures compatibility with Laravel while still maintaining good code documentation and IDE support.
