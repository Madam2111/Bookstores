<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'isbn' => $this->isbn,
            'description' => $this->description,
            'cover_image' => $this->cover_image ? asset('storage/' . $this->cover_image) : null,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'authors' => AuthorResource::collection($this->whenLoaded('authors')),
            'publication_year' => $this->publication_year ? (int) $this->publication_year : null,
            'publisher' => $this->publisher,
            'language' => $this->language,
            'pages' => $this->pages ? (int) $this->pages : null,
            'price' => (float) $this->price,
            'is_digital_available' => (bool) $this->is_digital_available,
            'is_physical_available' => (bool) $this->is_physical_available,
            'available_physical_count' => $this->when(
                $this->is_physical_available,
                (int) $this->availablePhysicalCopies()->count()
            ),
            'digital_formats' => $this->when(
                $this->is_digital_available,
                $this->digitalCopies->pluck('format')->unique()->values()
            ),
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}


