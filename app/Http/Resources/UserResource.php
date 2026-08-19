<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'products' => ProductResource::collection($this->products),
            'links' => [
                'self'   => route('api.v1.users.show', $this->id),
                'update' => route('api.v1.users.update', $this->id),
                'delete' => route('api.v1.users.destroy', $this->id),
            ],
        ];
    }
}
