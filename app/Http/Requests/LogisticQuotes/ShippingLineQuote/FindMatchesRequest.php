<?php

namespace App\Http\Requests\LogisticQuotes\ShippingLineQuote;

use Illuminate\Foundation\Http\FormRequest;

class FindMatchesRequest extends FormRequest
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
            'container_type' => ['required','string'],
            'load_port' => ['required','array'],
            'destination_port' => ['required','array'],
            'shipping_company' => ['required','array'],
        ];
    }
}
