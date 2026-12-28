<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Blogify')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">Blogify</a>
      <div class="d-flex gap-2 align-items-center">
    @auth
    <a href="{{ route('my.posts.index') }}" class="btn btn-sm btn-link">My Posts</a>
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-secondary">Logout</button>
        </form>
    @else
        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Login</a>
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
</body>
</html>