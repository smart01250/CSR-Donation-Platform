<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/login', [AuthController::class, 'login']);

Route::get('/campaigns', [CampaignController::class, 'index']);
Route::get('/campaigns/categories', [CampaignController::class, 'categories']);
Route::get('/campaigns/{slug}', [CampaignController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);
    Route::put('/user/password', [AuthController::class, 'changePassword']);

    Route::post('/campaigns', [CampaignController::class, 'store']);
    Route::put('/campaigns/{campaign}', [CampaignController::class, 'update']);
    Route::get('/user/campaigns', [CampaignController::class, 'myCampaigns']);

    Route::post('/donations', [DonationController::class, 'store']);
    Route::get('/donations/{donationId}', [DonationController::class, 'show']);
    Route::get('/donations/{donationId}/receipt', [DonationController::class, 'receipt']);
    Route::get('/user/donations', [DonationController::class, 'myDonations']);
    Route::get('/user/donations/stats', [DonationController::class, 'myStats']);

    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);

        Route::get('/campaigns', [AdminController::class, 'campaigns']);
        Route::put('/campaigns/{campaign}/approve', [AdminController::class, 'approveCampaign']);
        Route::put('/campaigns/{campaign}/reject', [AdminController::class, 'rejectCampaign']);
        Route::put('/campaigns/{campaign}/toggle-featured', [AdminController::class, 'toggleFeatured']);

        Route::get('/users', [AdminController::class, 'users']);
        Route::put('/users/{user}/status', [AdminController::class, 'updateUserStatus']);

        Route::get('/donations', [AdminController::class, 'donations']);
    });
});
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
        'version' => '1.0.0',
    ]);
});
