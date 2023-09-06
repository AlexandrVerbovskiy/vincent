<?php

namespace App\Http\Requests\LogisticQuotes\LandTransportQuote;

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
            'quote_number' => ['string', 'max:255'],
            'transport_company' => ['string', 'nullable', 'max:255'],
            'rate_start_date' => ['required','date'],
            'rate_end_date' => ['required','date'],

            'item' => ['array'],
            'item.item_number' => ['required', 'string'],
            'item.note' => ['string', 'nullable', 'max:10000'],
        ];
    }

    public function messages()
    {
        return [
            'item.item_number' => 'A item number is required',
        ];
    }
}
