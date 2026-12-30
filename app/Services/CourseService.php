<?php

namespace App\Services;

use App\Http\Resources\Api\V1\CourseResource;
use App\Models\Course;

class CourseService
{

    public function getCourses()
    {
        $courses =  Course::where('published', true)->get();
        return CourseResource::collection($courses);
    }
}
