<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EstimationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Admin\AdminDueController;
use App\Http\Controllers\Admin\AdminAllController;
use App\Http\Controllers\Admin\AdminUnoController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\DriverBookingController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\FCMController;
use App\Services\SmsService;

// Route simple pour les images (Hostinger compatible)
Route::get('/show-image/{filename}', function ($filename) {
    $path = 'news/' . $filename;
    
    \Log::info('Simple image route requested: ' . $filename);
    \Log::info('Storage path: ' . $path);
    \Log::info('File exists: ' . (Storage::disk('public')->exists($path) ? 'yes' : 'no'));
    
    if (!Storage::disk('public')->exists($path)) {
        abort(404, 'Image not found: ' . $filename);
    }
    
    $file = Storage::disk('public')->get($path);
    $mimeType = Storage::disk('public')->mimeType($path);
    
    return response($file)
        ->header('Content-Type', $mimeType)
        ->header('Cache-Control', 'public, max-age=86400');
});

// Route alternative pour les images (solution Hostinger compatible)
// Evite /img/* qui peut etre capte par le serveur web avant Laravel.
Route::get('/media/news/{filename}', [ImageController::class, 'show'])
    ->where('filename', '.*')
    ->name('images.news');

// Route spécifique pour les images de news
Route::get('/storage/news/{filename}', function ($filename) {
    $path = 'news/' . $filename;
    
    // Log pour débugage
    \Log::info('News image requested: ' . $filename);
    \Log::info('Storage path: ' . $path);
    \Log::info('File exists in storage: ' . (Storage::disk('public')->exists($path) ? 'yes' : 'no'));
    
    if (!Storage::disk('public')->exists($path)) {
        abort(404, 'News image not found: ' . $filename);
    }
    
    $mimeType = Storage::disk('public')->mimeType($path);
    $headers = [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=86400',
    ];
    
    return Storage::disk('public')->download($path, $filename, $headers);
});

// Route pour servir les images du storage (prioritaire)
Route::get('/storage/{path}', function ($path) {
    // Log pour débugage
    \Log::info('Storage path requested: ' . $path);
    \Log::info('File exists in storage: ' . (Storage::disk('public')->exists($path) ? 'yes' : 'no'));
    
    if (!Storage::disk('public')->exists($path)) {
        abort(404, 'File not found: ' . $path);
    }
    
    $mimeType = Storage::disk('public')->mimeType($path);
    $headers = [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=86400',
    ];
    
    return Storage::disk('public')->download($path, basename($path), $headers);
})->where('path', '.*');

// Taxi Due Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/news/{id}', [HomeController::class, 'showNews'])->name('news.show');
Route::get('/estimation', [EstimationController::class, 'index'])->name('estimation');
Route::post('/estimation/calculate', [EstimationController::class, 'calculate'])->name('estimation.calculate');
Route::get('/mentions-legales', function() { return view('mentions-legales'); })->name('mentions-legales');
Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::get('/admin-mobile/check-new-reservations', [AdminController::class, 'checkNewReservations']);
Route::post('/admin/status/{id}', [AdminController::class, 'updateStatus']);
Route::delete('/admin/{id}', [AdminController::class, 'destroy']);
Route::post('/admin/push-subscribe', [AdminController::class, 'pushSubscribe']);
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');

// Booking Routes
Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/{id}/success', [BookingController::class, 'success'])->name('booking.success');
Route::get('/booking/{id}/track', [BookingController::class, 'track'])->name('booking.track');
Route::get('/booking/{id}/driver-location', [BookingController::class, 'getDriverLocation']);

// Public Tracking Routes (no auth required)
Route::get('/tracking/{token}', [TrackingController::class, 'show'])->name('tracking.show');
Route::get('/tracking/{token}/location', [TrackingController::class, 'getLocation']);

