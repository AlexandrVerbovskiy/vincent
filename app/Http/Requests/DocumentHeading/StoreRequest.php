<?php

namespace App\Http\Requests\DocumentHeading;

use App\Models\DocumentTitle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'heading'=> ['array'],

            'heading.title' => ['required','string', 'unique:document_titles,title'],
            'heading.template' => ['string'],
        ];
    }

    public function messages()
    {
        return [
            'heading.title.unique' => 'The title has already been taken.',
        ];
    }
}
