@extends('layouts.app')

@section('content')
<div class="row g-4">
    <aside class="col-md-3 col-lg-2">
        <div class="card card-body p-2">
            <a href="{{ route('my.posts.index') }}" class="btn btn-primary text-start mb-1"><i class="bi bi-grid me-2"></i>Dashboard</a>
            <a href="{{ route('my.posts.create') }}" class="btn btn-light text-start mb-1"><i class="bi bi-plus-square me-2"></i>Create Post</a>
            <a href="{{ route('home') }}" class="btn btn-light text-start"><i class="bi bi-house me-2"></i>View Blog</a>
        </div>
    </aside>
    <div class="col-md-9 col-lg-10">
    <div class="d-flex justify-content-between mb-3">
        <h3 class="fw-bold">Dashboard</h3>
        <a href="{{ route('my.posts.create') }}" class="btn btn-primary">+ Create Post</a>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($stats as $label => $value)
            <div class="col-6 col-md-3">
                <div class="card card-body"><span class="text-muted small">{{ $label }}</span><h3 class="mb-0">{{ $value }}</h3></div>
            </div>
        @endforeach
    </div>

    <div class="card table-responsive mb-3">
        <table class="table align-middle mb-0">
            <tr><th>Title</th><th>Status</th><th>Comments</th><th>Actions</th></tr>
            @forelse ($posts as $post)
                <tr>
                    <td>{{ $post->title }}<div class="small text-muted">{{ $post->category->name }}</div></td>
                    <td><span class="badge {{ $post->status === 'published' ? 'text-bg-success' : 'text-bg-warning' }}">{{ ucfirst($post->status) }}</span></td>
                    <td>{{ $post->comments_count }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('my.posts.edit', $post) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('my.posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted">You have no posts yet.</td></tr>
            @endforelse
        </table>
    </div>

    {{ $posts->links('pagination::bootstrap-5') }}
        </div>
</div>
@endsection