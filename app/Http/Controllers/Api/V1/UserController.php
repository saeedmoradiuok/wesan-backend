<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\SetActiveCourseRequest;
use App\Http\Requests\Api\V1\AddToUserCoursesRequest;
use App\Http\Requests\Api\V1\DeleteUserCourseRequest;
use App\Http\Responses\ApiResponse;
use App\Services\UserService;
use App\Services\ProfileService;
use App\Services\LessonService;
use App\Services\SectionService;
use App\Services\WordService;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService,
        protected ProfileService $profileService,
        protected LessonService $lessonService,
        protected SectionService $sectionService,
        protected WordService $wordService
    ) {}

    public function setActiveCourse(SetActiveCourseRequest $request)
    {
        $profile = $this->profileService->setCourseAsActive(
            $request->user()->id,
            $request->validated('userCourseId')
        );
        return ApiResponse::success('course marked as active', ['profile' => $profile]);
    }

    public function addToUserCourses(AddToUserCoursesRequest $request)
    {
        $userId = $request->user()->id;
        $courseId = $request->validated('courseId');
        $userCourse = $this->userService->addUserCourse($userId, $courseId);
        $profile = $this->profileService->setCourseAsActive($userId, $userCourse->id);
        $data = [
            'userCourse' => $userCourse,
            'profile' => $profile,
            'lessons' => $this->lessonService->getCourseLessons($courseId),
            'sections' => $this->sectionService->getCourseSections($courseId),
            'words' => $this->wordService->getCourseWords($courseId),
        ];
        return ApiResponse::success('course added', $data);
    }

    public function deleteUserCourse(DeleteUserCourseRequest $request, string $id)
    {
        $userId = $request->user()->id;
        $this->userService->deleteUserCourse($userId, $id);
        $profile = $this->profileService->activateLastUserCourse($userId);
        return ApiResponse::success('user course deleted', ['profile' => $profile]);
    }
}
