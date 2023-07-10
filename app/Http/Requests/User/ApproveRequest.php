<?php

namespace App\Http\Requests\User;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class ApproveRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->role_id === User::ROLE_DIRECTOR ||
            $this->user()->role_id === User::ROLE_ACCOUNT_MANAGER ||
            $this->user()->role_id === User::ROLE_FINANCIAL_CONTROLLER_FOREX_MANAGER ||
            $this->user()->role_id === User::ROLE_GENERAL_MANAGER;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'token' => ['required','string']
        ];
    }
}
