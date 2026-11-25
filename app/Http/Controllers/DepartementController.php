<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use Illuminate\Http\JsonResponse;

class DepartementController extends Controller
{
    /**
     * Récupérer les départements ayant des cours
     * avec la liste de leurs cours associés.
     */
    public function allcours(): JsonResponse
    {
        $departements = Departement::with([
            'cours:id,departement_id,name'
        ])
            ->whereHas('cours')
            ->select('id', 'name')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json($departements);
    }
}
