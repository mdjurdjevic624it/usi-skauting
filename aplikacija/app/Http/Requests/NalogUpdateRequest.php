<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NalogUpdateRequest extends FormRequest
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
            'tip' => ['required', 'string', 'max:20'],
            'rok' => ['required', 'date'],
            'stanje' => ['required', 'string', 'max:20'],
            'igrac_id' => ['required', 'integer', 'exists:igraci,id'],
            'skaut_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
