@props(['book'])
@if ($book->cover_url)
    <img src="{{ $book->cover_url }}" alt="Cover of {{ $book->title }}" loading="lazy" {{ $attributes->class('cover') }}>
@else
    <div {{ $attributes->class('cover cover-empty') }} role="img" aria-label="No cover for {{ $book->title }}">{{ $book->title }}</div>
@endif
