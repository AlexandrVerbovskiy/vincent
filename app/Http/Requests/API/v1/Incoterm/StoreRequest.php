<?php

namespace App\Http\Requests\API\v1\Incoterm;

use Illuminate\Foundation\Http\FormRequest;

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
            'title' => ['required','string','nullable','max:255','unique:incoterms,title'],
            'code' => ['required','string','max:255','unique:incoterms,code'],
            'description' => ['string','nullable','max:255'],
        ];
    }
}
