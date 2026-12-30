<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\UserCourse;
use App\Models\Section;

class AddLearningRequest extends FormRequest
{
    public function authorize(): bool
    {
        $userCourseId = $this->input('userCourseId');
        $sectionId = $this->input('sectionId');

        $userCourse = UserCourse::where('id', $userCourseId)
            ->where('user_id', $this->user()->id)
            ->first();

        if (!$userCourse) {
            return false;
        }

        return Section::where('id', $sectionId)
            ->whereHas('lesson', function ($query) use ($userCourse) {
                $query->where('course_id', $userCourse->course_id);
            })
            ->exists();
    }

    public function rules(): array
    {
        return [
            'userCourseId' => [
                'required',
                'integer',
                'exists:user_courses,id',
            ],
            'sectionId' => [
                'required',
                'integer',
                'exists:sections,id',
            ],
        ];
    }
}
