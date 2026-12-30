<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class WordResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sectionId' => $this->section_id,
            'title' => $this->title,
            'pronunciation' => $this->pronunciation,
            'translation' => $this->translation,
            'description' => $this->description,
            'partOfSpeech' => $this->part_of_speech,
            'voiceUrl' => Storage::disk('download')->url($this->voice_path),
            'imageUrl' => Storage::disk('download')->url($this->image_path)
        ];
    }
}
