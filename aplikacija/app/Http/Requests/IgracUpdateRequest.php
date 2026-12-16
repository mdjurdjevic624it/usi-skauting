<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IgracUpdateRequest extends FormRequest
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
            'ime' => ['required', 'string', 'max:80'],
            'prezime' => ['required', 'string', 'max:80'],
            'pozicija' => ['required', 'in:golman,bek,vezni,krilo,napad'],
            'datum_rodjenja' => ['required', 'date'],
            'klub_id' => ['required', 'integer', 'exists:klubovi,id'],
        ];
    }
}
