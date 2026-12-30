<?php

namespace App\Services;

use App\Http\Resources\Api\V1\SectionResource;
use App\Models\Section;

class SectionService
{

    public function getCoursesSections(array $courseIds)
    {
        $sections =  Section::query()
            ->whereHas('lesson', function ($query) use ($courseIds) {
                $query->whereIn('course_id', $courseIds);
            })
            ->get();
        return SectionResource::collection($sections);
    }

    public function getCourseSections(int $courseId)
    {
        $sections = Section::whereHas(
            'lesson',
            fn($query) =>
            $query->where('course_id', $courseId)
        )->get();
        return SectionResource::collection($sections);
    }
}
