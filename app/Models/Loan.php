<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = ['book_id', 'user_id', 'borrowed_at', 'due_at', 'returned_at', 'active_book_id'];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date',
            'due_at' => 'date',
            'returned_at' => 'date',
        ];
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public const FINE_PER_DAY = 5;   // pesos per late day

    // Late days: so far for an open loan, final for a returned one.
    public function daysLate(): int
    {
        $end = $this->returned_at ?? today();

        return $end->gt($this->due_at) ? (int) $this->due_at->diffInDays($end) : 0;
    }

    public function fine(): int
    {
        return $this->daysLate() * self::FINE_PER_DAY;
    }

    // A loan is overdue when it is still open and its due date has passed.
    public function isOverdue(): bool
    {
        return $this->returned_at === null && $this->due_at->lt(today());
    }
}
