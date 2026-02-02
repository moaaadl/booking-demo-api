<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): Response
    {
         $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'telephone' => 'required|string|size:10|regex:/^[0-9]{10}$/|unique:' . User::class,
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

        $user = User::create([
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'email' => null,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password),
            'id_role' => 2
        ]);

        // Générer un code client unique
        $dernier_client = Client::orderBy('id_client', 'desc')->first();
        if($dernier_client){
            $dernier_code_client = $dernier_client->code_client;
            $partie_numero_code_client = explode('-', $dernier_code_client);
            $numero_code_client = $partie_numero_code_client[1] + 1;
            $nouveau_code_client = "CL-" . $numero_code_client;
        }
        else{
            $nouveau_code_client = "CL-1";
        }

        Client::create([
            'nom_client' => $request->last_name,
            'prenom_client' => $request->first_name,
            'telephone_client' => $request->telephone,
            'possede_compte_utilisateur_client' => 1,
            'code_client' => $nouveau_code_client,
            'compte_client_active' => 1,
            'id_user' => $user->id
        ]);

        event(new Registered($user));

        Auth::login($user);

        return response()->noContent();
    }
}
