<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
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

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prenom est obligatoire.',
            'telephone.required' => 'Le numero de telephone est obligatoire.',
            'telephone.regex' => 'Le numero doit commencer par 6 ou 7 et contenir 9 chiffres.',
            'telephone.unique' => 'Ce numero est deja utilise.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caracteres.',
            'password.regex' => 'Le mot de passe doit contenir au moins une majuscule et un chiffre.',
            'confirmPassword.required' => 'La confirmation du mot de passe est obligatoire.',
            'confirmPassword.same' => 'La confirmation du mot de passe ne correspond pas.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nom' => 'nom',
            'prenom' => 'prenom',
            'telephone' => 'telephone',
            'password' => 'mot de passe',
            'confirmPassword' => 'confirmation du mot de passe',
        ];
    }
}
