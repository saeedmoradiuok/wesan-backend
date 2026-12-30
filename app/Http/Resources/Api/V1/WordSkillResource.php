<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WordSkillResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'userCourseId' => $this->user_course_id,
            'wordId' => $this->word_id,
            'pronunciationSkill' => $this->pronunciation_skill,
            'meaningSkill' => $this->meaning_skill,
            'spellingSkill' => $this->spelling_skill,
            'reviewAt' => $this->review_at->timestamp
        ];
    }
}
