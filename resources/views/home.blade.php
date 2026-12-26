@extends('layouts.app')
@section('title', 'Home')
@section('content')
    <section class="hero">
        <h1>Find your next read</h1>
        <p>Browse the collection, borrow books for a week and keep track of your loans in one place.</p>
        <form method="GET" action="{{ route('books.index') }}">
            <input type="search" name="search" placeholder="Search by title or author" aria-label="Search books">
            <button type="submit">Search</button>
        </form>
    </section>

    <div class="stats">
        <div class="stat"><div class="num">{{ $totalBooks }}</div><div class="lbl">Books</div></div>
        <div class="stat"><div class="num">{{ $borrowed }}</div><div class="lbl">Borrowed</div></div>
        <div class="stat warn"><div class="num">{{ $overdue }}</div><div class="lbl">Overdue</div></div>
        <div class="stat"><div class="num">{{ $categoryCount }}</div><div class="lbl">Categories</div></div>
    </div>

    <div class="section-title"><h2>Browse by category</h2></div>
    <div class="chips">
        @foreach ($categories as $category)
            <a class="chip" href="{{ route('books.index', ['category' => $category->id]) }}">{{ $category->name }} <small>{{ $category->books_count }}</small></a>
        @endforeach
    </div>

    <div class="section-title"><h2>Newest books</h2><a href="{{ route('books.index') }}">View all</a></div>
    <div class="book-grid">
        @foreach ($newest as $book)
            @include('books._card', ['book' => $book])
        @endforeach
    </div>

    @auth
        <div class="section-title"><h2>Recent borrowing</h2><a href="{{ route('loans.index') }}">All loans</a></div>
        <div class="table-card">
            <table>
                <tbody>
                    @forelse ($recent as $loan)
                        <tr>
                            <td>{{ $loan->book->title }}</td>
                            <td>{{ $loan->user->name }}</td>
                            <td>{{ $loan->returned_at ? 'Returned' : 'Due ' . $loan->due_at->format('M j') }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty">No loans yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endauth
@endsection
