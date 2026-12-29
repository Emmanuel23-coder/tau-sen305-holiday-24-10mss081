@extends('layouts.app')

@section('content')
    <div class="hero text-center p-5 mb-4">
        <h1 class="fw-bold">Welcome to <span class="text-primary">Blogify</span></h1>
        <p class="text-muted">Discover stories, ideas and insights from our community.</p>
        <form action="{{ route('home') }}" class="d-flex gap-2 mx-auto" style="max-width: 500px">
            <input type="hidden" name="category" value="{{ $category }}">
            <input name="search" value="{{ $search }}" class="form-control" placeholder="Search posts...">
            <button class="btn btn-primary">Search</button>
        </form>
    </div>

<div id="categories" class="d-flex flex-wrap gap-2 mb-4">        <a href="{{ route('home') }}" class="btn btn-sm {{ $category ? 'btn-outline-primary' : 'btn-primary' }}">All</a>
        @foreach ($categories as $item)
            <a href="{{ route('home', ['category' => $item->slug, 'search' => $search]) }}"
               class="btn btn-sm {{ $category === $item->slug ? 'btn-primary' : 'btn-outline-primary' }}">{{ $item->name }}</a>
        @endforeach
    </div>

    <h5 class="fw-bold mb-3">Latest Posts</h5>
    <div class="row g-4 mb-4">
        @forelse ($posts as $post)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
@if ($post->image)
    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-100 object-fit-cover" style="height: 180px">
@else
    <div class="cover c{{ $post->category_id % 4 }}">{{ substr($post->category->name, 0, 1) }}</div>
@endif                    <div class="card-body">
                        <span class="badge text-bg-primary">{{ $post->category->name }}</span>
                        <h5 class="mt-2"><a href="{{ route('posts.show', $post) }}" class="text-decoration-none text-dark">{{ $post->title }}</a></h5>
                        <p class="text-muted small mb-0">{{ Str::limit($post->body, 100) }}</p>
                    </div>
                    <div class="card-footer bg-white small d-flex justify-content-between">
                        <strong>{{ $post->user->name }}</strong>
                        <span class="text-muted">{{ $post->published_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">No posts found.</p>
        @endforelse
    </div>

    {{ $posts->links('pagination::bootstrap-5') }}
@endsection