// Driver Routes
Route::get('/driver/tracker', function() { return view('driver.tracker'); })->name('driver.tracker');
Route::get('/driver/tracker/{driverId}/{bookingId}', function($driverId, $bookingId) {
    return view('driver.tracker-auto', compact('driverId', 'bookingId'));
})->name('driver.tracker.auto');
Route::get('/driver/{id}/bookings', function($id) {
    $driver = App\Models\Driver::findOrFail($id);
    $bookings = App\Models\Booking::where(function($query) use ($id) {
        $query->where('driver_id', $id)->orWhere('status', 'pending');
    })->whereIn('status', ['pending', 'accepted', 'started'])->orderBy('created_at', 'desc')->get();
    return response()->json(['bookings' => $bookings]);
});
Route::post('/driver/location', [DriverController::class, 'updateLocation'])->name('driver.location');
Route::post('/driver/ride/{id}/start', [DriverController::class, 'startRide'])->name('driver.ride.start');
Route::post('/driver/ride/{id}/arrived', [DriverController::class, 'driverArrived'])->name('driver.ride.arrived');
Route::post('/driver/ride/{id}/complete', [DriverController::class, 'completeRide'])->name('driver.ride.complete');



// Admin Auth Routes
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Routes (Protected - Taxi Due)
Route::middleware(['admin.auth:due'])->group(function () {
    Route::get('/admin/due', [AdminDueController::class, 'index'])->name('admin.due');
    Route::get('/admin/due/history', [AdminDueController::class, 'history'])->name('admin.due.history');
    Route::post('/admin/due/status/{id}', [AdminDueController::class, 'updateStatus'])->name('admin.due.status');
    Route::delete('/admin/due/{id}', [AdminDueController::class, 'destroy'])->name('admin.due.destroy');
    Route::get('/admin/due/export/csv', [AdminDueController::class, 'export'])->name('admin.due.export');
    Route::get('/admin/due/check-new-reservations', [AdminDueController::class, 'checkNewReservations'])->name('admin.due.checkNewReservations');
    
    // Route Uno
    Route::get('/admin/uno', [AdminUnoController::class, 'index'])->name('admin.uno');
    
    // Routes des actualités accessibles à l'admin Taxi DUE
    Route::get('/admin/news', [NewsController::class, 'index'])->name('news.index');
    Route::post('/admin/news', [NewsController::class, 'store'])->name('news.store');
    Route::put('/admin/news/{id}', [NewsController::class, 'update'])->name('news.update');
    Route::delete('/admin/news/{id}', [NewsController::class, 'destroy'])->name('news.destroy');
});


// Admin Routes (Protected - Super Admin Only)
Route::middleware(['admin.auth:super'])->group(function () {
    Route::get('/admin/all', [AdminAllController::class, 'index'])->name('admin.all');
    Route::get('/admin/all/history', [AdminAllController::class, 'history'])->name('admin.all.history');
    Route::get('/admin/check-new-reservations', [AdminAllController::class, 'checkNewReservations'])->name('admin.checkNewReservations');
    Route::post('/admin/all/status/{id}', [AdminAllController::class, 'updateStatus'])->name('admin.all.status');
    Route::delete('/admin/all/{id}', [AdminAllController::class, 'destroy'])->name('admin.all.destroy');
    Route::get('/admin/all/export/csv', [AdminAllController::class, 'export'])->name('admin.all.export');
});

// Test SMS Route
Route::get('/test-sms/{phone?}', function ($phone = '212758040594') {
    $smsService = new SmsService();
    $result = $smsService->send($phone, 'Test SMS depuis TaxiUno avec Vonage!');
    return response()->json([
        'success' => $result,
        'phone' => $phone,
        'message' => $result ? 'SMS envoyé avec succès' : 'Erreur lors de l\'envoi du SMS',
        'check_logs' => 'Voir storage/logs/laravel.log pour plus de détails'
    ]);
});

// FCM Routes
Route::post('/admin/fcm-token', [FCMController::class, 'storeToken'])->name('fcm.store');
Route::post('/admin/vapid-subscribe', [FCMController::class, 'storeVapidSubscription'])->name('vapid.subscribe');
Route::post('/admin/fcm/test', [FCMController::class, 'testNotification'])->name('fcm.test');
Route::get('/admin/fcm-tokens', [FCMController::class, 'getTokens'])->name('fcm.tokens');
Route::get('/admin/fcm/logs', [FCMController::class, 'getLogs'])->name('fcm.logs');
