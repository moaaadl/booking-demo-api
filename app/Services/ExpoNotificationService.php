<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\User;

class ExpoNotificationService
{
    /**
     * Sends a notification to all devices belonging to a user.
     */
    public function sendToUser(User $user, string $title, string $body, array $data = [])
    {
        // 1. Get all tokens for this user from the database
        $tokens = $user->pushTokens()->pluck('token')->toArray();

        if (empty($tokens)) {
            return ["status" => "error", "message" => "No tokens found for this user."];
        }

        // 2. Prepare the Expo Payload
        $messages = [];
        foreach ($tokens as $token) {
            $messages[] = [
                'to' => $token,
                'title' => $title,
                'body' => $body,
                'data' => $data,
                'sound' => 'default',
                'channelId' => 'default', // Essentiel pour Android 8+
                'priority' => 'high',     // Pour s'assurer que la notification s'affiche immédiatement
                '_displayInForeground' => true, // Pour Expo
            ];
        }

        // 3. Send to Expo via HTTP POST
        // Désactivation de la vérification SSL (curl error 60) pour l'environnement de développement local
        $response = Http::withOptions(['verify' => false])->post('https://exp.host/--/api/v2/push/send', $messages);

        return $response->json();
    }
}