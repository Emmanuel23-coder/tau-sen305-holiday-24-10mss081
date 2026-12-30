<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
  // PostResource.php
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'body' => $this->body,
            'status' => $this->status,
            'published_at' => $this->published_at,
            'image_url' => $this->image_url,
            'author' => $this->user->name,
            'category' => new CategoryResource($this->category),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}
