<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOnboardingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'organization_name' => ['required','string','min:2','max:120'],
            'role' => ['required','string','max:60'],
            'company_size' => ['required','string','max:30'],

            'industry' => ['nullable','string','max:80'],
            'country' => ['nullable','string','max:80'],
            'phone' => ['nullable','string','max:30'],
            'hiring_volume' => ['nullable','string','max:30'],
        ];
    }
}
