<?php

namespace App\Repositories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BookRepository
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Book::with(['category', 'authors', 'digitalCopies', 'physicalCopies'])
            ->where('status', 'active');

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('isbn', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['author_id'])) {
            $query->whereHas('authors', function ($q) use ($filters) {
                $q->where('authors.id', $filters['author_id']);
            });
        }

        if (isset($filters['is_digital'])) {
            $query->where('is_digital_available', $filters['is_digital']);
        }

        if (isset($filters['is_physical'])) {
            $query->where('is_physical_available', $filters['is_physical']);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function findById(int $id): ?Book
    {
        return Book::with(['category', 'authors', 'digitalCopies', 'physicalCopies'])
            ->find($id);
    }

    public function create(array $data): Book
    {
        $book = Book::create($data);
        
        if (isset($data['author_ids'])) {
            $book->authors()->sync($data['author_ids']);
        }

        return $book->load(['category', 'authors']);
    }

    public function update(Book $book, array $data): Book
    {
        $book->update($data);
        
        if (isset($data['author_ids'])) {
            $book->authors()->sync($data['author_ids']);
        }

        return $book->load(['category', 'authors']);
    }

    public function delete(Book $book): bool
    {
        return $book->delete();
    }
}


