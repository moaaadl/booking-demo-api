<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\DemandeReservation;
use App\Models\Client;
use App\Models\Jour;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function getServices()
    {
        return Service::where('actif_service', true)->get();
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'service_id' => 'required|exists:services,id_service',
        ]);

        $date = $request->date;
        $serviceId = $request->service_id;

        $service = Service::find($serviceId);
        $limit = $service->nombre_limite_reservation_service_par_intervalle;

        $reservations = DemandeReservation::where('date_demande_reservation', $date)
            ->where('id_service', $serviceId)
            ->whereNotIn('id_status_demande', [3, 4]) 
            ->get()
            ->groupBy('horaire_debut_demande_reservation');

        $fullSlots = [];

        foreach ($reservations as $time => $group) {
            if ($group->count() >= $limit) {
                $fullSlots[] = Carbon::parse($time)->format('H:i');
            }
        }

        return response()->json([
            'full_slots' => $fullSlots,
            'limit' => $limit
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'telephone' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'service_id' => 'required|exists:services,id_service',
        ]);

        $timeStr = explode(' - ', $request->time)[0];
        $startTime = date("H:i:s", strtotime($timeStr));
        $endTime = date("H:i:s", strtotime($startTime . " +1 hour"));
        $service = Service::find($request->service_id);


        
        $jour = Jour::firstOrCreate(
            ['date_jour' => $request->date],
            [
                'heure_debut_jour' => '08:00:00',
                'heure_fin_jour' => '21:00:00',
                'id_interval_jour' => 1
            ]
        );

        $user = auth()->user();
        $client = null;

        if ($user) {
            $client = Client::where('id_user', $user->id)->first();
        }

        if (!$client) {
            $client = Client::where('telephone_client', $request->telephone)->first();
        }

        if (!$client) {
            $client = Client::create([
                'code_client' => 'CLI-' . strtoupper(uniqid()),
                'nom_client' => $request->nom,
                'prenom_client' => $request->prenom,
                'telephone_client' => $request->telephone,
                'id_user' => $user ? $user->id : null,
                'possede_compte_utilisateur_client' => !!$user,
                'compte_client_active' => true
            ]);
        } else {
            if ($user && !$client->id_user) {
                $client->update(['id_user' => $user->id, 'possede_compte_utilisateur_client' => true]);
            }
        }

        $demande = DemandeReservation::create([
            'code_demande_reservation' => 'DEM-' . strtoupper(uniqid()),
            'id_status_demande' => 1,
            'nom_client_demande_reservation' => $request->nom,
            'prenom_client_demande_reservation' => $request->prenom,
            'telephone_client_demande_reservation' => $request->telephone,
            'date_demande_reservation' => $request->date,
            'horaire_debut_demande_reservation' => $startTime,
            'horaire_fin_demande_reservation' => $endTime,
            'commentaire_demande_reservation' => $request->commentaire ?? null,
            'prix_demande_reservation' => $service->prix_service,
            'id_service' => $request->service_id,
            'id_jour' => $jour->id_jour,
            'id_type_demandeur' => 1,
            'id_client' => $client->id_client,
        ]);

        return response()->json([
            'message' => 'Demande de réservation créée avec succès',
            'demande' => $demande
        ], 201);
    }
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
            ->whereNotIn('id_status_demande', [3, 4])
            ->select('date_demande_reservation as date', 'id_status_demande as status')
            ->get();

        return response()->json($bookings);
    }
}
