<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à effectuer cette demande.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation pour la demande.
     */
    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'telephone' => ['required', 'string', 'regex:/^[67]\\d{8}$/', 'unique:users,telephone'],
            'password' => ['required', 'string', 'min:6', 'regex:/[A-Z]/', 'regex:/[0-9]/'],
            'confirmPassword' => ['required', 'same:password'],
        ];
    }

    /**
     * Messages d'erreur personnalisés.
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'telephone.required' => 'Le numéro de téléphone est obligatoire.',
            'telephone.regex' => 'Le numéro doit commencer par 6 ou 7 et contenir 9 chiffres.',
            'telephone.unique' => 'Ce numéro est déjà utilisé.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
            'password.regex' => 'Le mot de passe doit contenir au moins une majuscule et un chiffre.',
            'confirmPassword.required' => 'La confirmation du mot de passe est obligatoire.',
            'confirmPassword.same' => 'La confirmation du mot de passe ne correspond pas.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nom' => 'nom',
            'prenom' => 'prénom',
            'telephone' => 'téléphone',
            'password' => 'mot de passe',
            'confirmPassword' => 'confirmation du mot de passe',
        ];
    }
}
