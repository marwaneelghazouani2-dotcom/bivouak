<?php

/*
| Routes de Marouane (Messagerie (CU5), transmission des informations du client (CU14), notifications (CU7, CU17), socle Laravel, Docker, mise en ligne, rapport)
| Propriétaire : Marouane · branche feature/marouane
*/

use App\Http\Controllers\Client\MessagerieController as ClientMessagerieController;
use App\Http\Controllers\Client\NotificationController;
use App\Http\Controllers\Client\ProfilController as ClientProfilController;
use App\Http\Controllers\Client\TableauBordController as ClientTableauBordController;
use App\Http\Controllers\ClocheController;
use App\Http\Controllers\Partenaire\MessagerieController as PartenaireMessagerieController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/client/messages', [ClientMessagerieController::class, 'index'])->name('client.messages')->middleware('auth:client');
Route::get('/api/client/conversations/{id}/messages', [ClientMessagerieController::class, 'messages'])->name('api.client.messages')->middleware('auth:client');
Route::post('/api/client/conversations', [ClientMessagerieController::class, 'demarrer'])->name('api.client.conversations.demarrer')->middleware(['auth:client', 'throttle:10,1']);
Route::post('/api/client/conversations/{id}/messages', [ClientMessagerieController::class, 'envoyer'])->name('api.client.messages.envoyer')->middleware(['auth:client', 'throttle:10,1']);
Route::get('/partenaire/messages', [PartenaireMessagerieController::class, 'index'])->name('partenaire.messages')->middleware('auth:partenaire');
Route::get('/api/partenaire/conversations/{id}/messages', [PartenaireMessagerieController::class, 'messages'])->name('api.partenaire.messages')->middleware('auth:partenaire');
Route::post('/api/partenaire/conversations/{id}/messages', [PartenaireMessagerieController::class, 'envoyer'])->name('api.partenaire.messages.envoyer')->middleware(['auth:partenaire', 'throttle:10,1']);
Route::get('/client/notifications', [NotificationController::class, 'index'])->name('client.notifications')->middleware('auth:client');
Route::post('/api/client/notifications', [NotificationController::class, 'mettreAJour'])->name('api.client.notifications')->middleware('auth:client');
Route::get('/api/cloche', [ClocheController::class, 'actualiser'])->name('api.cloche')->middleware('auth:client,partenaire');
Route::get('/client', [ClientTableauBordController::class, 'index'])->name('client.tableau-bord')->middleware('auth:client');
Route::get('/client/profil', [ClientProfilController::class, 'afficher'])->name('client.profil')->middleware('auth:client');
Route::put('/client/profil', [ClientProfilController::class, 'mettreAJour'])->name('client.profil.mettre-a-jour')->middleware('auth:client');

// Exemple AJAX à garder comme modèle (voir public/js/app.js), puis à supprimer
Route::get('/api/ping', fn () => response()->json(['ok' => true, 'message' => 'Laravel + AJAX opérationnels', 'heure' => now()->format('H:i:s')]))->name('api.ping');

// Connexion de développement : UNIQUEMENT en local, pour tester les pages protégées sans attendre la vraie connexion.
// Exemple : /dev/connexion/partenaire/1
if (app()->environment('local')) {
    Route::get('/dev/connexion/{guard}/{id}', function (string $guard, string $id) {
        abort_unless(in_array($guard, ['client', 'partenaire', 'admin'], true), 404);
        Auth::guard($guard)->loginUsingId($id);
        request()->session()->regenerate();
        return redirect('/' . $guard);   // tableau de bord du compte : /client, /partenaire ou /admin
    })->name('dev.connexion');
}