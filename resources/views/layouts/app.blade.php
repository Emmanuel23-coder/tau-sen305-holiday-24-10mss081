<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Blogify')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
 <style>
        :root { --bs-primary-rgb: 79,70,229; --bs-link-color-rgb: 79,70,229; --bs-link-hover-color-rgb: 67,56,202; }
        body { background: #fafaff; }
        .btn-primary { --bs-btn-bg: #4f46e5; --bs-btn-border-color: #4f46e5; --bs-btn-hover-bg: #4338ca; --bs-btn-hover-border-color: #4338ca; --bs-btn-active-bg: #4338ca; }
        .btn-outline-primary { --bs-btn-color: #4f46e5; --bs-btn-border-color: #c7d2fe; --bs-btn-hover-bg: #4f46e5; --bs-btn-active-bg: #4f46e5; }
        .card { border-color: #eceef5; border-radius: 12px; overflow: hidden; }
        .hero { background: #f1effe; border-radius: 16px; }
        .cover { height: 150px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 3rem; font-weight: 700; }
        .c0 { background: linear-gradient(135deg, #4f46e5, #a78bfa); }
        .c1 { background: linear-gradient(135deg, #0d9488, #5eead4); }
        .c2 { background: linear-gradient(135deg, #d97706, #fcd34d); }
        .c3 { background: linear-gradient(135deg, #db2777, #f9a8d4); }
        .pagination { --bs-pagination-active-bg: #4f46e5; --bs-pagination-active-border-color: #4f46e5; --bs-pagination-color: #4f46e5; }
    </style>
</head>
<body>
    <nav class="navbar bg-white border-bottom">
        <div class="container gap-2">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">Blogify</a>
            <a href="{{ route('home') }}" class="btn btn-sm btn-link text-decoration-none {{ request()->routeIs('home') ? 'fw-bold' : 'text-dark' }}">Home</a>
<a href="{{ route('home') }}#categories" class="btn btn-sm btn-link text-decoration-none text-dark">Categories</a>
            <form action="{{ route('home') }}" class="d-none d-md-block">
                <input name="search" class="form-control form-control-sm" placeholder="Search posts...">
            </form>
            <div class="d-flex flex-wrap gap-2 align-items-center ms-auto">
                @auth
                    <a href="{{ route('my.posts.index') }}" class="btn btn-sm btn-link">Dashboard</a>
                    <span class="small fw-semibold">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-link">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
    <footer class="border-top bg-white py-3 text-center small text-muted">
    &copy; {{ date('Y') }} Blogify. All rights reserved.
</footer>
</body>
</html>