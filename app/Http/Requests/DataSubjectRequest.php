<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DataSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'request_type' => 'required|in:access,rectification,erasure,portability,restriction,objection',
            'email' => 'required|email|max:255',
            'naam' => 'required|string|max:100',
            'beschrijving' => 'required|string|max:1000',
            'verificatie_info' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'request_type.required' => 'Selecteer het type verzoek.',
            'request_type.in' => 'Ongeldig verzoektype.',
            'email.required' => 'E-mailadres is verplicht.',
            'email.email' => 'Voer een geldig e-mailadres in.',
            'naam.required' => 'Naam is verplicht.',
            'beschrijving.required' => 'Beschrijving is verplicht.',
            'beschrijving.max' => 'Beschrijving mag maximaal 1000 karakters bevatten.',
            'verificatie_info.max' => 'Verificatie-informatie mag maximaal 500 karakters bevatten.',
        ];
    }
}
