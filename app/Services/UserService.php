<?php

namespace App\Services;

use App\Http\Resources\Api\V1\CompletedSectionResource;
use App\Http\Resources\Api\V1\UserCourseResource;
use App\Http\Resources\Api\V1\UserResource;
use App\Http\Resources\Api\V1\WordSkillResource;
use App\Models\CompletedSection;
use App\Models\User;
use App\Models\UserCourse;
use App\Models\WordSkill;
use Illuminate\Support\Facades\DB;

class UserService
{

    public function isUserBanned(string $mobile): bool
    {
        return User::where('mobile', $mobile)
            ->where('status', 'banned')
            ->exists();
    }

    public function saveUserLogin(string $mobile): ?User
    {
        return DB::transaction(function () use ($mobile) {

            $user = User::where('mobile', $mobile)
                ->lockForUpdate()
                ->first();

            if ($user && $user->status === 'banned') return null;

            if (!$user) {
                $user = User::create([
                    'mobile' => $mobile,
                    'status' => 'active',
                    'last_login_at' => now(),
                ]);
            } else {
                $user->update([
                    'status' => 'active',
                    'last_login_at' => now(),
                ]);
            }

            $user->profile()->firstOrCreate([]);

            return $user;
        });
    }

    public function generateAccessToken(User $user): string
    {
        return $user->createToken('access-token')->plainTextToken;
    }

    public function getUserByMobile(string $mobile)
    {
        $user =  User::where('mobile', $mobile)->first();
        return new UserResource($user);
    }

    public function getUserById(int $userId)
    {
        $user =  User::where('id', $userId)->first();
        return new UserResource($user);
    }

    public function addUserCourse(int $userId, int $courseId)
    {
        $userCourse =  UserCourse::create([
            'user_id' => $userId,
            'course_id' => $courseId
        ]);
        return new UserCourseResource($userCourse);
    }

    public function getUserCourses(int $userId)
    {
        $userCourses = UserCourse::where('user_id', $userId)->get();
        return UserCourseResource::collection($userCourses);
    }

    public function getUserCompletedSections(int $userId)
    {
        $completedSections = CompletedSection::query()
            ->whereHas('userCourse', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->get();
        return CompletedSectionResource::collection($completedSections);
    }

    public function getUserWordSkills(int $userId)
    {
        $wordSkills = WordSkill::query()
            ->whereHas('userCourse', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->get();
        return WordSkillResource::collection($wordSkills);
    }

    public function deleteUserCourse(int $userId, int $id)
    {
        $userCourse = UserCourse::where('user_id', $userId)->where('id', $id)->first();
        $userCourse->delete();
    }



    public function logoutUser(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}
