@extends('layouts.app')
@section('title', $book->title)
@section('content')
    <a class="back" href="{{ route('books.index') }}">← Back to books</a>

    <div class="detail">
        <div><x-cover :book="$book" /></div>
        <div>
            @if ($book->isAvailable())
                <span class="badge badge-ok">Available</span>
            @else
                <span class="badge badge-out">Borrowed</span>
            @endif
            <h1>{{ $book->title }}</h1>
            <p class="by">By {{ $book->author }}</p>

            <dl class="facts">
                <dt>Year</dt><dd>{{ $book->year ?? 'Unknown' }}</dd>
                <dt>Category</dt><dd>{{ $book->category?->name ?? 'None' }}</dd>
                <dt>Loan period</dt><dd>7 days, ₱{{ \App\Models\Loan::FINE_PER_DAY }} per late day</dd>
                @unless ($book->isAvailable())
                    <dt>Due back</dt><dd>{{ $book->activeLoan->due_at->format('M j, Y') }}</dd>
                    @auth
                        <dt>Borrowed by</dt><dd>{{ $book->activeLoan->user->name }}</dd>
                    @endauth
                @endunless
            </dl>

            @if ($book->isAvailable())
                @auth
                    <form method="POST" action="{{ route('loans.store', $book) }}">
                        @csrf
                        <button type="submit">Borrow this book</button>
                    </form>
                @else
                    <p><a href="{{ route('login') }}" role="button">Sign in to borrow</a></p>
                @endauth
            @endif

            @auth
                <p style="margin-top:1rem"><a href="{{ route('books.edit', $book) }}">Edit this book</a></p>
            @endauth
        </div>
    </div>
@endsection
