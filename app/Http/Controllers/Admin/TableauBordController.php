<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * CU21 · BF-54
 * Propriétaire : Lamiae
 */
class TableauBordController extends Controller
{
    /** GET /admin — Tableau de bord */
    public function index(): View
    {
        return view('admin.tableau-bord', ['titre' => 'Tableau de bord']);
    }
}
