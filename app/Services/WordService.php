<?php

namespace App\Services;

use App\Http\Resources\Api\V1\WordResource;
use App\Models\Word;

class WordService
{

    public function getCoursesWords(array $courseIds)
    {
        $words =  Word::query()
            ->whereHas('section.lesson', function ($query) use ($courseIds) {
                $query->whereIn('course_id', $courseIds)
                    ->where('published', true);
            })
            ->get();
        return WordResource::collection($words);
    }

    public function getCourseWords(int $courseId)
    {
        $words = Word::query()
            ->whereHas('section.lesson', function ($query) use ($courseId) {
                $query->where('course_id', $courseId)
                    ->where('published', true);
            })
            ->get();

        return WordResource::collection($words);
    }
}
