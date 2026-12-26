@extends('layouts.app')
@section('title', 'Loans')
@section('content')
    <h1>{{ auth()->user()->isAdmin() ? 'All loans' : 'My loans' }}</h1>

    <p class="result-count"><small>Late books cost ₱{{ \App\Models\Loan::FINE_PER_DAY }} per day after the due date.</small></p>

    <div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Book</th>
                @if (auth()->user()->isAdmin())
                    <th>Borrower</th>
                @endif
                <th>Borrowed</th>
                <th>Due</th>
                <th>Status</th>
                <th>Fine</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td><a class="loan-book" href="{{ route('books.show', $loan->book) }}"><x-cover :book="$loan->book" /> {{ $loan->book->title }}</a></td>
                    @if (auth()->user()->isAdmin())
                        <td>{{ $loan->user->name }}</td>
                    @endif
                    <td>{{ $loan->borrowed_at->format('M j, Y') }}</td>
                    <td>{{ $loan->due_at->format('M j, Y') }}</td>
                    <td>
                        @if ($loan->returned_at)
                            <span class="badge badge-done">Returned {{ $loan->returned_at->format('M j, Y') }}</span>
                        @elseif ($loan->isOverdue())
                            <span class="badge badge-late">Overdue</span>
                        @else
                            <span class="badge badge-out">On loan</span>
                        @endif
                    </td>
                    <td>{{ $loan->fine() > 0 ? '₱' . number_format($loan->fine()) : '-' }}</td>
                    <td>
                        @unless ($loan->returned_at)
                            <form method="POST" action="{{ route('loans.return', $loan) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Return</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No loans yet. <a href="{{ route('books.index') }}">Browse the books</a>.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    {{ $loans->links('pagination::bootstrap-4') }}
@endsection
