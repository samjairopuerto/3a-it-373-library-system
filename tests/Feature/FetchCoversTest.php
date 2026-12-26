<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FetchCoversTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_downloads_covers_and_keeps_the_generated_one_when_nothing_is_found(): void
    {
        Storage::fake('public');
        Http::fake([
            'openlibrary.org/search.json*' => fn ($request) => str_contains($request->url(), 'Found')
                ? Http::response(['docs' => [['title' => 'Found Book', 'cover_i' => 123]]])
                : Http::response(['docs' => []]),
            'covers.openlibrary.org/*' => Http::response(str_repeat('x', 5000), 200, ['Content-Type' => 'image/jpeg']),
        ]);

        $found = Book::create(['title' => 'Found Book', 'author' => 'A. Writer and B. Writer', 'cover' => 'images/covers/found-book.svg']);
        $lost = Book::create(['title' => 'Lost Book', 'author' => 'C. Writer', 'cover' => 'images/covers/lost-book.svg']);
        $uploaded = Book::create(['title' => 'Mine', 'author' => 'D. Writer', 'cover' => 'covers/my-own.jpg']);

        $this->artisan('books:fetch-covers')->assertSuccessful();

        $this->assertSame('covers/found-book.jpg', $found->fresh()->cover);
        Storage::disk('public')->assertExists('covers/found-book.jpg');
        $this->assertSame('images/covers/lost-book.svg', $lost->fresh()->cover);
        $this->assertSame('covers/my-own.jpg', $uploaded->fresh()->cover);   // hand-uploaded covers are never replaced
    }
}
