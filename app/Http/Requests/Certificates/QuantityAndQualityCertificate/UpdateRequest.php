<?php

namespace App\Http\Requests\Certificates\QuantityAndQualityCertificate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'type' => ['required', 'string'],
            'template_name' => ['required','max:255',Rule::unique('certificates')->ignore($this->quantityAndQualityCertificate->id)],
            'title' => ['string','nullable','max:255'],
            'content' => ['string','nullable','max:10000'],
            'footer' => ['string','nullable','max:10000'],
        ];
    }
}
