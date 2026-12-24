<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'genre' => $this->genre,
            'duration' => $this->when($this->type === 'film', "{$this->duration} menit"),
            'episodes' => $this->when($this->type === 'anime', "{$this->episodes} episode"),
            'file_path' => $this->file_path,
            'file_url' => $this->file_path ? asset('storage/' . $this->file_path) : null,
            'collected_by' => UserResource::collection($this->whenLoaded('users')),
        ];
    }
}
