<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    /**
     * Gère l'inscription d'un nouvel utilisateur.
     */
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'telephone' => 'required|string|size:9|regex:/^[0-9]{9}$/|unique:' . User::class,
            'password' => ['required']
        ], [
            'first_name.required' => 'Le prénom est obligatoire.',
            'first_name.string' => 'Le prénom doit être une chaîne de caractères.',
            'first_name.max' => 'Le prénom ne doit pas dépasser 255 caractères.',

            'last_name.required' => 'Le nom est obligatoire.',
            'last_name.string' => 'Le nom doit être une chaîne de caractères.',
            'last_name.max' => 'Le nom ne doit pas dépasser 255 caractères.',

            'telephone.required' => 'Le numéro de téléphone est obligatoire.',
            'telephone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'telephone.size' => 'Le numéro de téléphone doit contenir exactement 10 chiffres.',
            'telephone.regex' => 'Le numéro de téléphone doit uniquement contenir des chiffres.',
            'telephone.unique' => 'Ce numéro de téléphone est déjà utilisé.',

            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        // Création de l'utilisateur
        $user = User::create([
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'email' => null,
            'telephone' => "0" . $request->telephone,
            'password' => Hash::make($request->password),
            'id_role' => 2 // Rôle client par défaut
        ]);

        // Génération du code client
        $dernier_client = Client::orderBy('id_client', 'desc')->first();
        $numero = 1;

        if ($dernier_client && preg_match('/^CL-(\\d+)$/', $dernier_client->code_client, $matches)) {
            $numero = intval($matches[1]) + 1;
        }

        $nouveau_code_client = "CL-" . $numero;

        // Création de la fiche client associée
        Client::create([
            'nom_client' => $request->last_name,
            'prenom_client' => $request->first_name,
            'telephone_client' => "0" . $request->telephone,
            'possede_compte_utilisateur_client' => 1,
            'code_client' => $nouveau_code_client,
            'compte_client_active' => 1,
            'id_user' => $user->id
        ]);

        event(new Registered($user));

        Auth::login($user);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }
}
