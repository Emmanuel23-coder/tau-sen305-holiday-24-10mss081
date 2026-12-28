@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ $post->exists ? route('my.posts.update', $post) : route('my.posts.store') }}"
          class="card card-body mx-auto" style="max-width: 700px">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif

        <h3>{{ $post->exists ? 'Edit Post' : 'New Post' }}</h3>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <input name="title" value="{{ old('title', $post->title) }}" class="form-control mb-2" placeholder="Title">

        <select name="category_id" class="form-select mb-2">
            <option value="">Select category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>

        <textarea name="body" rows="8" class="form-control mb-2" placeholder="Write your post...">{{ old('body', $post->body) }}</textarea>

        <select name="status" class="form-select mb-3">
            <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
        </select>

        <button class="btn btn-primary">Save</button>
    </form>
@endsection