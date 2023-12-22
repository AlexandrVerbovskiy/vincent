<?php

namespace App\Http\Requests\Invoices\CommercialInvoice;

use Illuminate\Foundation\Http\FormRequest;

class SortRequest extends FormRequest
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
            "page" => ['required', 'numeric'],
            "rowsPerPage" => ['required', 'numeric'],
            "sortBy" => ['required', 'string'],
            "sortType" => ['required', 'string'],
            "searchValue" => ['array'],
            "checkBoxes" => ['array'],
            "filters" => ['array'],
        ];
    }
}
