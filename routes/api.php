<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\SendPushNotification;
use Illuminate\Support\Facades\Notification;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Test push notification route
Route::get('/test-push', function() {
    try {
        $token = 'ExponentPushToken[rPEuxDPJ2Wb6niDddwsEWn]';
        Notification::route('expo', $token)->notify(new SendPushNotification());
        
        return response()->json([
            'success' => true,
            'message' => 'Push notification sent successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to send push notification',
            'error' => $e->getMessage()
        ], 500);
    }
});

 Route::get('/products', [ProductController::class, 'getProductsByPmm']);

// Product routes
Route::get('/products/pmm/{pmm_id}', [ProductController::class, 'getProductsByPmm'])
    ->middleware('auth:sanctum'); // Added auth middleware if needed
   Route::post('/login', [AuthController::class, 'login']);
// Authentication routes
Route::prefix('auth')->group(function() {
    // Register User
    Route::post('/register', [AuthController::class, 'register']);

    // Login User
 

    // Logout User
    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth:sanctum');
});

// Protected routes (example)
Route::middleware('auth:sanctum')->group(function () {
    
     Route::get('/dashboard', [DashboardController::class, 'dashboard']);
      Route::get('/pm/orders', [OrderController::class, 'index']);
      Route::post('store/orders', [OrderController::class, 'storeApi']);
      Route::get('pm/products', [ProductController::class, 'indexApi']);
        Route::put('/orders/{id}', [OrderController::class, 'update'])->name('api.orders.update');
    Route::get('/profile', [AuthController::class, 'getProfile']);
      
         Route::get('/chat/manager', [ChatController::class, 'getManagerChat']);
    
    // Send message to manager
    Route::post('/chat/manager', [ChatController::class, 'sendManagerMessage']);
      
    // Add your protected routes here
    // Route::get('/user', function (Request $request) {
    //     return $request->user();
    // });
});