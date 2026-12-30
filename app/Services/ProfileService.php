<?php

namespace App\Services;

use App\Http\Resources\Api\V1\ProfileResource;
use App\Models\Profile;
use App\Models\UserCourse;

class ProfileService
{

    public function getUserProfile(int $userId)
    {
        $profile = Profile::where('user_id', $userId)->first();
        return $profile ? new ProfileResource($profile) : null;
    }

    public function setCourseAsActive(int $userId, int $userCourseId)
    {
        $profile = Profile::where('user_id', $userId)->first();
        $profile->active_user_course_id = $userCourseId;
        $profile->save();
        return new ProfileResource($profile);
    }

    public function activateLastUserCourse(int $userId)
    {
        $userCourse = UserCourse::where('user_id', $userId)
            ->latest('created_at')
            ->first();
        if (!$userCourse) return null;
        return $this->setCourseAsActive($userId, $userCourse->id);
    }
}
