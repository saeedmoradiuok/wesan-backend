<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Word;
use App\Observers\CourseObserver;
use App\Observers\LessonObserver;
use App\Observers\WordObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Course::observe(CourseObserver::class);
        Lesson::observe(LessonObserver::class);
        Word::observe(WordObserver::class);
    }
}
