<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class SetActiveCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'userCourseId' => [
                'required',
                'integer',
                'exists:user_courses,id,user_id,' . $this->user()->id,
            ],
        ];
    }
}