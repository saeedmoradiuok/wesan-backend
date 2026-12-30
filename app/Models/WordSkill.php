<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WordSkill extends Model
{
    protected $fillable = [
        'user_course_id',
        'word_id',
        'pronunciation_skill',
        'meaning_skill',
        'spelling_skill',
        'review_at'
    ];

    protected function casts(): array
    {
        return [
            'review_at' => 'datetime'
        ];
    }

    public function userCourse(): BelongsTo
    {
        return $this->belongsTo(UserCourse::class);
    }

    public function word(): BelongsTo
    {
        return $this->belongsTo(Word::class);
    }
}
