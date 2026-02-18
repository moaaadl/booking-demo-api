<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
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
            'telephone' => ['required', 'string', 'size:10'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Messages d'erreur personnalisés.
     */
    public function messages(): array
    {
        return [
            'telephone.required' => 'Le numéro de téléphone est requis.',
            'telephone.size' => 'Le numéro de téléphone doit contenir exactement 10 chiffres.',
            'password.required' => 'Le mot de passe est requis.',
        ];
    }

    /**
     * Tente d'authentifier les identifiants de la demande.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('telephone', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'telephone' => 'Le numéro de téléphone ou le mot de passe est incorrect.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Vérifie que la demande de connexion n'est pas limitée par le taux.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'telephone' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Obtient la clé de limitation de taux pour la demande.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('telephone')) . '|' . $this->ip());
    }
}
