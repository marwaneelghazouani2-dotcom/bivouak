<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * BF-55 (priorité basse, pas encore de table)
 * Propriétaire : Lamiae
 */
class ReclamationController extends Controller
{
    /** GET /admin/reclamations — Réclamations */
    public function index(): View
    {
        return view('admin.reclamations', [
            'titre' => 'Réclamations',
            'reclamations' => [],
        ]);
    }
}
