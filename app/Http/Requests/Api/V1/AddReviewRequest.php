<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class AddReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'wordSkills' => ['required', 'array', 'min:1'],
            'wordSkills.*.userCourseId' => ['required', 'integer', 'exists:user_courses,id'],
            'wordSkills.*.wordId' => ['required', 'integer', 'exists:words,id'],
            'wordSkills.*.pronunciationSkill' => ['required', 'integer', 'min:1'],
            'wordSkills.*.meaningSkill' => ['required', 'integer', 'min:1'],
            'wordSkills.*.spellingSkill' => ['required', 'integer', 'min:1'],
        ];
    }
}