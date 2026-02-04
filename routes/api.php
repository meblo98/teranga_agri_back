<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LandController;
use App\Http\Controllers\Api\JobOfferController;
use App\Http\Controllers\Api\TechnicianController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/lands', [LandController::class, 'index']);
Route::get('/lands/{land}', [LandController::class, 'show'])->where('land', '[0-9]+');
Route::get('/job-offers', [JobOfferController::class, 'index']);
Route::get('/job-offers/{jobOffer}', [JobOfferController::class, 'show']);
Route::get('/technicians', [TechnicianController::class, 'index']);
Route::get('/technicians/{technicianProfile}', [TechnicianController::class, 'show']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Lands management
    Route::get('/lands/my-lands', [LandController::class, 'myLands']);
    Route::post('/lands', [LandController::class, 'store']);

    Route::apiResource('lands', LandController::class)->except(['index', 'show']);
    Route::apiResource('job-offers', JobOfferController::class)->except(['index', 'show']);
    Route::apiResource('technicians', TechnicianController::class)->except(['index', 'show']);
    Route::post('/technician-profile', [TechnicianController::class, 'store']); // Create or update profile

    // Contact Requests
    Route::post('/contact-requests', [App\Http\Controllers\Api\ContactRequestController::class, 'store']);
    Route::get('/contact-requests/received', [App\Http\Controllers\Api\ContactRequestController::class, 'indexOwner']);
});
