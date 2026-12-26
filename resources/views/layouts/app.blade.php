<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library System') · Library System</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>

<body>
    <header class="site-header">
        <div class="container bar">
            <a class="brand" href="{{ route('home') }}"><span class="brand-mark">📚</span> Library System</a>
            <ul class="site-nav">
                <li><a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a></li>
                <li><a href="{{ route('books.index') }}" @class(['active' => request()->routeIs('books.*')])>Books</a></li>
                @auth
                    <li><a href="{{ route('loans.index') }}" @class(['active' => request()->routeIs('loans.*')])>{{ auth()->user()->isAdmin() ? 'All loans' : 'My loans' }}</a></li>
                    @if (auth()->user()->isAdmin())
                        <li><a href="{{ route('categories.index') }}" @class(['active' => request()->routeIs('categories.*')])>Categories</a></li>
                    @endif
                @endauth
            </ul>
            <div class="user-area">
                @auth
                    <span>{{ auth()->user()->name }} <span class="role-tag">{{ auth()->user()->role }}</span></span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-small btn-outline-light">Sign out</button>
                    </form>
                @else
                    <a class="plain" href="{{ route('login') }}">Sign in</a>
                    <a href="{{ route('register') }}" role="button" class="btn-small">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <article role="status" class="flash alert-success">{{ session('success') }}</article>
        @endif
        @if (session('error'))
            <article role="alert" class="flash alert-error">{{ session('error') }}</article>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">Library System · IT 373-3A</footer>
</body>

</html>
