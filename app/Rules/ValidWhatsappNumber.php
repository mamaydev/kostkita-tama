<?php

namespace App\Rules;

use App\Support\WhatsappNumber;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidWhatsappNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        if (! is_string($value) || ! WhatsappNumber::isValid($value)) {
            $fail('Nomor WhatsApp harus berupa nomor Indonesia yang valid, misalnya 081234567890.');
        }
    }
}
