<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemandeController extends Controller
{
    public function index()
    {
        $demandes = DB::table('demande_reservations')
            ->join('services', 'demande_reservations.id_service', '=', 'services.id_service')
            ->select(
                'demande_reservations.*', 
                'services.libelle_service', 
                'services.prix_service'
            )
            ->get();

        return response()->json($demandes);
    }

    public function update(Request $request, $id)
    {
        $updated = DB::table('demande_reservations')
            ->where('id_demande_reservation', $id)
            ->update([
                'id_status_demande' => $request->id_status_demande,
                'updated_at' => now(),
            ]);

        if ($updated) {
            return response()->json(['message' => 'Statut mis à jour avec succès'], 200);
        }

        return response()->json(['message' => 'Demande non trouvée'], 404);
    }
}