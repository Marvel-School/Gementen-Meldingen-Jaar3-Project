<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\KlachtController;
use App\Http\Controllers\KlachtFotoController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\UserDashboardController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');

// Health Check Endpoints (for monitoring and load balancers)
Route::get('/health', [HealthController::class, 'check'])->name('health.check');
Route::get('/health/ready', [HealthController::class, 'ready'])->name('health.ready');
Route::get('/health/alive', [HealthController::class, 'alive'])->name('health.alive');

// Data Subject Rights Routes (GDPR/AVG)
Route::get('/gegevensverzoek', [App\Http\Controllers\DataSubjectController::class, 'showRequestForm'])
    ->middleware('csp')
    ->name('data-subject.request-form');
Route::post('/gegevensverzoek', [App\Http\Controllers\DataSubjectController::class, 'handleRequest'])
    ->middleware(['csp', 'throttle:5,60'])
    ->name('data-subject.handle-request');

// Component Demo Routes (for development)
Route::get('/examples/select', function () {
    return view('examples.select-demo');
})->name('examples.select');

Route::get('/examples/complaint-form', function () {
    return view('examples.complaint-form-with-select');
})->name('examples.complaint-form');

// Public User Authentication Routes
Route::get('/registreren', [UserAuthController::class, 'showRegistrationForm'])
    ->middleware('csp')
    ->name('register');
Route::post('/registreren', [UserAuthController::class, 'register'])
    ->middleware('csp');

Route::get('/inloggen', [UserAuthController::class, 'showLoginForm'])
    ->middleware('csp')
    ->name('login');
Route::post('/inloggen', [UserAuthController::class, 'login'])
    ->middleware('csp');

Route::post('/uitloggen', [UserAuthController::class, 'logout'])
    ->middleware('csp')
    ->name('logout');

// User Dashboard Routes (Protected)
Route::middleware(['user', 'csp'])->prefix('mijn')->name('user.')->group(function () {
    Route::get('/klachten', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/klacht/{id}', [UserDashboardController::class, 'show'])->name('klacht.show');
});

// Complaint Routes (Anonymous or Authenticated)
Route::get('/klacht/indienen', [KlachtController::class, 'create'])
    ->middleware('csp')
    ->name('klacht.create');
Route::post('/klacht/indienen', [KlachtController::class, 'store'])
    ->middleware(['csp', 'abuse.detection', 'rate.limit.complaints'])
    ->name('klacht.store');
Route::get('/klacht/success/{id}', [KlachtController::class, 'success'])->name('klacht.success');

// Anonymous Klacht Tracking Routes
Route::get('/klacht/track', [App\Http\Controllers\KlachtTrackingController::class, 'showForm'])
    ->middleware('csp')
    ->name('klacht.track');
Route::get('/klacht/track/{id}/{code}', [App\Http\Controllers\KlachtTrackingController::class, 'trackDirect'])
    ->middleware('csp')
    ->name('klacht.track.direct');
Route::post('/klacht/track', [App\Http\Controllers\KlachtTrackingController::class, 'track'])
    ->middleware(['csp', 'throttle:10,5']) // Max 10 attempts per 5 minutes
    ->name('klacht.track.submit');

// Photo serving routes (secure access) - using explicit route model binding
Route::get('/klacht/foto/{foto}', [KlachtFotoController::class, 'show'])
    ->where('foto', '[0-9]+')
    ->name('klacht.foto');
Route::get('/klacht/foto/{foto}/download', [KlachtFotoController::class, 'download'])
    ->where('foto', '[0-9]+')
    ->name('klacht.foto.download');

// Custom route model binding for active complaints
Route::bind('activeKlacht', function ($value) {
    return \App\Models\Klacht::nietGearchiveerd()->findOrFail($value);
});

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])
        ->middleware('csp')
        ->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])
        ->middleware(['csp', 'throttle:5,15']) // Max 5 attempts per 15 minutes
        ->name('login.post');
    Route::post('logout', [AdminAuthController::class, 'logout'])
        ->middleware('csp')
        ->name('logout');
    
    // Protected admin routes
    Route::middleware('admin')->group(function () {
        // Dashboard routes
        Route::get('dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('kaart', [App\Http\Controllers\AdminDashboardController::class, 'kaart'])->name('kaart');
        Route::get('gdpr', [App\Http\Controllers\AdminDashboardController::class, 'gdpr'])->name('gdpr');
        Route::get('api/klachten', [App\Http\Controllers\AdminDashboardController::class, 'getKlachtenMarkers'])->name('api.klachten');
        
        // Klacht management routes
        Route::get('klacht/{id}', [App\Http\Controllers\AdminKlachtController::class, 'show'])->name('klacht.show');
        Route::patch('klacht/{id}/status', [App\Http\Controllers\AdminKlachtController::class, 'updateStatus'])->name('klacht.update-status');
        Route::patch('klacht/{id}/archive', [App\Http\Controllers\AdminKlachtController::class, 'archive'])->name('klacht.archive');
        Route::delete('klacht/{id}', [App\Http\Controllers\AdminKlachtController::class, 'destroy'])->name('klacht.delete');
        
        // Note management routes
        Route::post('klacht/notitie', [App\Http\Controllers\AdminNotitieController::class, 'store'])->name('klacht.add-notitie');
        
        // Data export routes for GDPR compliance
        Route::get('export', [App\Http\Controllers\AdminExportController::class, 'exportData'])->name('export.data');
        
        // Data Subject Rights Management (GDPR/AVG)
        Route::get('personal-data/export', [App\Http\Controllers\DataSubjectController::class, 'exportPersonalData'])->name('personal-data.export');
        Route::delete('personal-data/delete', [App\Http\Controllers\DataSubjectController::class, 'deletePersonalData'])->name('personal-data.delete');
    });
});
