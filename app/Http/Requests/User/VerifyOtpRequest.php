<?php

namespace App\Http\Requests\User;

use App\Enums\OTPChannels;
use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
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
            'channel' => 'required|string|in:' . OTPChannels::MAIL->value . ',' . OTPChannels::SMS->value,
            'email' => 'required_if:channel,' . OTPChannels::MAIL->value,
            'phone' => 'required_if:channel,' . OTPChannels::SMS->value,
            'code' => 'required|string'
        ];
    }
}
