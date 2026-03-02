<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FonctionnaireRequest extends FormRequest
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
        $fonctionnaireId = $this->route('fonctionnaire') ? $this->route('fonctionnaire')->id : null;
        $userId = $this->route('fonctionnaire') ? $this->route('fonctionnaire')->user_id : null;
        $existingUserId = User::where('email', $this->input('user.email'))->value('id');
        $passwordRule = $existingUserId ? 'nullable|string|min:8|confirmed' : 'required|string|min:8|confirmed';

        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('fonctionnaires', 'email')->ignore($fonctionnaireId)
            ],
            'telephone' => 'nullable|string|max:20',
            'poste' => 'required|string|max:255',
            'direction' => 'required|string|max:255',
            'adresse' => 'nullable|string|max:500',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'statut' => 'required|in:actif,inactif,suspendu',

            // Validation pour l'utilisateur associé
            'user.name' => 'required|string|max:255',
            'user.email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId ?? $existingUserId)
            ],
            'user.password' => $this->isMethod('POST') ? $passwordRule : 'nullable|string|min:8|confirmed',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'nom' => 'nom',
            'prenom' => 'prénom',
            'email' => 'email',
            'telephone' => 'téléphone',
            'poste' => 'poste',
            'direction' => 'direction',
            'adresse' => 'adresse',
            'photo' => 'photo',
            'statut' => 'statut',
            'user.name' => 'nom d\'utilisateur',
            'user.email' => 'email utilisateur',
            'user.password' => 'mot de passe',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'poste.required' => 'Le poste est obligatoire.',
            'direction.required' => 'La direction est obligatoire.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'L\'image doit être au format: jpeg, png, jpg, gif.',
            'photo.max' => 'L\'image ne doit pas dépasser 2MB.',
            'user.name.required' => 'Le nom d\'utilisateur est obligatoire.',
            'user.email.required' => 'L\'email utilisateur est obligatoire.',
            'user.email.email' => 'L\'email utilisateur doit être une adresse email valide.',
            'user.email.unique' => 'Cet email utilisateur est déjà utilisé.',
            'user.password.required' => 'Le mot de passe est obligatoire.',
            'user.password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'user.password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ];
    }
}
