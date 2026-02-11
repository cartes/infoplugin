<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChartController;
use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\TokenController;
use App\Http\Controllers\Api\GoogleSheetsController;
use App\Http\Controllers\Api\WebsiteController;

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

// Public Authentication Routes
Route::group(['middleware' => 'api', 'prefix' => 'auth'], function ($router) {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login'])->name('login');
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get('me', [AuthController::class, 'me']);
});

// Public Embed Route (Accessed by WordPress Plugin / Frontend)
Route::get('charts/{id}/embed', [ChartController::class, 'embed']);

// Protected API Routes
Route::group(['middleware' => ['auth:api']], function () {
    // Charts
    Route::apiResource('charts', ChartController::class);
    Route::post('charts/{id}/publish', [ChartController::class, 'publish']);

    // Analytics
    Route::get('analytics/charts/{id}', [AnalyticsController::class, 'chartAnalytics']);
    Route::get('analytics/dashboard', [AnalyticsController::class, 'dashboard']);
    Route::get('analytics/export', [AnalyticsController::class, 'export']);

    // Tokens
    Route::get('tokens', [TokenController::class, 'index']);
    Route::post('tokens', [TokenController::class, 'store']);
    Route::delete('tokens/{id}', [TokenController::class, 'destroy']);

    // Google Sheets Integration
    Route::post('integrations/sheets', [GoogleSheetsController::class, 'connect']);
    Route::get('integrations/sheets', [GoogleSheetsController::class, 'index']);
    Route::delete('integrations/sheets/{id}', [GoogleSheetsController::class, 'destroy']);
    Route::post('integrations/sheets/sync', [GoogleSheetsController::class, 'sync']);

    // Websites
    Route::apiResource('websites', WebsiteController::class)->only(['index', 'store', 'destroy']);
});
