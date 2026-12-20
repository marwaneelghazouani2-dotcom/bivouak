<?php

/*
| Routes de Lina (Accueil, recherche, carte et fiche d'une annonce (CU1) ; favoris (BF-15) ; tableau de bord et profil du partenaire (BF-26) ; charte graphique)
| Propriétaire : Lina · branche feature/lina
*/

use App\Http\Controllers\Client\FavoriController;
use App\Http\Controllers\Partenaire\ProfilController;
use App\Http\Controllers\Partenaire\TableauBordController as PartenaireTableauBordController;
use App\Http\Controllers\Visiteur\AccueilController;
use App\Http\Controllers\Visiteur\AnnonceController as VisiteurAnnonceController;
use App\Http\Controllers\Visiteur\RechercheController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AccueilController::class, 'index'])->name('accueil');
Route::get('/recherche', [RechercheController::class, 'index'])->name('recherche');
Route::get('/api/annonces', [RechercheController::class, 'resultats'])->name('api.annonces.index');
Route::get('/annonces/{id}', [VisiteurAnnonceController::class, 'afficher'])->name('annonces.afficher');
Route::get('/api/annonces/{id}/disponibilites', [VisiteurAnnonceController::class, 'disponibilites'])->name('api.annonces.disponibilites');
Route::get('/client/favoris', [FavoriController::class, 'index'])->name('client.favoris')->middleware('auth:client');
Route::post('/api/client/favoris/{id}', [FavoriController::class, 'basculer'])->name('api.client.favoris.basculer')->middleware('auth:client');
Route::get('/partenaire', [PartenaireTableauBordController::class, 'index'])->name('partenaire.tableau-bord')->middleware('auth:partenaire');
Route::get('/partenaire/profil', [ProfilController::class, 'afficher'])->name('partenaire.profil')->middleware('auth:partenaire');
Route::put('/partenaire/profil', [ProfilController::class, 'mettreAJour'])->name('partenaire.profil.mettre-a-jour')->middleware('auth:partenaire');
