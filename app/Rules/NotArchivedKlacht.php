<?php

namespace App\Rules;

use App\Models\Klacht;
use Illuminate\Contracts\Validation\Rule;

class NotArchivedKlacht implements Rule
{
    /**
     * Determine if the validation rule passes.
     */
    public function passes($attribute, $value): bool
    {
        $klacht = Klacht::find($value);
        return $klacht && !$klacht->archived_at;
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return 'Kan geen notitie toevoegen aan een gearchiveerde klacht.';
    }
}
