<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'bio' => $this->bio,
            'nationality' => $this->nationality,
            'birth_date' => $this->birth_date,
            'photo' => $this->photo ? asset('storage/' . $this->photo) : null,
        ];
    }
}


