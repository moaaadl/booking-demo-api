<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\DemandeReservation;
use App\Models\Client;
use App\Services\Notifications\ReservationNotificationService;

class DemandeController extends Controller
{
    /**
     * Liste toutes les demandes de l'utilisateur.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $id_clients = Client::where('id_user', $user->id)->pluck('id_client');

        $demandes = DemandeReservation::whereIn('demande_reservations.id_client', $id_clients)
            ->join('services', 'demande_reservations.id_service', '=', 'services.id_service')
            ->orderBy('demande_reservations.date_demande_reservation', 'desc')
            ->get();

        return response()->json($demandes, 200);
    }

    /**
     * Met à jour le statut d'une demande (ex: annulation par le client).
     */
    public function update(Request $request, $id)
    {
        $demande = DemandeReservation::with('client.user')->find($id);

        if (!$demande) {
            return response()->json(['message' => 'Demande non trouvée'], 404);
        }

        $newStatus = (int) $request->id_status_demande;
        $demande->id_status_demande = $newStatus;
        $demande->updated_at = now();
        $demande->save();

        // Si l'utilisateur annule sa propre demande (statut 4 = Annulée)
        if ($newStatus === ReservationNotificationService::STATUS_DEMANDE_ANNULEE) {
            $authenticatedUser = $request->user();
            $isOwnDemande = $authenticatedUser
                && $demande->client
                && $demande->client->id_user === $authenticatedUser->id;

            if ($isOwnDemande) {
                try {
                    $notificationService = app(ReservationNotificationService::class);
                    $notificationService->sendUserCancelledDemandeNotification($demande);
                } catch (\Throwable $e) {
                    Log::warning('Echec envoi notification annulation client: ' . $e->getMessage());
                }
            }
        }

        return response()->json(['message' => 'Statut mis à jour avec succès'], 200);
    }
}