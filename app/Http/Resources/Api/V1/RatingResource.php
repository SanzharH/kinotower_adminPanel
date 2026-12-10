<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RatingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'film' => new FilmBriefResource($this->whenLoaded('film')),
            'score' => $this->ball,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
