<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CourseResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'categoryId' => $this->category_id,
            'title' => $this->title,
            'description' => $this->description,
            'imageUrl' => Storage::disk('download')->url($this->image_path),
            'isPremium' => (bool) $this->is_premium
        ];
    }
}
