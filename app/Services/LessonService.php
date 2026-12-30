<?php

namespace App\Services;

use App\Http\Resources\Api\V1\LessonResource;
use App\Models\Lesson;

class LessonService
{


    public function getCoursesLessons(array $courseIds)
    {
        $lessons = Lesson::query()
            ->whereIn('course_id', $courseIds)
            ->where('published', true)
            ->get();
        return LessonResource::collection($lessons);
    }

    public function getCourseLessons(int $courseId)
    {
        $lessons = Lesson::where('course_id', $courseId)->get();
        return LessonResource::collection($lessons);
    }
}
