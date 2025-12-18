<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Services\BookService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(
        private BookService $bookService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'category_id', 'author_id', 'is_digital', 'is_physical', 'per_page']);
        $books = $this->bookService->getAllBooks($filters);

        return BookResource::collection($books);
    }

    public function show(int $id)
    {
        $book = $this->bookService->getBookById($id);

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        return new BookResource($book);
    }
}


