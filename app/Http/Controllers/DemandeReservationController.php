<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\DemandeReservation;
use App\Models\Jour;
use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Inertia\Inertia;

class DemandeReservationController extends Controller
{
    // Affiche le calendrier pour l'utilisateur connecté (Vue Web)
    public function afficherCalendrierChoixJourPourUser(){
        $id_user = Auth::user()->id;
        $information_client = Client::where('id_user', $id_user)->first();
        $services = Service::all();
        return Inertia::render('Reservations/ReserverSeance', [
            'information_client' => $information_client,
            'services' => $services
        ]);
    }

    // Affiche le calendrier pour un invité (Vue Web)
    public function afficherCalendrierChoixJourPourGuest(){
        $services = Service::all();
        return Inertia::render('Reservations2/ReserverSeance2', [
            'services' => $services
        ]);
    }

    // Liste des demandes de réservation pour l'utilisateur (Vue Web/API)
   public function index(){
    $id_user = Auth::user()->id;
    $information_client = Client::where('id_user', $id_user)->first();
    $demande_reservations = DemandeReservation::where('id_client', $information_client->id_client)
        ->with(['statusDemande', 'service'])
        ->orderBy('date_demande_reservation', 'desc')
        ->get()
        ->map(function ($demande) {
            return [
                'id_demande_reservation' => $demande->id_demande_reservation,
                'nom_client_demande_reservation' => $demande->nom_client_demande_reservation,
                'prenom_client_demande_reservation' => $demande->prenom_client_demande_reservation,
                'telephone_client_demande_reservation' => $demande->telephone_client_demande_reservation,
                'date_demande_reservation' => Carbon::parse($demande->date_demande_reservation)->format('Y-m-d'),
                'horaire_debut_demande_reservation' => Carbon::parse($demande->horaire_debut_demande_reservation)->format('H:i'),
                'horaire_fin_demande_reservation' => Carbon::parse($demande->horaire_fin_demande_reservation)->format('H:i'),
                'commentaire_demande_reservation' => $demande->commentaire_demande_reservation,
                'id_status_demande' => $demande->id_status_demande,
                'id_service' => $demande->id_service,
                 'service' => [
             'libelle_service' => $demande->service->libelle_service ?? null
        ],
            'status_demande' => [
                    'libelle_status_demande' => $demande->statusDemande->libelle_status_demande ?? null,
                    'couleur_status_demande' => $demande->statusDemande->couleur_status_demande ?? '#ccc',
                ],
            ];
        });
        return Inertia::render('DemandeReservations/DemandeReservations', [
            'demande_reservations' => $demande_reservations
        ]);
    }

