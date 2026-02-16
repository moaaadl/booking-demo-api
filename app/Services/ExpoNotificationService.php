<?php

namespace App\Services;

use App\Models\PushToken;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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

        $invalidTokens = [];
        $responses = [];

        // Expo hard-limits to 100 messages per request.
        foreach (array_chunk($tokens, 100) as $tokenChunk) {
            $messages = [];
            foreach ($tokenChunk as $token) {
                $messages[] = [
                    'to' => $token,
                    'title' => $title,
                    'body' => $body,
                    'data' => $data,
                    'sound' => 'default',
                ];
            }

            $response = Http::post('https://exp.host/--/api/v2/push/send', $messages);

            if (!$response->successful()) {
                Log::error('Expo push request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                $responses[] = ['status' => 'error', 'body' => $response->body()];
                continue;
            }

            $payload = $response->json();
            $responses[] = $payload;

            // Clean invalid tokens returned by Expo
            $invalidTokens = array_merge($invalidTokens, $this->extractInvalidTokens($messages, $payload));
        }

        if (!empty($invalidTokens)) {
            PushToken::whereIn('token', $invalidTokens)->delete();
            Log::info('Removed invalid Expo tokens', ['count' => count($invalidTokens)]);
        }

        return $responses;
    }

    private function extractInvalidTokens(array $messages, mixed $responsePayload): array
    {
        if (!is_array($responsePayload) || !isset($responsePayload['data'])) {
            return [];
        }

        $invalid = [];
        foreach ($responsePayload['data'] as $index => $result) {
            if (!isset($result['status']) || $result['status'] === 'ok') {
                continue;
            }

            $error = $result['details']['error'] ?? $result['message'] ?? null;
            if (in_array($error, ['DeviceNotRegistered', 'InvalidCredentials'], true) && isset($messages[$index]['to'])) {
                $invalid[] = $messages[$index]['to'];
            }

            Log::warning('Expo push delivery error', [
                'token' => $messages[$index]['to'] ?? null,
                'error' => $error,
                'result' => $result,
            ]);
        }

        return $invalid;
    }
}