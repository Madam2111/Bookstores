<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DigitalCopy extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'format',
        'file_path',
        'file_size',
        'duration',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
        ];
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function borrowRequests()
    {
        return $this->hasMany(BorrowRequest::class);
    }
}


