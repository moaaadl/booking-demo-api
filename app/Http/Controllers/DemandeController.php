<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DemandeReservation;
use App\Models\Client;

class DemandeController extends Controller
{
    public function index(Request $request)
    {
        $user= $request->user();
        $id_clients = Client::where('id_user', $user->id)->pluck('id_client');

        $demandes=DemandeReservation::whereIn('demande_reservations.id_client', $id_clients)
        ->join('services', 'demande_reservations.id_service', '=', 'services.id_service')
        ->orderBy('demande_reservations.date_demande_reservation', 'desc')
        ->get();


        return response()->json($demandes, 200);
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