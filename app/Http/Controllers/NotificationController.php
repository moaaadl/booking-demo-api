<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NotificationController extends Controller
{
    /**
     * GET /api/notifications
     * Retourne toutes les notifications du client authentifié, du plus récent au plus ancien.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $clientIds = Client::where('id_user', $user->id)->pluck('id_client');

        $notifications = Notification::whereIn('id_client', $clientIds)
            ->with('typeNotification')
            ->orderByDesc('date_notification')
            ->orderByDesc('heure_notification')
            ->get()
            ->map(function ($n) {
                return [
                    'id'         => $n->id_notification,
                    'title'      => $n->titre_notification,
                    'title_en'   => $n->titre_notification_en,
                    'message'    => $n->message_notification,
                    'message_en' => $n->message_notification_en,
                    'date'       => $n->date_notification,
                    'time'       => $n->heure_notification,
                    'read'       => (bool) $n->est_lue_notification,
                    'type'       => $n->typeNotification?->designation_type_notification,
                    'color'      => $n->typeNotification?->couleur_type_notification,
                ];
            });

        $unreadCount = $notifications->where('read', false)->count();

        return response()->json([
            'notifications' => $notifications->values(),
            'unread_count'  => $unreadCount,
        ]);
    }

    /**
     * POST /api/notifications/mark-read
     * Marque toutes les notifications de l'utilisateur comme lues.
     */
    public function markAllRead(Request $request)
    {
        $user = $request->user();
        $clientIds = Client::where('id_user', $user->id)->pluck('id_client');

        $now = Carbon::now();

        Notification::whereIn('id_client', $clientIds)
            ->where('est_lue_notification', false)
            ->update([
                'est_lue_notification'      => true,
                'date_lecutre_notification'  => $now->toDateString(),
                'heure_lecture_notification' => $now->toTimeString(),
            ]);

        return response()->json(['message' => 'Toutes les notifications ont été marquées comme lues.']);
    }
}
