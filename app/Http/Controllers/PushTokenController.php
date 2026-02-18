<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PushToken;

class PushTokenController extends Controller
{
    /**
     * Enregistre le token Expo Push pour un utilisateur.
     */
    public function store(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'device_name' => 'nullable|string',
            'platform' => 'nullable|string',
            'locale' => 'nullable|string|max:10',
        ]);

        // Evite les doublons de tokens pour le même utilisateur
        $token = PushToken::updateOrCreate(
            ['token' => $request->token],
            [
                'user_id' => $request->user()->id,
                'device_name' => $request->device_name,
                'platform' => $request->platform,
                'locale' => $request->locale ?? 'fr',
            ]
        );

        return response()->json(['message' => 'Token enregistré avec succès', 'data' => $token]);
    }
}