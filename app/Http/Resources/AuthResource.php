<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'user' => new UserResource($this->user),
            'token' => [
                'type' => 'Bearer',
                'value' => $this->token,
                // 'expires_at' => optional: $this->expires_at
            ],
        ];
    }
}
