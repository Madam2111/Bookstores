<?php

namespace App\Services;

use App\Repositories\BookRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BookService
{
    public function __construct(
        private BookRepository $bookRepository
    ) {}

    public function getAllBooks(array $filters = [])
    {
        return $this->bookRepository->getAll($filters);
    }

    public function getBookById(int $id)
    {
        return $this->bookRepository->findById($id);
    }

    public function createBook(array $data, ?UploadedFile $coverImage = null): \App\Models\Book
    {
        if ($coverImage) {
            $data['cover_image'] = $this->uploadCoverImage($coverImage);
        }

        return $this->bookRepository->create($data);
    }

    public function updateBook(int $id, array $data, ?UploadedFile $coverImage = null): \App\Models\Book
    {
        $book = $this->bookRepository->findById($id);
        
        if (!$book) {
            throw new \Exception('Book not found');
        }

        if ($coverImage) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $this->uploadCoverImage($coverImage);
        }

        return $this->bookRepository->update($book, $data);
    }

    public function deleteBook(int $id): bool
    {
        $book = $this->bookRepository->findById($id);
        
        if (!$book) {
            throw new \Exception('Book not found');
        }

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        return $this->bookRepository->delete($book);
    }

    private function uploadCoverImage(UploadedFile $file): string
    {
        $path = $file->store('book_covers', 'public');
        return $path;
    }
}


