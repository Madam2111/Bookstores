<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'isbn',
        'description',
        'cover_image',
        'category_id',
        'publication_year',
        'publisher',
        'language',
        'pages',
        'price',
        'is_digital_available',
        'is_physical_available',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_digital_available' => 'boolean',
            'is_physical_available' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class, 'book_author');
    }

    public function digitalCopies()
    {
        return $this->hasMany(DigitalCopy::class);
    }

    public function physicalCopies()
    {
        return $this->hasMany(PhysicalCopy::class);
    }

    public function borrowRequests()
    {
        return $this->hasMany(BorrowRequest::class);
    }

    public function availablePhysicalCopies()
    {
        return $this->physicalCopies()->where('status', 'available');
    }

    public function availableDigitalCopy($format = 'pdf')
    {
        return $this->digitalCopies()
            ->where('format', $format)
            ->where('is_available', true)
            ->first();
    }
}


