@extends('admin.layout')

@section('title', 'Edit Book')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Book</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Title *</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ $book->title }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="isbn" class="form-label">ISBN</label>
                    <input type="text" class="form-control" id="isbn" name="isbn" value="{{ $book->isbn }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label">Category *</label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="author_ids" class="form-label">Authors *</label>
                <select class="form-select" id="author_ids" name="author_ids[]" multiple required>
                    @foreach($authors as $author)
                        <option value="{{ $author->id }}" {{ $book->authors->contains($author->id) ? 'selected' : '' }}>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description *</label>
                <textarea class="form-control" id="description" name="description" rows="5" required>{{ $book->description }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="price" class="form-label">Price *</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ $book->price }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="pages" class="form-label">Pages</label>
                    <input type="number" class="form-control" id="pages" name="pages" value="{{ $book->pages }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="publication_year" class="form-label">Publication Year</label>
                    <input type="number" class="form-control" id="publication_year" name="publication_year" value="{{ $book->publication_year }}">
                </div>
            </div>

            <div class="mb-3">
                <label for="cover_image" class="form-label">Cover Image</label>
                <input type="file" class="form-control" id="cover_image" name="cover_image" accept="image/*">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Cover" class="mt-2" style="max-width: 200px;">
                @endif
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_digital_available" name="is_digital_available" value="1" {{ $book->is_digital_available ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_digital_available">
                        Digital Available
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_physical_available" name="is_physical_available" value="1" {{ $book->is_physical_available ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_physical_available">
                        Physical Available
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Update Book</button>
            <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection


