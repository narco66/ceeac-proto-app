<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AyantDroitRequest extends FormRequest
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
            'fonctionnaire_id' => 'required|exists:fonctionnaires,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'lien_parente' => 'required|in:conjoint,enfant,parent,frere,soeur,autre',
            'date_naissance' => 'required|date|before:today',
            'sexe' => 'required|in:masculin,feminin',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'statut' => 'required|in:actif,inactif',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'fonctionnaire_id' => 'fonctionnaire',
            'nom' => 'nom',
            'prenom' => 'prénom',
            'lien_parente' => 'lien de parenté',
            'date_naissance' => 'date de naissance',
            'sexe' => 'sexe',
            'photo' => 'photo',
            'statut' => 'statut',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'fonctionnaire_id.required' => 'Le fonctionnaire est obligatoire.',
            'fonctionnaire_id.exists' => 'Le fonctionnaire sélectionné n\'existe pas.',
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'lien_parente.required' => 'Le lien de parenté est obligatoire.',
            'lien_parente.in' => 'Le lien de parenté doit être l\'un des suivants: conjoint, enfant, parent, frère, sœur, autre.',
            'date_naissance.required' => 'La date de naissance est obligatoire.',
            'date_naissance.date' => 'La date de naissance doit être une date valide.',
            'date_naissance.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
            'sexe.required' => 'Le sexe est obligatoire.',
            'sexe.in' => 'Le sexe doit être masculin ou féminin.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'L\'image doit être au format: jpeg, png, jpg, gif.',
            'photo.max' => 'L\'image ne doit pas dépasser 2MB.',
            'statut.required' => 'Le statut est obligatoire.',
            'statut.in' => 'Le statut doit être actif ou inactif.',
        ];
    }
}
