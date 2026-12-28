@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="mx-auto" style="max-width: 800px">
        <a href="{{ route('home') }}" class="text-decoration-none">&larr; Back to posts</a>

        <div class="mt-3">
            <span class="badge text-bg-primary">{{ $post->category->name }}</span>
            <h1 class="fw-bold mt-2">{{ $post->title }}</h1>
            <p class="text-muted">By {{ $post->user->name }} &bull; {{ $post->published_at->format('M d, Y') }}</p>
            <div>{!! nl2br(e($post->body)) !!}</div>
        </div>

        <hr class="my-4">

     <h5>Comments ({{ $post->comments->count() }})</h5>

@auth
    <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-3">
        @csrf
        <textarea name="body" class="form-control mb-2" placeholder="Write your comment..." required>{{ old('body') }}</textarea>
        @error('body')
            <div class="text-danger small mb-2">{{ $message }}</div>
        @enderror
        <button class="btn btn-primary btn-sm">Post Comment</button>
    </form>
@else
    <p><a href="{{ route('login') }}">Log in</a> to comment.</p>
@endauth

@forelse ($post->comments as $comment)
    <div class="card mb-2">
        <div class="card-body">
            <strong>{{ $comment->user->name }}</strong>
            <span class="text-muted small">{{ $comment->created_at->diffForHumans() }}</span>
            <p class="mb-1">{{ $comment->body }}</p>

            @can('delete', $comment)
                <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Delete this comment?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-link text-danger p-0">Delete</button>
                </form>
            @endcan
        </div>
    </div>
@empty
    <p class="text-muted">No comments yet.</p>
@endforelse
    </div>
@endsection