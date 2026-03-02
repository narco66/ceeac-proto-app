<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DemandeApiController;
use App\Http\Controllers\Api\FonctionnaireApiController;
use App\Http\Controllers\Api\NotificationApiController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['auth:sanctum'])->group(function () {
    // Demandes API
    Route::apiResource('demandes', DemandeApiController::class);
    Route::get('demandes/{demande}/status', [DemandeApiController::class, 'getStatus']);
    Route::post('demandes/{demande}/submit', [DemandeApiController::class, 'submit']);

    // Fonctionnaires API
    Route::apiResource('fonctionnaires', FonctionnaireApiController::class);
    Route::get('fonctionnaires/{fonctionnaire}/ayants-droit', [FonctionnaireApiController::class, 'getAyantsDroit']);

    // Notifications API
    Route::get('notifications', [NotificationApiController::class, 'index']);
    Route::post('notifications/{notification}/read', [NotificationApiController::class, 'markAsRead']);
    Route::post('notifications/read-all', [NotificationApiController::class, 'markAllAsRead']);
});
