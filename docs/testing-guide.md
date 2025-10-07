# Testing Guide

## User Authentication Testing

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
1. Login and go to dashboard
2. Test status filters
3. Test category filters
4. Verify results update correctly
```

## Admin Testing

### 1. Admin Login

```
1. Visit: /admin/login
2. Enter admin credentials
3. Should redirect to /admin/dashboard
```

### 2. View Complaints

```
1. Login as admin
2. View dashboard
3. Click on complaint to view details
4. Verify all information displays correctly
```

### 3. Update Complaint Status

```
1. View complaint detail
2. Change status
3. Verify status updates
4. Check status history is logged
```

### 4. Add Admin Notes

```
1. View complaint detail
2. Add a note
3. Verify note appears
4. Test public/private note visibility
```

## Running Automated Tests

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

## Manual Testing Checklist

- [ ] User registration works
- [ ] User login works
- [ ] User logout works
- [ ] Dashboard displays user's complaints
- [ ] Filters work correctly
- [ ] Complaint detail view works
- [ ] Admin login works
- [ ] Admin can view all complaints
- [ ] Admin can update status
- [ ] Admin can add notes
- [ ] Map displays correctly
- [ ] Photo upload works
- [ ] Geocoding works
- [ ] Email notifications work (if implemented)
