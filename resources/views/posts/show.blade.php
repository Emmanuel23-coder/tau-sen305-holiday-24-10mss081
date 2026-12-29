@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <span class="badge text-bg-primary">{{ $post->category->name }}</span>
        <h1 class="fw-bold mt-2">{{ $post->title }}</h1>
        <p class="text-muted small">By {{ $post->user->name }} &bull; {{ $post->published_at->format('M d, Y') }}</p>
@if ($post->image)
    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-100 object-fit-cover rounded-3 mb-3" style="height: 360px">
@endif        <div>{!! nl2br(e($post->body)) !!}</div>
        <hr class="my-4">

        <h5>Comments ({{ $post->comments->count() }})</h5>
        @auth
            <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-3">
                @csrf
                <textarea name="body" class="form-control mb-2" placeholder="Write your comment..." required>{{ old('body') }}</textarea>
                @error('body') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                <button class="btn btn-primary btn-sm">Post Comment</button>
            </form>
        @else
            <p><a href="{{ route('login') }}">Log in</a> to comment.</p>
        @endauth

        @forelse ($post->comments as $comment)
            <div class="card card-body mb-2">
                <div><strong>{{ $comment->user->name }}</strong> <span class="text-muted small">{{ $comment->created_at->diffForHumans() }}</span></div>
                <p class="mb-1">{{ $comment->body }}</p>
                @can('delete', $comment)
                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Delete this comment?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-link text-danger p-0">Delete</button>
                    </form>
                @endcan
            </div>
        @empty
            <p class="text-muted">No comments yet.</p>
        @endforelse
    </div>

    <div class="col-lg-4">
        <div class="card card-body mb-3">
            <h6 class="fw-bold">Categories</h6>
            @foreach ($categories as $item)
                <a href="{{ route('home', ['category' => $item->slug]) }}" class="d-flex justify-content-between text-decoration-none text-dark py-1">
                    {{ $item->name }} <span class="badge text-bg-light">{{ $item->posts_count }}</span>
                </a>
            @endforeach
        </div>
        <div class="card card-body">
            <h6 class="fw-bold">Related Posts</h6>
            @forelse ($related as $item)
                <a href="{{ route('posts.show', $item) }}" class="text-decoration-none py-1">{{ $item->title }}</a>
            @empty
                <span class="text-muted small">None yet.</span>
            @endforelse
        </div>
    </div>
</div>
@endsection