<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Validation;

class ValidationRequest extends FormRequest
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
            'decision' => 'required|in:approuver,rejeter,demander_modification',
            'commentaire' => 'nullable|string|max:1000',
        ];

        // Si la décision est de rejeter, un motif est obligatoire
        if ($this->decision === Validation::DECISION_REJETER) {
            $rules['motif_rejet'] = 'required|string|max:1000';
        }

        return $rules;
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'decision' => 'décision',
            'commentaire' => 'commentaire',
            'motif_rejet' => 'motif de rejet',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'decision.required' => 'La décision est obligatoire.',
            'decision.in' => 'La décision sélectionnée n\'est pas valide.',
            'commentaire.max' => 'Le commentaire ne doit pas dépasser 1000 caractères.',
            'motif_rejet.required' => 'Le motif de rejet est obligatoire en cas de rejet.',
            'motif_rejet.max' => 'Le motif de rejet ne doit pas dépasser 1000 caractères.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Validation personnalisée pour s'assurer qu'un commentaire est fourni pour les demandes de modification
            if ($this->decision === Validation::DECISION_DEMANDER_MODIFICATION && empty($this->commentaire)) {
                $validator->errors()->add('commentaire', 'Un commentaire est obligatoire pour demander une modification.');
            }
        });
    }
}
