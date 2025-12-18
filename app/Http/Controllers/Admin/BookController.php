<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BookService;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(
        private BookService $bookService
    ) {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!$request->user()->isAdmin()) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'category_id']);
        $books = $this->bookService->getAllBooks(array_merge($filters, ['per_page' => 20]));
        $categories = Category::all();

        return view('admin.books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $authors = Author::all();
        return view('admin.books.create', compact('categories', 'authors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'nullable|string|unique:books,isbn',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'author_ids' => 'required|array',
            'author_ids.*' => 'exists:authors,id',
            'publication_year' => 'nullable|integer',
            'publisher' => 'nullable|string',
            'pages' => 'nullable|integer',
            'price' => 'required|numeric|min:0',
            'is_digital_available' => 'boolean',
            'is_physical_available' => 'boolean',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        try {
            $book = $this->bookService->createBook(
                $validated,
                $request->file('cover_image')
            );

            return redirect()->route('admin.books.index')
                ->with('success', 'Book created successfully');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit(int $id)
    {
        $book = $this->bookService->getBookById($id);
        if (!$book) {
            abort(404);
        }

        $categories = Category::all();
        $authors = Author::all();

        return view('admin.books.edit', compact('book', 'categories', 'authors'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'nullable|string|unique:books,isbn,' . $id,
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'author_ids' => 'required|array',
            'author_ids.*' => 'exists:authors,id',
            'publication_year' => 'nullable|integer',
            'publisher' => 'nullable|string',
            'pages' => 'nullable|integer',
            'price' => 'required|numeric|min:0',
            'is_digital_available' => 'boolean',
            'is_physical_available' => 'boolean',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        try {
            $book = $this->bookService->updateBook(
                $id,
                $validated,
                $request->file('cover_image')
            );

            return redirect()->route('admin.books.index')
                ->with('success', 'Book updated successfully');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->bookService->deleteBook($id);
            return redirect()->route('admin.books.index')
                ->with('success', 'Book deleted successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}


