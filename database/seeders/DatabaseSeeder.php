<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Technology', 'Travel', 'Lifestyle', 'Business', 'Health', 'Education'] as $name) {
            Category::create(['name' => $name, 'slug' => Str::slug($name)]);
        }

        $users = User::factory(3)->create();
        $users->push(User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']));

        Post::factory(20)->recycle($users)->create();
        Post::factory(4)->recycle($users)->create(['status' => 'draft', 'published_at' => null]);

        Comment::factory(40)->recycle($users)->recycle(Post::published()->get())->create();
    }
}