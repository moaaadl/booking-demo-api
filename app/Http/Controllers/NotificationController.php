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
     * Returns all notifications for the authenticated user's client, newest first.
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
                    'id'       => $n->id_notification,
                    'title'    => $n->titre_notification,
                    'message'  => $n->message_notification,
                    'date'     => $n->date_notification,
                    'time'     => $n->heure_notification,
                    'read'     => (bool) $n->est_lue_notification,
                    'type'     => $n->typeNotification?->designation_type_notification,
                    'color'    => $n->typeNotification?->couleur_type_notification,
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
     * Marks all notifications for the authenticated user as read.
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
