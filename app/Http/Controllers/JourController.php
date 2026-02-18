<?php

namespace App\Http\Controllers;

use App\Models\Jour;
use DateTimeZone;
use Exception;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DateTime;
use DateInterval;

class JourController extends Controller
{
    /**
     * Récupère les créneaux horaires disponibles pour une date donnée.
     * Prend en compte le fuseau horaire du Maroc (Africa/Casablanca).
     */
    public function recuperHoraireDisponible(Request $request)
    {
        if ($request->date < Carbon::now()->format('Y-m-d')) {
            return response()->json([
                "message" => "La date doit être supérieure ou égale à la date actuelle",
                "modal1" => false
            ], 400);
        }

        try {
            $jour = Jour::leftJoin("interval_jours", "jours.id_interval_jour", "=", "interval_jours.id_interval_jour")
                ->where('date_jour', $request->date)
                ->first();

            if ($jour) {
                $liste_horaires = [];
                
                // Calcul des minutes de début et fin de journée
                $heure_debut_jour_en_min = ($jour->heure_debut_jour->format('G') * 60) + (int)$jour->heure_debut_jour->format('i');
                $heure_fin_jour_en_min = ($jour->heure_fin_jour->format('G') * 60) + (int)$jour->heure_fin_jour->format('i');

                // Heure actuelle au Maroc
                $currentTime = new DateTime('now', new DateTimeZone('Africa/Casablanca'));
                // Arrondi à l'heure pile précédente (ex: 11:45 -> 11:00) pour comparaison large
                $currentTime->setTime((int)$currentTime->format('G'), 0);

                // Génération des créneaux
                for ($i = $heure_debut_jour_en_min; $i < $heure_fin_jour_en_min; $i += $jour->valeur_interval_jour) {
                    $heure_debut = $i;
                    $heure_fin = ($i + $jour->valeur_interval_jour);
                    $disabled = false;

                    // Si c'est aujourd'hui, on désactive les créneaux passés
                    if ($request->date == Carbon::now()->format('Y-m-d')) {
                        $slotStartTime = new DateTime();
                        $slotStartTime->setTime(floor($heure_debut / 60), $heure_debut % 60);

                        // Créneau désactivé si déjà passé ou trop proche
                        $timeHourAhead = clone $currentTime;
                        $timeHourAhead->add(new DateInterval('PT' . $jour->valeur_interval_jour . 'M'));
                        
                        if ($slotStartTime <= $currentTime || ($slotStartTime > $currentTime && $slotStartTime <= $timeHourAhead)) {
                            $disabled = true;
                        }
                    }

                    $liste_horaires[] = [
                        "heure_debut" => $heure_debut,
                        "heure_fin" => $heure_fin,
                        "disabled" => $disabled,
                        "color" => $disabled ? "gray" : "green"
                    ];
                }

                return response()->json([
                    "liste_horaire" => $liste_horaires,
                    "hour" => $currentTime->format('H:i'),
                ], 200);
            } else {
                return response()->json([
                    "jour_non_programme" => true
                ], 200);
            }
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}