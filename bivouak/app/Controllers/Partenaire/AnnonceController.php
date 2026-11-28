<?php
namespace App\Controllers\Partenaire;

use App\Core\Controller;

/**
 * CU8, CU9 · BF-20 à BF-24, BF-31 · RG4 à RG6, RG13
 * Propriétaire : Taha
 */
class AnnonceController extends Controller
{
    /** GET /partenaire/annonces — Mes annonces */
    public function index(): void
    {
        $this->render('partenaire/annonces/index', ['title' => 'Mes annonces']);
    }

    /** GET /partenaire/annonces/creer — Déposer une annonce */
    public function creer(): void
    {
        $this->render('partenaire/annonces/formulaire', ['title' => 'Déposer une annonce']);
    }

    /** POST /partenaire/annonces — Déposer une annonce */
    public function enregistrer(): void
    {
        // TODO : traiter le formulaire puis rediriger
        $this->redirect('/');
    }

    /** GET /partenaire/annonces/{id}/modifier — Modifier une annonce */
    public function modifier(string $id): void
    {
        $this->render('partenaire/annonces/formulaire', ['title' => 'Modifier une annonce']);
    }

    /** POST /partenaire/annonces/{id} — Modifier une annonce */
    public function mettreAJour(string $id): void
    {
        // TODO : traiter le formulaire puis rediriger
        $this->redirect('/');
    }

    /** POST /api/partenaire/annonces/{id}/archiver — Archiver */
    public function archiver(string $id): void
    {
        $this->aImplementer('CU8, CU9 – Archiver');
    }

    /** POST /api/partenaire/annonces/{id}/reactiver — Réactiver */
    public function reactiver(string $id): void
    {
        $this->aImplementer('CU8, CU9 – Réactiver');
    }
}
