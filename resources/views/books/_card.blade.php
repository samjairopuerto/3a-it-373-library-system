<div class="book-card">
    <a class="cover-link" href="{{ route('books.show', $book) }}"><x-cover :book="$book" /></a>
    <div class="book-body">
        <a class="book-title" href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
        <span class="book-author">{{ $book->author }}{{ $book->year ? ', ' . $book->year : '' }}</span>
        <div class="book-meta">
            <span>{{ $book->category?->name ?? 'Uncategorised' }}</span>
            @if ($book->isAvailable())
                <span class="badge badge-ok">Available</span>
            @else
                <span class="badge badge-out">Borrowed</span>
            @endif
        </div>
        @if (! empty($manage))
            <div class="book-actions">
                @auth
                    <a href="{{ route('books.edit', $book) }}">Edit</a>
                    @if (auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete this book?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link-button">Delete</button>
                        </form>
                    @endif
                @endauth
            </div>
        @endif
    </div>
</div>
