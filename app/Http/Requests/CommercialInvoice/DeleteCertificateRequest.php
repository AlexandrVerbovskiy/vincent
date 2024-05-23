<?php

namespace App\Http\Requests\CommercialInvoice;

use Illuminate\Foundation\Http\FormRequest;

class DeleteCertificateRequest extends FormRequest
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
            'certificate_id' => ['required', 'numeric', 'exists:commercial_invoice_certificate,id'],
        ];
    }
}
