<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'mobile' => $this->mobile,
            'lastLoginAt' => $this->last_login_at->timestamp,
        ];
    }
}
