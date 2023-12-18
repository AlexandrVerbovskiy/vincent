<?php

namespace App\Http\Requests\Api\v1\Port;

use Illuminate\Foundation\Http\FormRequest;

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
            'country' => ['required','array'],
            'name' => ['required','string','max:255','unique:ports'],
            'un_code' => ['nullable','string','max:255'],
        ];
    }
}
