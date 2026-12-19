<?php

/*
| Routes de Lamiae (Administration (CU18 à CU21) ; évaluations, relances et publication des avis (CU6, CU12, CU15, CU16) ; factures (BF-48))
| Propriétaire : Lamiae · branche feature/lamiae
*/

use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\ReclamationController;
use App\Http\Controllers\Admin\TableauBordController as AdminTableauBordController;
use App\Http\Controllers\Admin\UtilisateurController;
use App\Http\Controllers\Client\AvisPartenaireController;
use App\Http\Controllers\Client\EvaluationController;
use App\Http\Controllers\Client\FactureController;
use App\Http\Controllers\Partenaire\EvaluationClientController;
use Illuminate\Support\Facades\Route;

Route::get('/admin', [AdminTableauBordController::class, 'index'])->name('admin.tableau-bord')->middleware('auth:admin');
Route::get('/admin/categories', [CategorieController::class, 'index'])->name('admin.categories')->middleware('auth:admin');
Route::post('/api/admin/categories', [CategorieController::class, 'enregistrer'])->name('api.admin.categories.enregistrer')->middleware('auth:admin');
Route::post('/api/admin/categories/{id}', [CategorieController::class, 'mettreAJour'])->name('api.admin.categories.mettre-a-jour')->middleware('auth:admin');
Route::post('/api/admin/categories/{id}/supprimer', [CategorieController::class, 'supprimer'])->name('api.admin.categories.supprimer')->middleware('auth:admin');
Route::get('/admin/utilisateurs', [UtilisateurController::class, 'index'])->name('admin.utilisateurs')->middleware('auth:admin');
Route::post('/api/admin/utilisateurs/{type}/{id}/bloquer', [UtilisateurController::class, 'bloquer'])->name('api.admin.utilisateurs.bloquer')->middleware('auth:admin');
Route::post('/api/admin/utilisateurs/{type}/{id}/reactiver', [UtilisateurController::class, 'reactiver'])->name('api.admin.utilisateurs.reactiver')->middleware('auth:admin');
Route::get('/admin/moderation', [ModerationController::class, 'index'])->name('admin.moderation')->middleware('auth:admin');
Route::post('/api/admin/annonces/{id}/supprimer', [ModerationController::class, 'supprimerAnnonce'])->name('api.admin.annonces.supprimer')->middleware('auth:admin');
Route::post('/api/admin/avis/{type}/{id}/masquer', [ModerationController::class, 'masquerAvis'])->name('api.admin.avis.masquer')->middleware('auth:admin');
Route::get('/admin/reclamations', [ReclamationController::class, 'index'])->name('admin.reclamations')->middleware('auth:admin');
Route::post('/api/admin/reclamations/{id}/statut', [ReclamationController::class, 'mettreAJour'])->name('api.admin.reclamations.statut')->middleware('auth:admin');
Route::post('/api/client/conversations/{id}/reclamations', [ReclamationController::class, 'creer'])->name('api.client.reclamations')->middleware('auth:client');
Route::post('/api/partenaire/conversations/{id}/reclamations', [ReclamationController::class, 'creer'])->name('api.partenaire.reclamations')->middleware('auth:partenaire');
Route::get('/client/evaluations', [EvaluationController::class, 'index'])->name('client.evaluations.index')->middleware('auth:client');
Route::get('/client/evaluations/{reservationId}', [EvaluationController::class, 'formulaire'])->name('client.evaluations')->middleware('auth:client');
Route::get('/client/partenaires/{id}/avis', [AvisPartenaireController::class, 'afficher'])->name('client.partenaires.avis')->middleware('auth:client');
Route::post('/api/client/evaluations', [EvaluationController::class, 'enregistrer'])->name('api.client.evaluations')->middleware('auth:client');
Route::get('/partenaire/evaluations', [EvaluationClientController::class, 'index'])->name('partenaire.evaluations.index')->middleware('auth:partenaire');
Route::post('/api/partenaire/evaluations', [EvaluationClientController::class, 'enregistrer'])->name('api.partenaire.evaluations')->middleware('auth:partenaire');
Route::get('/client/factures', [FactureController::class, 'index'])->name('client.factures')->middleware('auth:client');
Route::get('/client/factures/{id}/telecharger', [FactureController::class, 'telecharger'])->name('client.factures.telecharger')->middleware('auth:client');
