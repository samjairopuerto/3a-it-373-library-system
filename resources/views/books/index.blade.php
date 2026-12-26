@extends('layouts.app')
@section('title', 'Books')
@section('content')
    <div class="page-head">
        <h1>Books</h1>
        @auth
            <a href="{{ route('books.create') }}" role="button">+ Add book</a>
        @endauth
    </div>

    <form class="filters" method="GET" action="{{ route('books.index') }}">
        <label>Search
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Title or author">
        </label>
        <label>Category
            <select name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Availability
            <select name="status">
                <option value="">Any</option>
                <option value="available" @selected(request('status') === 'available')>Available</option>
                <option value="borrowed" @selected(request('status') === 'borrowed')>Borrowed</option>
            </select>
        </label>
        <div class="actions">
            <button type="submit">Filter</button>
            <a href="{{ route('books.index') }}">Clear</a>
        </div>
    </form>

    <p class="result-count">{{ $books->total() }} {{ \Illuminate\Support\Str::plural('book', $books->total()) }} found</p>

    @if ($books->isEmpty())
        <div class="table-card"><p class="empty">No books found. Try a different search.</p></div>
    @else
        <div class="book-grid">
            @foreach ($books as $book)
                @include('books._card', ['book' => $book, 'manage' => true])
            @endforeach
        </div>
    @endif

    {{ $books->links('pagination::bootstrap-4') }}
@endsection
