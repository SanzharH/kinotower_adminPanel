<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FilmReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => new ReviewUserResource($this->user),
            'message' => $this->message,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
