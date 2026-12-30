<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Word extends Model
{


    protected $fillable = [
        'section_id',
        'title',
        'pronunciation',
        'translation',
        'description',
        'part_of_speech',
        'voice_path',
        'image_path'
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }
}
