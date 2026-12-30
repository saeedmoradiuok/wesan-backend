<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\AddLearningRequest;
use App\Http\Requests\Api\V1\AddReviewRequest;
use App\Http\Resources\Api\V1\CompletedSectionResource;
use App\Http\Resources\Api\V1\WordSkillResource;
use App\Http\Responses\ApiResponse;
use App\Models\CompletedSection;
use App\Models\UserCourse;
use App\Models\Word;
use App\Models\WordSkill;
use App\Services\CategoryService;
use App\Services\CourseService;
use App\Services\LessonService;
use App\Services\ProfileService;
use App\Services\SectionService;
use App\Services\UserService;
use App\Services\WordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SyncController extends Controller
{

    public function __construct(
        protected UserService $userService,
        protected ProfileService $profileService,
        protected CategoryService $categoryService,
        protected CourseService $courseService,
        protected LessonService $lessonService,
        protected SectionService $sectionService,
        protected WordService $wordService
    ) {}

    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $user = $this->userService->getUserById($userId);
        $profile = $this->profileService->getUserProfile($userId);
        $categories = $this->categoryService->getCategories();
        $courses = $this->courseService->getCourses();
        $userCourses = $this->userService->getUserCourses($userId);
        $userCourseIds = $userCourses->pluck('course_id')->toArray();
        $lessons = $this->lessonService->getCoursesLessons($userCourseIds);
        $sections = $this->sectionService->getCoursesSections($userCourseIds);
        $words = $this->wordService->getCoursesWords($userCourseIds);
        $completedSections = $this->userService->getUserCompletedSections($userId);
        $wordSkills = $this->userService->getUserWordSkills($userId);
        $data = [
            'user' => $user,
            'profile' => $profile,
            'categories' => $categories,
            'courses' => $courses,
            'userCourses' => $userCourses,
            'lessons' => $lessons,
            'sections' => $sections,
            'words' => $words,
            'completedSections' => $completedSections,
            'wordSkills' => $wordSkills,
        ];
        return ApiResponse::success('sync done', $data);
    }


    public function addLearning(AddLearningRequest $request)
    {
        $userId = $request->user()->id;
        $userCourseId = $request->input('userCourseId');
        $sectionId = $request->input('sectionId');

        $result = DB::transaction(function () use ($userId, $userCourseId, $sectionId) {

            $userCourse = UserCourse::where('id', $userCourseId)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            if (!$userCourse) return ['error' => 'user course not found!'];

            if (CompletedSection::where('user_course_id', $userCourseId)
                ->where('section_id', $sectionId)->exists()
            ) {
                return ['error' => 'section already completed!'];
            }

            $wordIds = Word::where('section_id', $sectionId)->pluck('id');

            if ($wordIds->isEmpty()) return ['error' => 'section has no words!'];

            $now = now();

            $wordSkills = $wordIds->map(fn($wordId) => [
                'user_course_id' => $userCourseId,
                'word_id' => $wordId,
                'pronunciation_skill' => 1,
                'meaning_skill' => 1,
                'spelling_skill' => 1,
                'review_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ])->all();

            DB::table('word_skills')->insert($wordSkills);

            $completedSection = CompletedSection::create([
                'user_course_id' => $userCourseId,
                'section_id' => $sectionId,
            ]);

            $createdWordSkills = WordSkill::where('user_course_id', $userCourseId)
                ->whereIn('word_id', $wordIds)
                ->get();

            return [
                'completedSection' => new CompletedSectionResource($completedSection),
                'wordSkills' => WordSkillResource::collection($createdWordSkills),
            ];
        });

        if (isset($result['error'])) return ApiResponse::error($result['error']);

        return ApiResponse::success('learning added', $result);
    }


    public function addReview(AddReviewRequest $request)
    {
        $userId = $request->user()->id;
        $wordSkills = $request->input('wordSkills');

        DB::transaction(function () use ($userId, $wordSkills) {

            foreach ($wordSkills as $wordSkill) {

                $updated = WordSkill::where('user_course_id', $wordSkill['userCourseId'])
                    ->where('word_id', $wordSkill['wordId'])
                    ->whereHas('userCourse', fn($query) => $query->where('user_id', $userId))
                    ->update([
                        'pronunciation_skill' => $wordSkill['pronunciationSkill'],
                        'meaning_skill' => $wordSkill['meaningSkill'],
                        'spelling_skill' => $wordSkill['spellingSkill'],
                        'review_at' => now(),
                        'updated_at' => now(),
                    ]);

                if (!$updated) throw new \Illuminate\Database\Eloquent\ModelNotFoundException(
                    'Word skill not found!'
                );
            }
        });

        return ApiResponse::success('review added', [
            'wordSkills' => $wordSkills,
        ]);
    }
}
