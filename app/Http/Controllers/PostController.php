<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $posts = $user->posts()->with('category')->withCount('comments')->latest()->paginate(10);
        $stats = [
            'My Posts' => $user->posts()->count(),
            'Published' => $user->posts()->where('status', 'published')->count(),
            'Drafts' => $user->posts()->where('status', 'draft')->count(),
            'Comments' => Comment::whereHas('post', fn ($q) => $q->where('user_id', $user->id))->count(),
        ];

        return view('posts.index', compact('posts', 'stats'));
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

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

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

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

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