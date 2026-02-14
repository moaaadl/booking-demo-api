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
