<?php
namespace App\Controllers\Admin;

use App\Core\Controller;

/**
 * CU21 · BF-54
 * Propriétaire : Taha
 */
class TableauBordController extends Controller
{
    /** GET /admin — Tableau de bord */
    public function index(): void
    {
        $this->render('admin/tableau-bord/index', ['title' => 'Tableau de bord']);
    }
}
