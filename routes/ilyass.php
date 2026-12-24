<?php

/*
| Routes de Ilyass (Inscription, connexion et double authentification (CU2, CU3) ; réservation et statuts (CU4) ; rappels (BF-47) ; assistant Bivouak)
| Propriétaire : Ilyass · branche feature/ilyass
*/

use App\Http\Controllers\AssistantController;
use App\Http\Controllers\Auth\ConnexionController;
use App\Http\Controllers\Auth\InscriptionController;
use App\Http\Controllers\Auth\MotDePasseOublieController;
use App\Http\Controllers\Client\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/inscription', [InscriptionController::class, 'formulaire'])->name('inscription')->middleware('guest:client,partenaire,admin');
Route::post('/inscription', [InscriptionController::class, 'enregistrer'])->name('inscription.enregistrer')->middleware('guest:client,partenaire,admin');
Route::get('/connexion', [ConnexionController::class, 'formulaire'])->name('connexion')->middleware('guest:client,partenaire,admin');
Route::post('/connexion', [ConnexionController::class, 'verifier'])->name('connexion.verifier')->middleware(['guest:client,partenaire,admin', 'throttle:10,1']);
Route::get('/mot-de-passe-oublie', [MotDePasseOublieController::class, 'formulaire'])->name('mot-de-passe-oublie')->middleware('guest:client,partenaire,admin');
Route::post('/mot-de-passe-oublie', [MotDePasseOublieController::class, 'envoyerCode'])->name('mot-de-passe-oublie.envoyer')->middleware(['guest:client,partenaire,admin', 'throttle:10,1']);
Route::get('/mot-de-passe-oublie/code', [MotDePasseOublieController::class, 'formulaireCode'])->name('mot-de-passe-oublie.code')->middleware('guest:client,partenaire,admin');
Route::post('/mot-de-passe-oublie/code', [MotDePasseOublieController::class, 'verifierCode'])->name('mot-de-passe-oublie.code.verifier')->middleware(['guest:client,partenaire,admin', 'throttle:10,1']);
Route::get('/mot-de-passe-oublie/nouveau', [MotDePasseOublieController::class, 'formulaireNouveauMotDePasse'])->name('mot-de-passe-oublie.nouveau')->middleware('guest:client,partenaire,admin');
Route::post('/mot-de-passe-oublie/nouveau', [MotDePasseOublieController::class, 'changerMotDePasse'])->name('mot-de-passe-oublie.changer')->middleware(['guest:client,partenaire,admin', 'throttle:10,1']);
Route::get('/connexion/verification', [ConnexionController::class, 'formulaireCode'])->name('connexion.code');
Route::post('/connexion/verification', [ConnexionController::class, 'verifierCode'])->name('connexion.code.verifier')->middleware('throttle:10,1');
Route::post('/connexion/verification/renvoyer', [ConnexionController::class, 'renvoyerCode'])->name('connexion.code.renvoyer');
Route::post('/deconnexion', [ConnexionController::class, 'deconnexion'])->name('deconnexion');
Route::get('/client/reservations', [ReservationController::class, 'index'])->name('client.reservations')->middleware('auth:client');
Route::get('/api/client/reservations', [ReservationController::class, 'actualiser'])->name('api.client.reservations.actualiser')->middleware('auth:client');
Route::post('/api/client/reservations/montant', [ReservationController::class, 'calculerMontant'])->name('api.client.reservations.montant')->middleware('auth:client');
Route::post('/api/client/reservations', [ReservationController::class, 'enregistrer'])->name('api.client.reservations.enregistrer')->middleware('auth:client');
Route::post('/api/client/reservations/{id}/annuler', [ReservationController::class, 'annuler'])->name('api.client.reservations.annuler')->middleware('auth:client');
Route::get('/inscription/partenaire', [InscriptionController::class, 'formulairePartenaire'])->name('inscription.partenaire')->middleware('guest:client,partenaire,admin');
Route::post('/inscription/partenaire', [InscriptionController::class, 'enregistrerPartenaire'])->name('inscription.partenaire.enregistrer')->middleware('guest:client,partenaire,admin');

// Assistant Bivouak (chatbot à règles, accord du professeur) : page publique + réponses en AJAX
Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant');
Route::post('/api/assistant', [AssistantController::class, 'repondre'])->name('api.assistant')->middleware('throttle:30,1');
