@extends('layouts.app')
@section('title', 'Categories')
@section('content')
    <h1>Categories</h1>

    <form class="narrow" style="margin:0 0 1.5rem" method="POST" action="{{ route('categories.store') }}">
        @csrf
        <label>New category
            <input type="text" name="name" value="{{ old('name') }}" @error('name') aria-invalid="true" @enderror>
        </label>
        @error('name')
            <small>{{ $message }}</small>
        @enderror
        <button type="submit">Add</button>
    </form>

    <div class="table-card">
    <table>
        <thead><tr><th>Name</th><th>Books</th><th></th></tr></thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->books_count }}</td>
                    <td>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
@endsection
