<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();
        $category = $request->string('category')->toString();

        $posts = Post::published()
            ->with(['user', 'category'])
            ->when($category, fn ($query) => $query->whereHas('category', fn ($q) => $q->where('slug', $category)))
            ->when($search, fn ($query) => $query->where(fn ($q) => $q
                ->where('title', 'like', "%{$search}%")
                ->orWhere('body', 'like', "%{$search}%")))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('home', compact('posts', 'categories', 'search', 'category'));
    }
       public function show(Post $post)
    {
        abort_unless($post->status === 'published', 404);

        $post->load(['user', 'category', 'comments' => fn ($q) => $q->with('user')->latest()]);
        $categories = Category::withCount(['posts' => fn ($q) => $q->published()])->orderBy('name')->get();
        $related = Post::published()->where('category_id', $post->category_id)
            ->whereKeyNot($post->id)->latest('published_at')->take(3)->get();

        return view('posts.show', compact('post', 'categories', 'related'));
    }
}