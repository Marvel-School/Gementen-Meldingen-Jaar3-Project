# Codebase Cleanup Plan

## Files to Delete

### 1. Obsolete Controllers

-   ✅ `app/Http/Controllers/AdminController.php` - Replaced by split controllers

### 2. Redundant Documentation Files (Root Level)

These files are now consolidated or outdated:

-   ✅ `REFACTORING_COMPLETE.md` - Superseded by REFACTORING_SUMMARY.md
-   ✅ `QUICK_START_AFTER_REFACTORING.md` - Information now in MIGRATION_GUIDE.md
-   ✅ `STATUS_TIMELINE_IMPLEMENTATION.md` - Feature-specific, should be in docs/
-   ✅ `USER_AUTH_IMPLEMENTATION.md` - Feature-specific, should be in docs/
-   ✅ `IMPORTANT_NOTE_TYPE_HINTS.md` - Now in project-preferences.md
-   ✅ `TESTING_GUIDE.md` - Should be consolidated or moved to docs/
-   ✅ `CONTRIBUTING.md` - Keep only if you have external contributors
-   ✅ `CHANGELOG.md` - Keep only if actively maintained

### 3. Deployment Scripts (Optional - Keep if Used)

-   `deploy.bat` - Windows deployment script
-   `deploy.sh` - Unix deployment script
-   `maintenance.bat` - Windows maintenance script
-   `maintenance.sh` - Unix maintenance script
-   `install.ps1` - PowerShell install script

**Decision:** Keep these if you use them, otherwise delete.

### 4. Cache Files

-   `.phpunit.result.cache` - PHPUnit cache (regenerated automatically)

## Files to Keep

### Essential Documentation

-   ✅ `README.md` - Main project documentation
-   ✅ `REFACTORING_SUMMARY.md` - Comprehensive refactoring documentation
-   ✅ `MIGRATION_GUIDE.md` - Important for developers
-   ✅ `.env.example` - Required for setup

### Configuration Files

-   ✅ All config files (composer.json, package.json, etc.)
-   ✅ `.editorconfig`, `.gitignore`, `.gitattributes`

### Documentation Directory

-   ✅ `docs/` - Keep all files here

## Recommended Actions

1. **Delete obsolete AdminController**
2. **Consolidate documentation** - Move feature docs to docs/ folder
3. **Clean up root directory** - Remove redundant markdown files
4. **Update README** - Ensure it references the correct documentation

## Post-Cleanup Checklist

-   [ ] Verify no routes reference deleted controllers
-   [ ] Update README with current documentation structure
-   [ ] Run tests to ensure nothing broke
-   [ ] Commit changes with clear message
