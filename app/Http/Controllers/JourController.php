<?php

namespace App\Http\Controllers;

use App\Models\Jour;
use DateTimeZone;
use Exception;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DateTime;

class JourController extends Controller
{
    public function recuperHoraireDisponible(Request $request)
    {
        if ($request->date < Carbon::now()->format('Y-m-d')) {
            return response()->json([
                "message" => "la date doit être supérieure ou égale à la date actuelle",
                "modal1" => false
            ], 400);
        }

        try {
            $jour = Jour::leftJoin("interval_jours", "jours.id_interval_jour", "=", "interval_jours.id_interval_jour")
                ->where('date_jour', $request->date)
                ->first();

            if ($jour) {
                $liste_horaires = [];
                $heure_heure_debut = (int) $jour->heure_debut_jour->format('G');
                $minutes_heure_debut = (int) $jour->heure_debut_jour->format('i');
                $heure_debut_jour_en_min = ($heure_heure_debut * 60) + $minutes_heure_debut;

                $heure_heure_fin = (int) $jour->heure_fin_jour->format('G');
                $minutes_heure_fin = (int) $jour->heure_fin_jour->format('i');
                $heure_fin_jour_en_min = ($heure_heure_fin * 60) + $minutes_heure_fin;

                // Get the current time in Morocco's timezone
                $currentTime = new DateTime('now', new DateTimeZone('Africa/Casablanca'));
                // Round the current time to the start of the hour (e.g., 11:00 if it's 11:45)
                $currentTime->setTime((int)$currentTime->format('G'), 0);

                // For storing the list of available times
                for ($i = $heure_debut_jour_en_min; $i < $heure_fin_jour_en_min; $i = $i + $jour->valeur_interval_jour) {
                    $heure_debut = $i;
                    $heure_fin = ($i + $jour->valeur_interval_jour);
                    $disabled = false;

                    if ($request->date == Carbon::now()->format('Y-m-d')) {
                        // Create DateTime instance for the current slot time
                        $slotStartTime = new DateTime();
                        $slotStartTime->setTime(floor($heure_debut / 60), $heure_debut % 60);

                        $timeHourAhead = clone $currentTime;
                        $timeHourAhead->add(new \DateInterval('PT' . $jour->valeur_interval_jour . 'M'));
                        if ($slotStartTime <= $currentTime || ($slotStartTime > $currentTime && $slotStartTime <= $timeHourAhead)) {
                            $disabled = true;
                        }
                    }

                    $horaire = [
                        "heure_debut" => $heure_debut,
                        "heure_fin" => $heure_fin,
                        "disabled" => $disabled,
                        "color" => $disabled ? "gray" : "green"
                    ];

                    array_push($liste_horaires, $horaire);
                }

                return response()->json([
                    "liste_horaire" => $liste_horaires,
                    "hour" => $currentTime->format('H:i'),
                ], 200);
            } else {
                $jour_non_programme = true;
                return response()->json([
                    "jour_non_programme" => $jour_non_programme
                ], 200);
            }
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}