<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FonctionnaireController;
use App\Http\Controllers\AyantDroitController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\ValidationController;
use App\Http\Controllers\DocumentJointController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    //return redirect()->route('login');
    return view('welcome');
});

// Pages publiques Services
Route::view('/services/visa', 'public.services.visa')->name('services.visa');
Route::view('/services/cartes-diplomatiques', 'public.services.cartes')->name('services.cartes');
Route::view('/services/autorisations', 'public.services.autorisations')->name('services.autorisations');
Route::view('/services/franchises', 'public.services.franchises')->name('services.franchises');
Route::view('/services/immatriculation', 'public.services.immatriculation')->name('services.immatriculation');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fonctionnaires
    Route::resource('fonctionnaires', FonctionnaireController::class);
    Route::post('fonctionnaires/{fonctionnaire}/toggle-status', [FonctionnaireController::class, 'toggleStatus'])
        ->name('fonctionnaires.toggle-status');
    Route::get('fonctionnaires/{fonctionnaire}/ayants-droit', [FonctionnaireController::class, 'getAyantsDroit'])
        ->name('fonctionnaires.ayants-droit');

    // Ayants droit
    Route::resource('ayants-droit', AyantDroitController::class);
    Route::post('ayants-droit/{ayantDroit}/toggle-status', [AyantDroitController::class, 'toggleStatus'])
        ->name('ayants-droit.toggle-status');
    Route::get('api/ayants-droit', [AyantDroitController::class, 'getByFonctionnaire'])
        ->name('api.ayants-droit');

    // Demandes
    Route::resource('demandes', DemandeController::class);
    Route::post('demandes/{demande}/soumettre', [DemandeController::class, 'soumettre'])
        ->middleware('throttle:10,1')
        ->name('demandes.soumettre');
    Route::post('demandes/{demande}/annuler', [DemandeController::class, 'annuler'])
        ->name('demandes.annuler');
    Route::get('demandes/{demande}/document/{typeDocument}', [DemandeController::class, 'genererDocument'])
        ->name('demandes.generer-document');
    Route::get('api/demandes/sous-types', [DemandeController::class, 'getSousTypes'])
        ->name('api.demandes.sous-types');

    // Documents joints (rate limit : 30 uploads/minute par utilisateur)
    Route::post('documents-joints', [DocumentJointController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('documents-joints.store');
    Route::get('documents-joints/{document}', [DocumentJointController::class, 'show'])
        ->name('documents-joints.show');
    Route::get('documents-joints/{document}/download', [DocumentJointController::class, 'download'])
        ->name('documents-joints.download');
    Route::delete('documents-joints/{document}', [DocumentJointController::class, 'destroy'])
        ->name('documents-joints.destroy');

    // Validations (permission requise — fonctionnaire exclu)
    Route::middleware('can:validations.index')->group(function () {
        Route::get('validations', [ValidationController::class, 'index'])
            ->name('validations.index');
        Route::get('validations/historique', [ValidationController::class, 'historique'])
            ->name('validations.historique');
        Route::get('validations/{validation}', [ValidationController::class, 'show'])
            ->name('validations.show');
        Route::post('validations/{validation}/process', [ValidationController::class, 'process'])
            ->middleware('throttle:20,1')
            ->name('validations.process');
        Route::post('validations/{validation}/prendre', [ValidationController::class, 'prendre'])
            ->name('validations.prendre');
    });

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('notifications/{notification}/lue', [NotificationController::class, 'marquerLue'])
        ->name('notifications.marquer-lue');
    Route::post('notifications/toutes-lues', [NotificationController::class, 'marquerToutesLues'])
        ->name('notifications.toutes-lues');
    Route::delete('notifications/{notification}', [NotificationController::class, 'destroy'])
        ->name('notifications.destroy');

    // API Routes pour AJAX
    Route::prefix('api')->group(function () {
        Route::get('notifications/count', [NotificationController::class, 'getUnreadCount'])
            ->name('api.notifications.count');
        Route::get('notifications/recent', [NotificationController::class, 'getRecent'])
            ->name('api.notifications.recent');
    });

    // Exports
    Route::prefix('exports')->group(function () {
        Route::get('fonctionnaires', [ExportController::class, 'fonctionnaires'])
            ->name('exports.fonctionnaires');
        Route::get('ayants-droit', [ExportController::class, 'ayantsDroit'])
            ->name('exports.ayants-droit');
        Route::get('demandes', [ExportController::class, 'demandes'])
            ->name('exports.demandes');
        Route::get('validations', [ExportController::class, 'validations'])
            ->name('exports.validations');
    });

    // Administration utilisateurs / rôles / permissions
    Route::middleware('can:admin.users')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class)->only(['index', 'store', 'destroy']);
        Route::resource('permissions', PermissionController::class)->only(['index', 'store', 'destroy']);
    });
});

require __DIR__.'/auth.php';
