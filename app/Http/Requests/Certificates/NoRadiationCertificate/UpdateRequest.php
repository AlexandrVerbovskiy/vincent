<?php

namespace App\Http\Requests\Certificates\NoRadiationCertificate;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'document_title_id' => ['required', 'exists:document_titles,id'],
            'date' => ['required', 'date'],
            'type' => ['required', 'string'],
            'title_id' => ['numeric','nullable'],
            'content_id' => ['numeric','nullable'],
        ];
    }
}
