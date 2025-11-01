<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\WebhookController;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/campaigns', [CampaignController::class, 'store']);
    Route::get('/campaigns', [CampaignController::class, 'index']);
    Route::get('/campaigns/stats', [CampaignController::class, 'stats']);
    Route::get('/campaigns/{id}', [CampaignController::class, 'show']);
    Route::get('/customers', [CustomerController::class, 'index']);
    Route::get('/customers/autocomplete', [CustomerController::class, 'autocomplete']);
});
Route::post('/webhooks/whatsapp', [WebhookController::class, 'whatsapp']);

Route::middleware('auth:sanctum')->prefix('campaigns')->group(function () {
    Route::get('/', [CampaignController::class, 'index'])->name('index');
    Route::post('/', [CampaignController::class, 'store'])->name('store');
    Route::get('/{id}', [CampaignController::class, 'show'])->name('show');
    Route::post('/{id}/send', [CampaignController::class, 'send'])->name('send');
});
Route::middleware('auth:sanctum')->prefix('customers')->group(function () {
    Route::get('/', [CustomerController::class, 'index'])->name('index');
    Route::post('/', [CustomerController::class, 'store'])->name('store');
});
Route::middleware('auth:sanctum')->prefix('webhooks')->group(function () {
    Route::get('/', [WebhookController::class, 'index'])->name('index');
    Route::post('/', [WebhookController::class, 'store'])->name('store');
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
