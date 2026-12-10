<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'fio' => $this->fio,
            'email' => $this->email,
            'birthday' => $this->birthday?->toDateString(),
            'gender' => new GenderResource($this->gender),
            'reviewCount' => $this->reviews_count,
            'ratingCount' => $this->ratings_count,
        ];
    }
}
