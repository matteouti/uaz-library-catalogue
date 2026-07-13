<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = DB::selectOne("
            SELECT
                (SELECT COUNT(*) FROM exemplaires) AS exemplaires,
                (SELECT COUNT(*) FROM notices) AS notices,
                (SELECT COUNT(*) FROM empr) AS emprunteurs,
                (SELECT COUNT(*) FROM authors) AS authors
        ");

        return view('pages.home', [
            'stats' => (array) $stats
        ]);
    }
}