    // Enregistre une nouvelle demande pour un utilisateur authentifié
    public function enregistrerDemandeReservationUser(Request $request){
        $validated = $request->validate([
            'idClient' => 'required|integer|exists:clients,id_client',
            'nomClient' => 'required|string|max:255',
            'prenomClient' => 'required|string|max:255',
            'telephoneClient' => 'required|string|max:20',
            'dateReservation' => 'required|date:format:Y-m-d',
            'heureDebutEnMinute' => 'required|integer|min:0',
            'heureFinEnMinute' => 'required|integer|min:0|gt:heureDebutEnMinute',
            'service' => 'required|integer|exists:services,id_service'
        ]);
        $jour = Jour::where('date_jour', $validated['dateReservation'])->first();

        if(!$jour) {
            return response()->json([
                'date' => $validated['dateReservation']
            ], 200);
        }

        // Convertir minutes en heures (HH:MM)
        $heure_debut = sprintf('%02d:%02d',
            floor($validated['heureDebutEnMinute'] / 60),
            $validated['heureDebutEnMinute'] % 60
        );

        $heure_fin = sprintf('%02d:%02d',
            floor($validated['heureFinEnMinute'] / 60),
            $validated['heureFinEnMinute'] % 60
        );

        // Vérifier doublon Demande (Nom, Prénom, Tél, Date, Heure, Service, En attente)
        $existingDemandeReservationValues = DemandeReservation::where('date_demande_reservation', $validated['dateReservation'])
        ->where('horaire_debut_demande_reservation', $heure_debut)
        ->where('horaire_fin_demande_reservation', $heure_fin)
        ->where('id_service', $validated['service'])
        ->where(function($query) use ($validated) {
            $query->whereRaw('LOWER(TRIM(nom_client_demande_reservation)) = ?', [strtolower(trim($validated['nomClient']))])
                  ->whereRaw('LOWER(TRIM(prenom_client_demande_reservation)) = ?', [strtolower(trim($validated['prenomClient']))])
                  ->whereRaw('LOWER(TRIM(telephone_client_demande_reservation)) = ?', [strtolower(trim($validated['telephoneClient']))]);
        })
        ->where('id_status_demande', '=', 1)
        ->first();

        // Vérifier doublon Réservation Confirmée
        $existingReservationConfirme = Reservation::where('date_reservation', $validated['dateReservation'])
        ->where('horaire_debut_reservation', $heure_debut)
        ->where('horaire_fin_reservation', $heure_fin)
        ->where('id_service', $validated['service'])
        ->where('id_status_reservation', '=',2)
        ->where('nom_personne', '=', strtolower(trim($validated['nomClient'])))
        ->where('prenom_personne', '=', strtolower(trim($validated['prenomClient'])))
        ->where('telephone_personne', '=', $validated['telephoneClient'])
        ->first();

        if ($existingDemandeReservationValues || $existingReservationConfirme) {
            if ($existingDemandeReservationValues) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une demande réservation existe déjà avec les mêmes informations',
                    'color' => 'bg-red-600'
                ], 409);
            }
            if($existingReservationConfirme) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une réservation existe déjà avec les mêmes informations',
                    'color' => 'bg-red-600'
                ], 409);
            }
        }

        // Vérifier quotas service
        $nbReservations = Reservation::where([
            ['date_reservation', $validated['dateReservation']],
            ['horaire_debut_reservation', $heure_debut],
            ['horaire_fin_reservation', $heure_fin],
            ['id_service', $validated['service']],
            ['id_status_reservation', '=',2]
        ])->count();

        $limite = Service::find($validated['service'])->nombre_limite_reservation_service_par_intervalle;

        if ($nbReservations >= $limite) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le nombre de réservation pour ce service est atteint. Veuillez choisir une autre heure.',
                    'color' => 'bg-blue-600'
                ], 409);
            }

        // Création de la demande
        try {
            // Génération code DR-X
            $derniere = DemandeReservation::orderBy('id_demande_reservation', 'desc')->first();
            $numero = 1;

            if($derniere){
                $code_derniere = $derniere->code_demande_reservation;
                if ($code_derniere && preg_match('/^DR-(\d+)$/', $code_derniere, $matches)) {
                    $numero = intval($matches[1]) + 1;
                } else {
                    $numero = $derniere->id_demande_reservation + 1;
                }
            }
            $code_demande = 'DR-'.$numero;

            $prix = Service::find($validated['service'])->prix_service;

            $demande = DemandeReservation::create([
                'code_demande_reservation' => $code_demande,
                'id_status_demande' => 1, // En attente
                'nom_client_demande_reservation' => $validated['nomClient'],
                'prenom_client_demande_reservation' => $validated['prenomClient'],
                'telephone_client_demande_reservation' => $validated['telephoneClient'],
                'date_demande_reservation' => $validated['dateReservation'],
                'horaire_debut_demande_reservation' => $heure_debut,
                'horaire_fin_demande_reservation' => $heure_fin,
                'prix_demande_reservation' => $prix ? $prix : 0,
                'id_service' => $validated['service'],
                'id_jour' => $jour->id_jour,
                'id_type_demandeur' => 1, // Client
                'id_client' => $validated['idClient'],
            ]);

            // Envoi notification
            try {
                $notificationService = app(\App\Services\Notifications\ReservationNotificationService::class);
                $demande->load('client.user');
                $notificationService->sendNewDemandeNotification($demande);
            } catch (\Throwable $e) {
                Log::warning('Echec envoi notification nouvelle demande: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Demande de réservation soumise pour le '.Carbon::parse($validated['dateReservation'])->format('d/m/Y').' de '.$heure_debut.' à '.$heure_fin,
                'demande_reservation' => [
                    'id' => $demande->id_demande_reservation,
                    'date' => Carbon::parse($demande->date_demande_reservation)->format('d/m/Y'),
                    'heure_debut' => $demande->horaire_debut_demande_reservation,
                    'heure_fin' => $demande->horaire_fin_demande_reservation,
                    'service' => $demande->service->libelle_service,
                    'statut' => $demande->statusDemandes->libelle_status_demande ?? 'En attente'
                ],
                'color' => 'bg-green-400'
            ], 201);
        } catch (\Exception $e) {
            Log::error('Erreur réservation: '.$e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur technique lors de la création de la réservation',
                'error' => env('APP_DEBUG') ? $e->getMessage() : null,
                'color' => 'bg-red-500'
            ], 500);
        }
    }

    // Gestion de l'annulation d'une demande
    public function annulerHandle($id){
        $reservation = DemandeReservation::findOrFail($id);
        $reservation->id_status_demande = 4;
        $reservation->save();
        return redirect()->route('demande-reservations');
    }

    // Enregistre une demande pour un invité (Guest)
    public function enregistrerDemandeReservationGuest(Request $request){
        $validated = $request->validate([
            'nomClient' => 'required|string|max:255',
            'prenomClient' => 'required|string|max:255',
            'telephoneClient' => 'required|string|max:20',
            'dateReservation' => 'required|date_format:Y-m-d',
            'heureDebutEnMinute' => 'required|integer|min:0',
            'heureFinEnMinute' => 'required|integer|min:0|gt:heureDebutEnMinute',
            'service' => 'required|integer|exists:services,id_service'
        ]);

        $service = (int) $validated['service'];
        $jour = Jour::where('date_jour', $validated['dateReservation'])->first();
        if(!$jour) {
            return response()->json([
                'date' => $validated['dateReservation']
            ], 200);
        }
        
        $heure_debut = sprintf('%02d:%02d',
            floor($validated['heureDebutEnMinute'] / 60),
            $validated['heureDebutEnMinute'] % 60
        );

        $heure_fin = sprintf('%02d:%02d',
            floor($validated['heureFinEnMinute'] / 60),
            $validated['heureFinEnMinute'] % 60
        );

        // Vérif doublon Réservation Confirmée
        $existingReservationConfirme = Reservation::where([
            ['date_reservation', $validated['dateReservation']],
            ['horaire_debut_reservation', $heure_debut],
            ['horaire_fin_reservation', $heure_fin],
            ['id_service', $validated['service']],
            ['id_status_reservation', '=',2]
        ])->first();

        if ($existingReservationConfirme) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une réservation existe déjà avec le statut confirmée',
                    'color' => 'bg-red-600'
                ], 409);
        }

        // Vérif doublon Demande (Nom, Prénom)
        $existingDemande = DemandeReservation::where('date_demande_reservation', $validated['dateReservation'])
        ->where('horaire_debut_demande_reservation', $heure_debut)
        ->where('horaire_fin_demande_reservation', $heure_fin)
        ->where('id_service', $validated['service'])
        ->where(function($query) use ($validated) {
            $query->whereRaw('LOWER(TRIM(nom_client_demande_reservation)) = ?', [strtolower(trim($validated['nomClient']))])
                  ->whereRaw('LOWER(TRIM(prenom_client_demande_reservation)) = ?', [strtolower(trim($validated['prenomClient']))]);
        })
        ->first();
        
        $existingDemandeConfirmee = DemandeReservation::where([
            ['date_demande_reservation', $validated['dateReservation']],
            ['horaire_debut_demande_reservation', $heure_debut],
            ['horaire_fin_demande_reservation', $heure_fin],
            ['id_service', $validated['service']],
            ['id_status_demande', '=', 2]
        ])->first();

        if ($existingDemande || $existingDemandeConfirmee) {
            if ($existingDemande) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une demande existe déjà avec ce nom et prénom',
                    'color' => 'bg-red-600'
                ], 409);
            }
            if($existingDemandeConfirmee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une demande existe déjà avec le statut confirmée',
                    'color' => 'bg-red-600'
                ], 409);
            }
        }
        
        // Création demande Guest
        try {
            $derniere = DemandeReservation::orderBy('id_demande_reservation', 'desc')->first();
            $numero = 1;

            if($derniere){
                $code_derniere = $derniere->code_demande_reservation;
                if ($code_derniere && preg_match('/^DR-(\d+)$/', $code_derniere, $matches)) {
                    $numero = intval($matches[1]) + 1;
                } else {
                    $numero = $derniere->id_demande_reservation + 1;
                }
            }
            $code_demande = 'DR-'.$numero;

            $demande = DemandeReservation::create([
                'code_demande_reservation' => $code_demande,
                'id_status_demande' => 1,
                'nom_client_demande_reservation' => $validated['nomClient'],
                'prenom_client_demande_reservation' => $validated['prenomClient'],
                'telephone_client_demande_reservation' => $validated['telephoneClient'],
                'date_demande_reservation' => $validated['dateReservation'],
                'horaire_debut_demande_reservation' => $heure_debut,
                'horaire_fin_demande_reservation' => $heure_fin,
                'id_service' => $service,
                'id_jour' => $jour->id_jour,
                'id_type_demandeur' => 2, // Guest
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Demande de réservation confirmée pour le '.Carbon::parse($validated['dateReservation'])->format('d/m/Y').' de '.$heure_debut.' à '.$heure_fin,
                'demande_reservation' => [
                    'id' => $demande->id_demande_reservation,
                    'date' => Carbon::parse($demande->date_demande_reservation)->format('d/m/Y'),
                    'heure_debut' => $demande->horaire_debut_demande_reservation,
                    'heure_fin' => $demande->horaire_fin_demande_reservation,
                    'service' => $demande->service->libelle_service,
                    'statut' => $demande->statusDemandes->libelle_status_demande ?? 'En attente'
                ],
                'color' => 'bg-green-400'
            ], 201);

        } catch (\Exception $e) {
            Log::error('Erreur réservation: '.$e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur technique lors de la création de la réservation',
                'error' => env('APP_DEBUG') ? $e->getMessage() : null,
                'color' => 'bg-red-500'
            ], 500);
        }
    }
}
