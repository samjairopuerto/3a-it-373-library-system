<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryTest extends TestCase
{
    use RefreshDatabase;

    private function book(array $attrs = []): Book
    {
        return Book::create($attrs + ['title' => 'Test Book', 'author' => 'Someone', 'year' => 2000]);
    }

    private function user(string $role = 'staff'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    public function test_guests_can_browse_but_cannot_change_anything(): void
    {
        $book = $this->book();

        $this->get('/books')->assertOk();
        $this->get("/books/{$book->id}")->assertOk();
        $this->get('/books/create')->assertRedirect('/login');
        $this->post('/books', ['title' => 'x', 'author' => 'y'])->assertRedirect('/login');
        $this->delete("/books/{$book->id}")->assertRedirect('/login');
        $this->post("/books/{$book->id}/borrow")->assertRedirect('/login');
        $this->assertDatabaseHas('books', ['id' => $book->id]);
    }

    public function test_only_admins_can_delete_books(): void
    {
        $book = $this->book();

        $this->actingAs($this->user('staff'))->delete("/books/{$book->id}")->assertForbidden();
        $this->actingAs($this->user('admin'))->delete("/books/{$book->id}")->assertRedirect('/books');
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_category_and_search_filters_combine(): void
    {
        $fiction = Category::create(['name' => 'Fiction']);
        $ref = Category::create(['name' => 'Reference']);
        $this->book(['title' => 'Alpha Tale', 'category_id' => $fiction->id]);
        $this->book(['title' => 'Alpha Atlas', 'category_id' => $ref->id]);
        $this->book(['title' => 'Beta Tale', 'category_id' => $fiction->id]);

        $this->get("/books?search=Alpha&category={$fiction->id}")
            ->assertSee('Alpha Tale')->assertDontSee('Alpha Atlas')->assertDontSee('Beta Tale');
    }

    public function test_borrow_then_return_changes_availability(): void
    {
        $book = $this->book();
        $user = $this->user();

        $this->actingAs($user)->post("/books/{$book->id}/borrow")->assertSessionHas('success');
        $this->assertFalse($book->fresh()->isAvailable());
        $this->get('/books?status=borrowed')->assertSee('Test Book');
        $this->get('/books?status=available')->assertDontSee('Test Book');

        $loan = Loan::first();
        $this->actingAs($user)->patch("/loans/{$loan->id}/return")->assertSessionHas('success');
        $this->assertTrue($book->fresh()->isAvailable());
    }

    public function test_a_borrowed_book_cannot_be_borrowed_again(): void
    {
        $book = $this->book();
        $this->actingAs($this->user())->post("/books/{$book->id}/borrow");
        $this->actingAs($this->user())->post("/books/{$book->id}/borrow")->assertSessionHas('error');

        $this->assertSame(1, Loan::count());
    }

    public function test_borrow_limit_and_overdue_block(): void
    {
        $user = $this->user();
        foreach (range(1, 3) as $i) {
            $this->actingAs($user)->post('/books/' . $this->book(['title' => "B{$i}"])->id . '/borrow');
        }
        $extra = $this->book(['title' => 'Extra']);
        $this->actingAs($user)->post("/books/{$extra->id}/borrow")->assertSessionHas('error');
        $this->assertSame(3, Loan::count());

        $this->travel(8)->days();
        $other = $this->user();
        $first = $this->book(['title' => 'Old']);
        $this->actingAs($other)->post("/books/{$first->id}/borrow");
        $this->travel(8)->days();
        $next = $this->book(['title' => 'Next']);
        $this->actingAs($other)->post("/books/{$next->id}/borrow")->assertSessionHas('error');
    }

    public function test_users_cannot_return_other_peoples_books(): void
    {
        $book = $this->book();
        $this->actingAs($this->user())->post("/books/{$book->id}/borrow");
        $loan = Loan::first();

        $this->actingAs($this->user())->patch("/loans/{$loan->id}/return")->assertForbidden();
        $this->actingAs($this->user('admin'))->patch("/loans/{$loan->id}/return")->assertSessionHas('success');
    }

    public function test_home_page_shows_statistics(): void
    {
        $this->book(['title' => 'Home Book']);

        $this->get('/')->assertOk()->assertSee('Home Book')->assertSee('Overdue');
    }

    public function test_late_loans_get_a_fine(): void
    {
        $book = $this->book();
        $user = $this->user();
        $this->actingAs($user)->post("/books/{$book->id}/borrow");

        $this->travel(10)->days();   // due after 7 days, so 3 days late

        $loan = Loan::first();
        $this->assertSame(3, $loan->daysLate());
        $this->assertSame(15, $loan->fine());
        $this->actingAs($user)->get('/loans')->assertSee('₱15');
    }

    public function test_only_admins_manage_categories(): void
    {
        $this->actingAs($this->user('staff'))->post('/categories', ['name' => 'Science'])->assertForbidden();
        $admin = $this->user('admin');
        $this->actingAs($admin)->post('/categories', ['name' => 'Science'])->assertSessionHas('success');

        $category = Category::first();
        $this->book(['category_id' => $category->id]);
        $this->actingAs($admin)->delete("/categories/{$category->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['name' => 'Science']);
    }
}
