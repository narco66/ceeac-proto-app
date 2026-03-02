<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Demande;

class DemandeRequest extends FormRequest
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
        $rules = [
            'type_demande' => 'required|in:visa,carte_diplomatique,autorisation,franchise,immatriculation',
            'objet' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'priorite' => 'required|in:basse,normale,haute,urgente',
            'date_limite' => 'nullable|date|after:today',
            'ayants_droit' => 'nullable|array',
            // Vérification que l'ayant droit appartient bien au fonctionnaire du demandeur (anti-IDOR)
            'ayants_droit.*' => [
                'integer',
                \Illuminate\Validation\Rule::exists('ayants_droit', 'id')->where(function ($query) {
                    if ($fonctionnaire = auth()->user()?->fonctionnaire) {
                        $query->where('fonctionnaire_id', $fonctionnaire->id);
                    }
                }),
            ],
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png,gif|max:10240', // 10MB max
        ];

        // Validation spécifique selon le type de demande
        switch ($this->type_demande) {
            case Demande::TYPE_VISA:
                $rules['sous_type_demande'] = 'required|in:visa_diplomatique,visa_courtoisie';
                break;
            case Demande::TYPE_AUTORISATION:
                $rules['sous_type_demande'] = 'required|in:autorisation_entree,autorisation_sortie';
                break;
            case Demande::TYPE_IMMATRICULATION:
                $rules['details_vehicule'] = 'required|array';
                $rules['details_vehicule.marque'] = 'required|string|max:100';
                $rules['details_vehicule.modele'] = 'required|string|max:100';
                $rules['details_vehicule.annee'] = 'required|integer|min:1900|max:' . (date('Y') + 1);
                $rules['details_vehicule.couleur'] = 'required|string|max:50';
                break;
        }

        return $rules;
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'type_demande' => 'type de demande',
            'sous_type_demande' => 'sous-type de demande',
            'objet' => 'objet',
            'description' => 'description',
            'priorite' => 'priorité',
            'date_limite' => 'date limite',
            'ayants_droit' => 'ayants droit',
            'documents' => 'documents',
            'details_vehicule.marque' => 'marque du véhicule',
            'details_vehicule.modele' => 'modèle du véhicule',
            'details_vehicule.annee' => 'année du véhicule',
            'details_vehicule.couleur' => 'couleur du véhicule',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'type_demande.required' => 'Le type de demande est obligatoire.',
            'type_demande.in' => 'Le type de demande sélectionné n\'est pas valide.',
            'sous_type_demande.required' => 'Le sous-type de demande est obligatoire.',
            'sous_type_demande.in' => 'Le sous-type de demande sélectionné n\'est pas valide.',
            'objet.required' => 'L\'objet est obligatoire.',
            'objet.max' => 'L\'objet ne doit pas dépasser 255 caractères.',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères.',
            'priorite.required' => 'La priorité est obligatoire.',
            'priorite.in' => 'La priorité sélectionnée n\'est pas valide.',
            'date_limite.date' => 'La date limite doit être une date valide.',
            'date_limite.after' => 'La date limite doit être postérieure à aujourd\'hui.',
            'ayants_droit.array' => 'Les ayants droit doivent être un tableau.',
            'ayants_droit.*.exists' => 'Un des ayants droit sélectionnés n\'existe pas.',
            'documents.array' => 'Les documents doivent être un tableau.',
            'documents.*.file' => 'Chaque document doit être un fichier.',
            'documents.*.mimes' => 'Les documents doivent être au format: pdf, doc, docx, jpg, jpeg, png, gif.',
            'documents.*.max' => 'Chaque document ne doit pas dépasser 10MB.',
            'details_vehicule.required' => 'Les détails du véhicule sont obligatoires.',
            'details_vehicule.marque.required' => 'La marque du véhicule est obligatoire.',
            'details_vehicule.modele.required' => 'Le modèle du véhicule est obligatoire.',
            'details_vehicule.annee.required' => 'L\'année du véhicule est obligatoire.',
            'details_vehicule.annee.integer' => 'L\'année du véhicule doit être un nombre entier.',
            'details_vehicule.annee.min' => 'L\'année du véhicule doit être supérieure à 1900.',
            'details_vehicule.annee.max' => 'L\'année du véhicule ne peut pas être supérieure à l\'année prochaine.',
            'details_vehicule.couleur.required' => 'La couleur du véhicule est obligatoire.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Validation personnalisée pour s'assurer qu'au moins un bénéficiaire est sélectionné
            if (empty($this->ayants_droit) && !$this->concerne_fonctionnaire) {
                $validator->errors()->add('beneficiaires', 'Au moins un bénéficiaire doit être sélectionné (fonctionnaire ou ayants droit).');
            }
        });
    }
}
