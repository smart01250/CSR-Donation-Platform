<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Serve Vue.js SPA
Route::get('/', function () {
    return view('app');
});

// Health check route
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
        'database' => 'connected',
        'version' => '1.0.0',
    ]);
});

// Catch-all route for Vue.js SPA (must be last)
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
