<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = $request->user()->posts()->with('category')->latest()->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.form', ['post' => new Post, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(PostRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(6));
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $request->user()->posts()->create($data);

        return redirect()->route('my.posts.index')->with('success', 'Post created.');
    }

    public function edit(Post $post)
    {
        Gate::authorize('update', $post);

        return view('posts.form', ['post' => $post, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(PostRequest $request, Post $post)
    {
        $data = $request->validated();
        $data['published_at'] = $data['status'] === 'published' ? ($post->published_at ?? now()) : null;

        $post->update($data);

        return redirect()->route('my.posts.index')->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return redirect()->route('my.posts.index')->with('success', 'Post deleted.');
    }
}