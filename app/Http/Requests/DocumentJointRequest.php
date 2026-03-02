<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentJointRequest extends FormRequest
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
            'fichier' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png,gif|max:10240', // 10MB max
            'type_document' => 'required|string|max:100',
            'demande_id' => 'required|exists:demandes,id',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'fichier' => 'fichier',
            'type_document' => 'type de document',
            'demande_id' => 'demande',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'fichier.required' => 'Le fichier est obligatoire.',
            'fichier.file' => 'Le fichier doit être un fichier valide.',
            'fichier.mimes' => 'Le fichier doit être au format: pdf, doc, docx, jpg, jpeg, png, gif.',
            'fichier.max' => 'Le fichier ne doit pas dépasser 10MB.',
            'type_document.required' => 'Le type de document est obligatoire.',
            'type_document.max' => 'Le type de document ne doit pas dépasser 100 caractères.',
            'demande_id.required' => 'La demande est obligatoire.',
            'demande_id.exists' => 'La demande sélectionnée n\'existe pas.',
        ];
    }
}
