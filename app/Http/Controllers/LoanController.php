<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    private const LOAN_DAYS = 7;
    private const MAX_OPEN_LOANS = 3;

    // "My loans" for a normal user, every loan for an admin.
    public function index(Request $request)
    {
        $user = $request->user();

        $loans = Loan::with(['book', 'user'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->orderByRaw('returned_at is not null')   // open loans first
            ->orderBy('due_at')
            ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function store(Request $request, Book $book)
    {
        $user = $request->user();

        if ($user->loans()->whereNull('returned_at')->count() >= self::MAX_OPEN_LOANS) {
            return back()->with('error', 'You can only borrow ' . self::MAX_OPEN_LOANS . ' books at a time.');
        }

        if ($user->loans()->whereNull('returned_at')->where('due_at', '<', today())->exists()) {
            return back()->with('error', 'Return your overdue books before borrowing another.');
        }

        try {
            Loan::create([
                'book_id' => $book->id,
                'user_id' => $user->id,
                'borrowed_at' => today(),
                'due_at' => today()->addDays(self::LOAN_DAYS),
                'active_book_id' => $book->id,
            ]);
        } catch (UniqueConstraintViolationException) {
            return back()->with('error', 'Sorry, that book was just borrowed by someone else.');
        }

        return back()->with('success', 'You borrowed "' . $book->title . '". Please return it by '
            . today()->addDays(self::LOAN_DAYS)->format('M j, Y') . '.');
    }

    public function update(Request $request, Loan $loan)
    {
        $user = $request->user();

        // Only the borrower or an admin may return a book.
        abort_unless($user->isAdmin() || $loan->user_id === $user->id, 403);

        if ($loan->returned_at !== null) {
            return back()->with('error', 'That book was already returned.');
        }

        $loan->update(['returned_at' => today(), 'active_book_id' => null]);

        return back()->with('success', 'Book returned. Thank you!');
    }
}
