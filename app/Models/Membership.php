<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPlanBenefits(): array
    {
        return match($this->plan) {
            'basic' => ['max_borrows' => 3, 'borrow_days' => 7],
            'premium' => ['max_borrows' => 5, 'borrow_days' => 14],
            'vip' => ['max_borrows' => 10, 'borrow_days' => 30],
            default => ['max_borrows' => 3, 'borrow_days' => 7],
        };
    }
}


