<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OppositionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'slug'         => $this->slug,
            'description'  => $this->description,
            'blocks_count' => $this->blocks_count ?? $this->blocks()->count(),
            'lessons_count'=> $this->lessons_count ?? $this->lessons()->count(),
            'blocks'       => BlockResource::collection($this->whenLoaded('blocks')),
        ];
    }
}
