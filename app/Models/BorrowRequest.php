<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BorrowRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'digital_copy_id',
        'physical_copy_id',
        'type',
        'status',
        'borrow_date',
        'due_date',
        'return_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'borrow_date' => 'date',
            'due_date' => 'date',
            'return_date' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function digitalCopy()
    {
        return $this->belongsTo(DigitalCopy::class);
    }

    public function physicalCopy()
    {
        return $this->belongsTo(PhysicalCopy::class);
    }

    public function fine()
    {
        return $this->hasOne(Fine::class);
    }

    public function isOverdue(): bool
    {
        if (!$this->due_date || $this->status !== 'active') {
            return false;
        }
        return Carbon::now()->greaterThan($this->due_date);
    }

    public function getDaysOverdue(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        return Carbon::now()->diffInDays($this->due_date);
    }
}


