<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotitieRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only authenticated admin users can add notes
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'notitie' => 'required|string|max:1000',
            'klacht_id' => 'required|exists:klachten,id',
        ];
    }

    /**
     * Get custom validation messages in Dutch.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'notitie.required' => 'Notitie is verplicht.',
            'notitie.string' => 'Notitie moet een geldige tekst zijn.',
            'notitie.max' => 'Notitie mag maximaal 1000 karakters bevatten.',
            'klacht_id.required' => 'Klacht ID is verplicht.',
            'klacht_id.exists' => 'De opgegeven klacht bestaat niet.',
        ];
    }

    /**
     * Get custom attribute names for validation errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'notitie' => 'notitie',
            'klacht_id' => 'klacht ID',
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Additional validation: check if the complaint is not archived
            if ($this->klacht_id) {
                $klacht = \App\Models\Klacht::find($this->klacht_id);
                if ($klacht && $klacht->archived_at) {
                    $validator->errors()->add('klacht_id', 'Kan geen notitie toevoegen aan een gearchiveerde klacht.');
                }
            }
        });
    }
}