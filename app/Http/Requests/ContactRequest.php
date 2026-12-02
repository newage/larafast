<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    /**
     * The "Czego potrzebujesz?" chips on the contact form: slug sent by the form => label shown to the visitor.
     *
     * @var array<string, string>
     */
    public const SERVICES = [
        'chatbot' => 'Chatbot AI',
        'automatyzacja' => 'Automatyzacja',
        'tresci' => 'Treści i publikacja',
        'asystent' => 'Asystent dla zespołu',
        'strona' => 'Strona lub aplikacja',
        'audyt' => 'Nie wiem, zacznijmy od audytu',
    ];

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'message' => ['nullable', 'string', 'max:3000'],
            'services' => ['nullable', 'array'],
            'services.*' => ['string', 'distinct', Rule::in(array_keys(self::SERVICES))],
            'company_website' => ['nullable', 'string'],
        ];
    }
}
