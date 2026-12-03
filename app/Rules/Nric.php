<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;

class Nric implements Rule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function passes($attribute, $value)
    {
        return preg_match('/^\d{12}$/', $value); // Match exactly 12 digits
    }

    public function message()
    {
        return 'The :attribute must be a valid NRIC (e.g., 900101145678).';
    }
}
