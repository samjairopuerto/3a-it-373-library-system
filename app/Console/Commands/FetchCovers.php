<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Looks each book up on Open Library (https://openlibrary.org) and saves the
 * cover image it lists. Books it cannot find keep their generated cover.
 * Run on your own computer: php artisan books:fetch-covers
 */
class FetchCovers extends Command
{
    protected $signature = 'books:fetch-covers
                            {--force : Also replace covers that were uploaded by hand}
                            {--limit=0 : Only process this many books (0 = all)}';

    protected $description = 'Download real book covers from Open Library';

    public function handle(): int
    {
        $books = Book::orderBy('id')
            ->when(! $this->option('force'), fn ($q) => $q->where(
                fn ($w) => $w->whereNull('cover')->orWhere('cover', 'like', 'images/%')
            ))
            ->when((int) $this->option('limit') > 0, fn ($q) => $q->limit((int) $this->option('limit')))
            ->get();

        $found = 0;
        $missing = [];

        foreach ($books as $book) {
            try {
                $path = $this->fetch($book);
            } catch (ConnectionException) {
                $this->error('Cannot reach Open Library. Check your internet connection and try again.');

                return self::FAILURE;
            }

            if ($path) {
                $book->update(['cover' => $path]);
                $found++;
                $this->line("  ok        {$book->title}");
            } else {
                $missing[] = $book->title;
                $this->line("  not found {$book->title}");
            }

            usleep(300_000);   // be polite to the free service
        }

        $this->info("Done: {$found} cover(s) downloaded, " . count($missing) . ' kept the generated cover.');

        return self::SUCCESS;
    }

    // Returns the stored path (relative to the public disk) or null.
    private function fetch(Book $book): ?string
    {
        // "Percy Jackson: The Lightning Thief" is listed as "The Lightning Thief".
        $titles = array_unique([$book->title, trim(Str::after($book->title, ': '))]);
        $author = trim(preg_split('/\s+and\s+|,|\s+et al\./i', $book->author)[0]);

        foreach ($titles as $title) {
            $search = $this->http()->get('https://openlibrary.org/search.json', [
                'title' => $title, 'author' => $author, 'limit' => 5, 'fields' => 'title,cover_i',
            ]);

            $coverId = collect($search->json('docs', []))->pluck('cover_i')->filter()->first();
            if (! $coverId) {
                continue;
            }

            // default=false makes Open Library answer 404 instead of a blank picture.
            $image = $this->http()->get("https://covers.openlibrary.org/b/id/{$coverId}-L.jpg", ['default' => 'false']);

            if ($image->successful() && str_starts_with((string) $image->header('Content-Type'), 'image/') && strlen($image->body()) > 2000) {
                $path = 'covers/' . Str::slug($book->title) . '.jpg';
                Storage::disk('public')->put($path, $image->body());

                return $path;
            }
        }

        return null;
    }

    private function http()
    {
        return Http::timeout(20)->retry(2, 500, throw: false)
            ->withUserAgent('LibrarySystemClassProject/1.0 (student project)');
    }
}
