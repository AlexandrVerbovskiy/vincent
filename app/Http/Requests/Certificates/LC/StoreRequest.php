<?php

namespace App\Http\Requests\Certificates\LC;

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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'lc.*' => ['required', 'file', 'mimetypes:application/pdf', 'max:100000'],

            'commercial_invoice_id' => ['numeric', 'exists:commercial_invoices,id'],
        ];
    }

    public function messages()
    {
        return [
            'lc.*.mimetypes' => 'File must be a file of type: PDF.',
        ];
    }
}
