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

        @forelse ($post->comments as $comment)
            <div class="card mb-2">
                <div class="card-body">
                    <strong>{{ $comment->user->name }}</strong>
                    <span class="text-muted small">{{ $comment->created_at->diffForHumans() }}</span>
                    <p class="mb-0">{{ $comment->body }}</p>
                </div>
            </div>
        @empty
            <p class="text-muted">No comments yet.</p>
        @endforelse
    </div>
@endsection