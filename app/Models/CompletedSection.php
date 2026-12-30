<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompletedSection extends Model
{
    protected $fillable = ['user_course_id', 'section_id'];

    public function userCourse(): BelongsTo
    {
        return $this->belongsTo(UserCourse::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }
}
