<?php

/*
| Routes de Taha (Annonces : création, modification, archivage (CU8, CU9) ; premium (CU10) ; demandes (CU13) ; disponibilités (BF-30) ; fiche client (CU11))
| Propriétaire : Taha · branche feature/taha
*/

use App\Http\Controllers\Partenaire\AnnonceController as PartenaireAnnonceController;
use App\Http\Controllers\Partenaire\DemandeController;
use App\Http\Controllers\Partenaire\DisponibiliteController;
use App\Http\Controllers\Partenaire\FicheClientController;
use App\Http\Controllers\Partenaire\PremiumController;
use Illuminate\Support\Facades\Route;

Route::get('/partenaire/annonces', [PartenaireAnnonceController::class, 'index'])->name('partenaire.annonces')->middleware('auth:partenaire');
Route::get('/partenaire/annonces/creer', [PartenaireAnnonceController::class, 'creer'])->name('partenaire.annonces.creer')->middleware('auth:partenaire');
Route::post('/partenaire/annonces', [PartenaireAnnonceController::class, 'enregistrer'])->name('partenaire.annonces.enregistrer')->middleware('auth:partenaire');
Route::get('/partenaire/annonces/{id}/modifier', [PartenaireAnnonceController::class, 'modifier'])->name('partenaire.annonces.modifier')->middleware('auth:partenaire');
Route::post('/partenaire/annonces/{id}', [PartenaireAnnonceController::class, 'mettreAJour'])->name('partenaire.annonces.mettre-a-jour')->middleware('auth:partenaire');
Route::post('/api/partenaire/annonces/{id}/archiver', [PartenaireAnnonceController::class, 'archiver'])->name('api.partenaire.annonces.archiver')->middleware('auth:partenaire');
Route::post('/api/partenaire/annonces/{id}/reactiver', [PartenaireAnnonceController::class, 'reactiver'])->name('api.partenaire.annonces.reactiver')->middleware('auth:partenaire');
Route::post('/api/partenaire/annonces/{id}/premium', [PremiumController::class, 'activer'])->name('api.partenaire.premium')->middleware('auth:partenaire');
Route::get('/partenaire/demandes', [DemandeController::class, 'index'])->name('partenaire.demandes')->middleware('auth:partenaire');
Route::get('/api/partenaire/demandes', [DemandeController::class, 'actualiser'])->name('api.partenaire.demandes.actualiser')->middleware('auth:partenaire');
Route::post('/api/partenaire/demandes/{id}/accepter', [DemandeController::class, 'accepter'])->name('api.partenaire.demandes.accepter')->middleware('auth:partenaire');
Route::post('/api/partenaire/demandes/{id}/refuser', [DemandeController::class, 'refuser'])->name('api.partenaire.demandes.refuser')->middleware('auth:partenaire');
Route::get('/partenaire/clients/{id}', [FicheClientController::class, 'afficher'])->name('partenaire.fiche-client')->middleware('auth:partenaire');
Route::get('/partenaire/disponibilites', [DisponibiliteController::class, 'index'])->name('partenaire.disponibilites')->middleware('auth:partenaire');
Route::post('/api/partenaire/disponibilites', [DisponibiliteController::class, 'enregistrer'])->name('api.partenaire.disponibilites')->middleware('auth:partenaire');
Route::get('/api/partenaire/prix-conseille', [PartenaireAnnonceController::class, 'prixConseille'])->name('api.partenaire.prix-conseille')->middleware('auth:partenaire');