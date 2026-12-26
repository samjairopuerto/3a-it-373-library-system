<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Loan;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin Tester',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        User::factory()->create([
            'name' => 'Staff Tester',
            'email' => 'staff@example.com',
            'role' => 'staff',
        ]);


        $this->call([CategorySeeder::class, BookSeeder::class]);

        // Sample loans: one on time, one overdue (fine), one already returned.
        $staff = User::where('email', 'staff@example.com')->first();
        $books = Book::whereIn('title', ['Noli Me Tangere', 'Clean Code', 'The Hobbit'])->get()->sortBy('id')->values();
        $loans = [
            [$books[0], today()->subDays(2), today()->addDays(5), null],
            [$books[1], today()->subDays(12), today()->subDays(5), null],
            [$books[2], today()->subDays(10), today()->subDays(3), today()->subDays(4)],
        ];
        foreach ($loans as [$book, $borrowed, $due, $returned]) {
            Loan::create([
                'book_id' => $book->id, 'user_id' => $staff->id,
                'borrowed_at' => $borrowed, 'due_at' => $due, 'returned_at' => $returned,
                'active_book_id' => $returned ? null : $book->id,
            ]);
        }
    }
}
