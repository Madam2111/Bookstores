<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'days_overdue' => $this->days_overdue,
            'status' => $this->status,
            'paid_at' => $this->paid_at,
            'notes' => $this->notes,
        ];
    }
}


