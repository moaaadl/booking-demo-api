<?php

namespace App\Services;

use App\Models\PushToken;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExpoNotificationService
{
    /**
     * Envoie une notification à tous les appareils d'un utilisateur.
     */
    public function sendToUser(User $user, string $title, string $body, array $data = [], ?string $titleEn = null, ?string $bodyEn = null)
    {
        // 1. Récupérer tous les tokens de l'utilisateur avec leur locale
        $pushTokens = $user->pushTokens()->get(['token', 'locale']);

        if ($pushTokens->isEmpty()) {
            return ["status" => "error", "message" => "Aucun token trouvé pour cet utilisateur."];
        }

        // 2. Préparer le payload Expo — choisir la langue selon l'appareil
        $messages = [];
        foreach ($pushTokens as $pt) {
            $isEn = ($pt->locale === 'en') && $titleEn && $bodyEn;
            $messages[] = [
                'to' => $pt->token,
                'title' => $isEn ? $titleEn : $title,
                'body' => $isEn ? $bodyEn : $body,
                'data' => (object)array_merge($data, [
                    'title_fr' => $title,
                    'body_fr' => $body,
                    'title_en' => $titleEn ?? $title,
                    'body_en' => $bodyEn ?? $body,
                ]),
                'sound' => 'default',
                'channelId' => 'default',
                'priority' => 'high',
                '_displayInForeground' => true,
            ];
        }

        // 3. Envoyer à Expo via HTTP POST
        // Désactivation de la vérification SSL (curl error 60) pour l'environnement de développement local
        $response = Http::withOptions(['verify' => false])
            ->withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
            ->post('https://exp.host/--/api/v2/push/send', $messages);
            
        // Log de la réponse pour débogage
        Log::info('Réponse Expo Push: ' . $response->body());

        // Nettoyage des tokens invalides/expirés
        $responsePayload = $response->json();
        $invalidTokens = $this->extractInvalidTokens($messages, $responsePayload);
        if (!empty($invalidTokens)) {
            PushToken::whereIn('token', $invalidTokens)->delete();
            Log::info('Suppression des tokens invalides', ['tokens' => $invalidTokens]);
        }

        return $response->json();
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

            Log::warning('Erreur livraison Expo Push', [
                'token' => $messages[$index]['to'] ?? null,
                'error' => $error,
                'result' => $result,
            ]);
        }

        return $invalid;
    }
}