@extends('layouts.app')

@section('content')
<div class="mx-auto" style="max-width: 800px">
    <h3 class="fw-bold mb-3">{{ $post->exists ? 'Edit Post' : 'Create New Post' }}</h3>

    <form method="POST" enctype="multipart/form-data" class="card card-body p-4 shadow-sm"
          action="{{ $post->exists ? route('my.posts.update', $post) : route('my.posts.store') }}">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif

        @if ($errors->any())
            <div class="alert alert-danger small">{{ $errors->first() }}</div>
        @endif

        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Title</label>
                <input name="title" value="{{ old('title', $post->title) }}" class="form-control" placeholder="Enter post title">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">Select category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <label class="form-label fw-semibold">Featured Image (optional, max 2 MB)</label>
        @if ($post->image)
            <img src="{{ $post->image_url }}" alt="Current image" class="rounded mb-2 object-fit-cover" style="width: 200px; height: 120px">
        @endif
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control mb-3">

        <label class="form-label fw-semibold">Content</label>
        <textarea name="body" rows="10" class="form-control mb-4" placeholder="Write your post content here...">{{ old('body', $post->body) }}</textarea>

        <div class="d-flex flex-row-reverse justify-content-between">
            <button name="status" value="published" class="btn btn-primary">Publish Post</button>
            <button name="status" value="draft" class="btn btn-outline-secondary">Save as Draft</button>
        </div>
    </form>
</div>
@endsection