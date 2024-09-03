<?php

namespace App\Http\Requests\Invoices\CommercialInvoice;

use Illuminate\Foundation\Http\FormRequest;

class GenereteCertificateRequest extends FormRequest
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
            'items' => ['required', 'array'],

            'items.*.ids' => ['array', 'nullable'],

            'items.*.original' => ['required_without_all:items.*.copy,items.*.duplicate,items.*.empty','integer', 'nullable', 'max:10'],
            'items.*.copy' => ['integer', 'nullable', 'max:10'],
            'items.*.duplicate' => ['integer', 'nullable', 'max:10'],
            'items.*.empty' => ['integer', 'nullable', 'max:10'],
        ];
    }

    public function messages()
    {
        return [
            'items.*.original.required_without_all' => 'The original field is required',
            'items.*.original.max' => 'The original field must not be greater than 10.',
            'items.*.copy.max' => 'The copy field must not be greater than 10.',
            'items.*.duplicate.max' => 'The duplicate field must not be greater than 10.',
            'items.*.empty.max' => 'The empty field must not be greater than 10.',
        ];
    }
}
