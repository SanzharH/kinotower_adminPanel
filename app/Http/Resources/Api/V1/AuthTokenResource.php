<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthTokenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'status' => 'success',
            'token' => $this->resource['token'],
            'id' => $this->resource['user']->id,
            'fio' => $this->resource['user']->fio,
        ];
    }
}
