<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class VerificationRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mobile' => [
                'required',
                'string',
                'digits:11',
                'regex:/^09[0-9]{9}$/',
            ],

            'code' => [
                'required',
                'string',
                'digits:4',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'mobile.required' => 'شماره موبایل الزامی است.',
            'mobile.string' => 'شماره موبایل باید رشته باشد.',
            'mobile.digits' => 'شماره موبایل باید دقیقاً ۱۱ رقم باشد.',
            'mobile.regex' => 'شماره موبایل باید با 09 شروع شود.',

            'code.required' => 'کد تأیید الزامی است.',
            'code.string' => 'کد تأیید باید رشته باشد.',
            'code.digits' => 'کد تأیید باید دقیقاً 4 رقم باشد.',
        ];
    }
}
