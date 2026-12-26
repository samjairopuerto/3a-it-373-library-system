<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;

class HomeController extends Controller
{
    // Home page: library statistics and the latest activity.
    public function __invoke()
    {
        $openLoans = Loan::whereNull('returned_at');

        return view('home', [
            'totalBooks' => Book::count(),
            'borrowed' => (clone $openLoans)->count(),
            'overdue' => (clone $openLoans)->where('due_at', '<', today())->count(),
            'categoryCount' => \App\Models\Category::count(),
            'categories' => \App\Models\Category::withCount('books')->orderBy('name')->get(),
            'recent' => Loan::with(['book', 'user'])->latest('id')->limit(5)->get(),
            'newest' => Book::with(['category', 'activeLoan'])->latest('id')->limit(6)->get(),
        ]);
    }
}
