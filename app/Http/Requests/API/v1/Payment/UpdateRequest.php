<?php

namespace App\Http\Requests\API\v1\Payment;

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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('commodities')->ignore($this->payment->id)],

            'next_payment_1' => ['nullable','numeric'],
            'next_payment_2' => ['nullable','numeric'],
            'next_payment_3' => ['nullable','numeric'],
            'next_payment_4' => ['nullable','numeric'],
            'next_payment_5' => ['nullable','numeric'],
            'balance' => ['required','numeric'],
            'deposit' => ['required_if:payment_type,TT','numeric','nullable'],
            'payment_count' => ['required','numeric'],
            'payment_type_id' => ['required','integer','exists:payment_types,id'],
            'payment_suffix' => ['required','string'],

            'description' => ['string', 'nullable', 'max:255'],
        ];
    }
}
