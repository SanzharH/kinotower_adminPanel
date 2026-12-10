<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FilmResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'duration' => $this->duration,
            'year_of_issue' => (int) $this->year_of_issue,
            'age' => $this->age,
            'link_img' => $this->link_img,
            'link_kinopoisk' => $this->link_kinopoisk,
            'link_video' => $this->link_video,
            'created_at' => $this->created_at?->toISOString(),
            'country' => new CountryResource($this->whenLoaded('country')),
            'categories' => CategoryBriefResource::collection($this->whenLoaded('categories')),
            'ratingAvg' => $this->whenHas('ratings_avg_ball', fn () => $this->ratings_avg_ball === null ? null : round((float) $this->ratings_avg_ball, 2)),
            'reviewCount' => $this->whenHas('reviews_count'),
        ];
    }
}
