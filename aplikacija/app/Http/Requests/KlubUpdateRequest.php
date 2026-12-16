<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KlubUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'naziv' => ['required', 'string', 'max:120'],
            'grad' => ['required', 'string', 'max:80'],
            'drzava' => ['required', 'string', 'max:80'],
        ];
    }
}
