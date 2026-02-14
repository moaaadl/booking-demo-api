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
                'data' => $data, // Custom data (e.g., ['id' => 1])
                'sound' => 'default',
            ];
        }

        // 3. Send to Expo via HTTP POST
        $response = Http::post('https://exp.host/--/api/v2/push/send', $messages);

        return $response->json();
    }
}