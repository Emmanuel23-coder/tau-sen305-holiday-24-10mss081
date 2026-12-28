@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>My Posts</h3>
        <a href="{{ route('my.posts.create') }}" class="btn btn-primary">New Post</a>
    </div>

    <div class="table-responsive">
        <table class="table bg-white align-middle">
            <tr><th>Title</th><th>Category</th><th>Status</th><th>Actions</th></tr>
            @forelse ($posts as $post)
                <tr>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->category->name }}</td>
                    <td>{{ ucfirst($post->status) }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('my.posts.edit', $post) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('my.posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted">You have no posts yet.</td></tr>
            @endforelse
        </table>
    </div>

    {{ $posts->links('pagination::bootstrap-5') }}
@endsection