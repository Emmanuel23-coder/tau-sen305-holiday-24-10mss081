@extends('layouts.app')

@section('content')
    <div class="text-center py-4">
        <h1 class="fw-bold">Welcome to <span class="text-primary">Blogify</span></h1>
        <form action="{{ route('home') }}" class="d-flex gap-2 mx-auto mt-3" style="max-width: 500px">
            <input type="hidden" name="category" value="{{ $category }}">
            <input name="search" value="{{ $search }}" class="form-control" placeholder="Search posts...">
            <button class="btn btn-primary">Search</button>
        </form>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('home') }}" class="btn btn-sm {{ $category ? 'btn-outline-primary' : 'btn-primary' }}">All</a>
        @foreach ($categories as $item)
            <a href="{{ route('home', ['category' => $item->slug, 'search' => $search]) }}"
               class="btn btn-sm {{ $category === $item->slug ? 'btn-primary' : 'btn-outline-primary' }}">{{ $item->name }}</a>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        @forelse ($posts as $post)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <span class="badge text-bg-primary">{{ $post->category->name }}</span>
<h5 class="card-title mt-2"><a href="{{ route('posts.show', $post) }}" class="text-decoration-none text-dark">{{ $post->title }}</a></h5>                        <p class="card-text text-muted">{{ Str::limit($post->body, 100) }}</p>
                    </div>
                    <div class="card-footer bg-white small d-flex justify-content-between">
                        <span>{{ $post->user->name }}</span>
                        <span>{{ $post->published_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">No posts found.</p>
        @endforelse
    </div>

    {{ $posts->links('pagination::bootstrap-5') }}
@endsection