<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KlachtRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Public form, anyone can submit
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $maxPhotos = config('complaints.max_photos', 3);
        $maxPhotoSize = config('complaints.max_photo_size', 5120);
        $allowedExtensions = implode(',', config('complaints.allowed_extensions', ['jpg', 'jpeg', 'png']));
        $categories = implode(',', array_keys(config('complaints.categories', [])));

        return [
            'naam' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'categorie' => "required|in:{$categories}",
            'beschrijving' => 'required|string|max:500',
            'adres' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'fotos' => "nullable|array|max:{$maxPhotos}",
            'fotos.*' => "nullable|image|mimes:{$allowedExtensions}|max:{$maxPhotoSize}",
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
            // Naam validatie berichten
            'naam.required' => 'Naam is verplicht.',
            'naam.string' => 'Naam moet een geldige tekst zijn.',
            'naam.max' => 'Naam mag maximaal 100 karakters bevatten.',
            
            // Email validatie berichten
            'email.required' => 'E-mailadres is verplicht.',
            'email.email' => 'E-mailadres moet een geldig e-mailadres zijn.',
            'email.max' => 'E-mailadres mag maximaal 255 karakters bevatten.',
            
            // Categorie validatie berichten
            'categorie.required' => 'Categorie is verplicht.',
            'categorie.in' => 'Selecteer een geldige categorie.',
            
            // Beschrijving validatie berichten
            'beschrijving.required' => 'Beschrijving is verplicht.',
            'beschrijving.string' => 'Beschrijving moet een geldige tekst zijn.',
            'beschrijving.max' => 'Beschrijving mag maximaal 500 karakters bevatten.',
            
            // Adres validatie berichten
            'adres.string' => 'Adres moet een geldige tekst zijn.',
            'adres.max' => 'Adres mag maximaal 255 karakters bevatten.',
            
            // GPS coördinaten validatie berichten
            'latitude.numeric' => 'Breedtegraad moet een geldig getal zijn.',
            'latitude.between' => 'Breedtegraad moet tussen -90 en 90 graden liggen.',
            'longitude.numeric' => 'Lengtegraad moet een geldig getal zijn.',
            'longitude.between' => 'Lengtegraad moet tussen -180 en 180 graden liggen.',
            
            // Foto validatie berichten
            'fotos.array' => 'Foto\'s moeten in een geldige lijst worden verzonden.',
            'fotos.max' => 'U kunt maximaal ' . config('complaints.max_photos', 3) . ' foto\'s uploaden.',
            'fotos.*.image' => 'Elk bestand moet een afbeelding zijn.',
            'fotos.*.mimes' => 'Foto\'s moeten in ' . strtoupper(implode(', ', config('complaints.allowed_extensions', ['jpg', 'png']))) . ' formaat zijn.',
            'fotos.*.max' => 'Elke foto mag maximaal ' . round(config('complaints.max_photo_size', 5120) / 1024, 1) . 'MB groot zijn.',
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
            'naam' => 'naam',
            'email' => 'e-mailadres',
            'categorie' => 'categorie',
            'beschrijving' => 'beschrijving',
            'adres' => 'adres',
            'latitude' => 'breedtegraad',
            'longitude' => 'lengtegraad',
            'fotos' => 'foto\'s',
            'fotos.*' => 'foto',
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
            // Custom validation: if GPS coordinates are provided, both must be present
            if (($this->latitude && !$this->longitude) || (!$this->latitude && $this->longitude)) {
                $validator->errors()->add('latitude', 'Zowel breedtegraad als lengtegraad moeten worden opgegeven.');
                $validator->errors()->add('longitude', 'Zowel breedtegraad als lengtegraad moeten worden opgegeven.');
            }

            // Custom validation: either address or GPS coordinates must be provided
            if (!$this->adres && !$this->latitude && !$this->longitude) {
                $validator->errors()->add('adres', 'Geef een adres op of sta locatietoegang toe.');
                $validator->errors()->add('latitude', 'Geef een adres op of sta locatietoegang toe.');
            }
        });
    }
}