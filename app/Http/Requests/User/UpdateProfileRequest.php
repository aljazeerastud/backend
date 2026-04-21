<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateProfileRequest extends FormRequest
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
            'name' => 'sometimes|string',
            'nickname' => 'sometimes|string',
            'phone' => [
                'sometimes',
                'string',
            ],
            'email' => 'sometimes|string',
            'password' => ['sometimes', 'string', Password::defaults()->mixedCase()->letters()->numbers()],
            'state_id' => 'sometimes|numeric|exists:states,id',
            'fcm_token' => 'sometimes|string',
        ];
    }
}
