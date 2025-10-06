<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DataExportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'confirm_deletion' => 'sometimes|required|accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'E-mailadres is verplicht.',
            'email.email' => 'Voer een geldig e-mailadres in.',
            'confirm_deletion.required' => 'Bevestiging is verplicht.',
            'confirm_deletion.accepted' => 'Je moet de verwijdering bevestigen.',
        ];
    }
}
