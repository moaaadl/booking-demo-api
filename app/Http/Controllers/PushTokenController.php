<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PushToken;

class PushTokenController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'device_name' => 'nullable|string',
            'platform' => 'nullable|string',
            'locale' => 'nullable|string|max:10',
        ]);

        // This prevents duplicate tokens for the same user
        $token = PushToken::updateOrCreate(
            ['token' => $request->token],
            [
                'user_id' => $request->user()->id,
                'device_name' => $request->device_name,
                'platform' => $request->platform,
                'locale' => $request->locale ?? 'fr',
            ]
        );

        return response()->json(['message' => 'Token registered successfully', 'data' => $token]);
    }
}