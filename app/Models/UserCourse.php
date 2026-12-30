<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserCourse extends Model
{
    protected $fillable = ['user_id', 'course_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function completedSections(): HasMany
    {
        return $this->hasMany(CompletedSection::class);
    }

    public function wordSkills(): HasMany
    {
        return $this->hasMany(WordSkill::class);
    }
}
