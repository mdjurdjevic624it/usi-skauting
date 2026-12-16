<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IzvestajUpdateRequest extends FormRequest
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
            'nalog_id' => ['required', 'integer', 'exists:nalozi,id', 'unique:izvestaji,nalog_id'],
            'stanje' => ['required', 'string', 'max:20'],
            'protivnik' => ['nullable', 'string', 'max:120'],
            'datum_utakmice' => ['nullable', 'date'],
            'takmicenje' => ['nullable', 'string', 'max:120'],
            'utisak' => ['nullable', 'string'],
            'snimak' => ['nullable', 'string'],
            'tehnika' => ['nullable', 'integer', 'gt:0'],
            'taktika' => ['nullable', 'integer', 'gt:0'],
            'fizika' => ['nullable', 'integer', 'gt:0'],
            'karakter' => ['nullable', 'integer', 'gt:0'],
            'prednosti' => ['nullable', 'string'],
            'mane' => ['nullable', 'string'],
            'preporuka' => ['nullable', 'string', 'max:40'],
            'datum_predaje' => ['nullable'],
        ];
    }
}
