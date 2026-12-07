<?php

namespace App\Http\Requests\Settings;

use App\Concerns\ProfileValidationRules;
use App\Rules\ValidWhatsappNumber;
use App\Support\WhatsappNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    use ProfileValidationRules;

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => strtolower(trim($this->input('email')))]);
        }

        if (is_string($this->input('whatsapp_number'))) {
            $raw = trim($this->input('whatsapp_number'));
            $normalized = WhatsappNumber::normalize($raw);

            $this->merge([
                'whatsapp_number' => $raw === '' ? null : ($normalized ?? $raw),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...$this->profileRules($this->user()->id),
            'whatsapp_number' => ['nullable', 'string', 'max:20', new ValidWhatsappNumber],
        ];
    }
}
