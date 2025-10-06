# User Authentication Testing Guide

## Quick Test Scenarios

### 1. New User Registration Flow

```
1. Visit: /registreren
2. Fill in:
   - Name: Test User
   - Email: test@example.com
   - Password: password123
   - Confirm Password: password123
3. Click "Account aanmaken"
4. Should redirect to login with success message
```

### 2. User Login Flow

```
1. Visit: /inloggen
2. Enter credentials from registration
3. Click "Inloggen"
4. Should redirect to /mijn/klachten (dashboard)
```

### 3. Submit Complaint While Logged In

```
1. Login first
2. Visit: /klacht/indienen
3. Fill in complaint form
4. Submit
5. Check success page - should show "Naar mijn klachten" button
6. Click button to go to dashboard
7. Verify complaint appears in your list
```

### 4. Submit Anonymous Complaint

```
1. Logout (or use incognito)
2. Visit: /klacht/indienen
3. Fill in complaint form
4. Submit
5. Success page should show "Create account" prompt
6. Complaint should be created with user_id = NULL
```

### 5. Dashboard Filtering

```
1. Login to dashboard
2. Test status filter:
   - Select "Open" - should show only open complaints
   - Select "In behandeling" - should show only in progress
3. Test category filter:
   - Select "Straatverlichting" - should filter by category
4. Click "Filteren" to apply
```

### 6. View Complaint Details

```
1. From dashboard, click "Bekijken" on any complaint
2. Should show full complaint details
3. Verify all information is displayed:
   - Status badge
   - Category
   - Description
   - Photos (if any)
   - Location
   - Contact info
4. Click "Terug naar overzicht" to return
```

### 7. Navigation Tests

```
Guest User:
- Should see: Home, Meld een probleem, Privacy, Inloggen

Logged In User:
- Should see: Home, Meld een probleem, Privacy, Mijn Klachten
- "Mijn Klachten" should be highlighted when on dashboard
```

### 8. Security Tests

```
1. Logout
2. Try to access: /mijn/klachten directly
3. Should redirect to /inloggen
4. After login, should redirect back to /mijn/klachten
```

## Database Verification

### Check User Created

```sql
SELECT * FROM users WHERE email = 'test@example.com';
```

### Check Complaint Linked to User

```sql
SELECT id, beschrijving, user_id, created_at
FROM klachten
WHERE user_id IS NOT NULL
ORDER BY created_at DESC
LIMIT 5;
```

### Check Anonymous Complaints Still Work

```sql
SELECT id, beschrijving, user_id, created_at
FROM klachten
WHERE user_id IS NULL
ORDER BY created_at DESC
LIMIT 5;
```

## Expected Behaviors

### ✅ Should Work

-   Register new user
-   Login with valid credentials
-   View only own complaints in dashboard
-   Submit complaints while logged in (auto-linked)
-   Submit complaints while logged out (anonymous)
-   Filter complaints by status/category
-   View complaint details
-   Logout
-   Navigation updates based on auth status

### ❌ Should NOT Work

-   Access /mijn/klachten without login
-   View other users' complaints
-   Login with wrong password
-   Register with existing email

## Common Issues & Solutions

### Issue: "Route not found"

**Solution**: Check that routes are defined in `routes/web.php`

### Issue: "Middleware not found"

**Solution**: Verify UserMiddleware is registered in `bootstrap/app.php`

### Issue: "Column user_id not found"

**Solution**: Run the migration: `php artisan migrate`

### Issue: "Class UserAuthController not found"

**Solution**: Run: `composer dump-autoload`

### Issue: Session not persisting

**Solution**: Check .env has correct SESSION_DRIVER (file or database)

## Browser Testing

### Desktop

-   Chrome/Edge: Full functionality
-   Firefox: Full functionality
-   Safari: Full functionality

### Mobile

-   Test responsive design on mobile viewport
-   Forms should be easy to fill on mobile
-   Navigation should collapse to hamburger menu
-   Buttons should be touch-friendly

### Accessibility

-   Tab through forms (keyboard navigation)
-   Screen reader compatibility
-   Proper ARIA labels
-   Color contrast for status badges

## Performance Checks

-   Dashboard should load quickly with pagination
-   Filters should work without page reload (if JS added)
-   Images should load efficiently
-   No N+1 query issues on dashboard

## Next Testing Phase

After basic functionality works:

1. Test with multiple users
2. Test with many complaints (100+)
3. Test concurrent logins
4. Test session timeout
5. Test "remember me" functionality
6. Test on different devices/browsers
