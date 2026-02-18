<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\DemandeReservation;
use App\Models\Client;

class BookingController extends Controller
{
    /**
     * Retourne la liste des services actifs.
     */
    public function getServices()
    {
        return Service::where('actif_service', true)->get();
    }

    /**
     * Retourne les réservations de l'utilisateur connecté (hors refusées/annulées).
     */
    public function myBookings(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json([], 200);
        }

        $client = Client::where('id_user', $user->id)->first();
        if (!$client) {
            return response()->json([], 200);
        }

        $bookings = DemandeReservation::where('id_client', $client->id_client)
            ->whereNotIn('id_status_demande', [3, 4]) // 3: Refusée, 4: Annulée
            ->select('date_demande_reservation as date', 'id_status_demande as status')
            ->get();

        return response()->json($bookings);
    }
}
