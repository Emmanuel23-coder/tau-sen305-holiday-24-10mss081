<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = collect([
            'Tobi Adeyinka' => 'test@example.com',            'Amina Bello' => 'amina@example.com',
            'Daniel Okafor' => 'daniel@example.com',
            'Grace Adewale' => 'grace@example.com',
        ])->map(fn ($email, $name) => User::factory()->create(compact('name', 'email')))->values();

        $content = [
            'Technology' => [
                'Getting Started with Laravel' => "Laravel is a PHP framework that handles routing, database access and templates for you. This lets you spend more time on the features of your app.\n\nStart with a small project, such as a blog. Learn routes, controllers and views first, then move on to Eloquent.",
                'Why Version Control Matters' => "Git keeps a history of every change you make. If something breaks, you can look back and see exactly what changed.\n\nCommit small pieces of work often and write clear messages. Your teammates and your future self will thank you.",
            ],
            'Travel' => [
                'A Weekend at Olumo Rock' => "Olumo Rock in Abeokuta is a good choice for a short trip. The climb rewards you with a wide view of the city.\n\nWear comfortable shoes, carry water and go early in the day, before the sun gets hot.",
                'Packing Light for a Short Trip' => "A small bag makes travel easier. Choose clothes that match each other so you can wear them more than once.\n\nWrite a list before you pack. It stops you from carrying things you will never use.",
            ],
            'Lifestyle' => [
                'Building a Morning Routine' => "A good morning routine does not need to be long. Start with one or two habits, such as making your bed and planning your day.\n\nKeep it simple for a few weeks before adding anything new.",
                'Finding Time to Read' => "Many people want to read more but feel too busy. Ten pages a day is a realistic goal.\n\nKeep a book close by and read while waiting, instead of scrolling on your phone.",
            ],
            'Business' => [
                'Starting a Small Business as a Student' => "Look for a problem that people around you already have. Printing, design and phone accessories are common places to start.\n\nBegin small, record every sale and listen to your customers.",
                'How to Keep a Simple Budget' => "A budget shows where your money goes. Write down what comes in, then list your expenses.\n\nReview it every week and set something aside for emergencies.",
            ],
            'Health' => [
                'The Value of Good Sleep' => "Sleep helps you concentrate and remember what you learn. Staying up all night before an exam often does more harm than good.\n\nTry to sleep and wake at about the same time each day.",
                'Staying Active on a Busy Schedule' => "Exercise does not require a gym. A brisk walk between classes or a short workout at home counts.\n\nChoose something you enjoy, because you are more likely to keep doing it.",
            ],
            'Education' => [
                'Study Smarter with Active Recall' => "Reading notes again and again feels useful, but testing yourself works better. Close the book and try to explain the idea.\n\nCheck what you missed, then try again a few days later.",
                'Learning to Code Through Projects' => "Tutorials are a good start, but projects teach you how the pieces fit together. You will meet errors and learn to solve them.\n\nBuild something you care about and improve it step by step.",
            ],
        ];

        foreach ($content as $categoryName => $posts) {
            $category = Category::create(['name' => $categoryName, 'slug' => Str::slug($categoryName)]);

            foreach ($posts as $title => $body) {
                Post::factory()->create([
                    'user_id' => $users->random()->id,
                    'category_id' => $category->id,
                    'title' => $title,
                    'slug' => Str::slug($title),
                    'body' => $body,
                    'image' => Storage::disk('public')->putFile('posts', new File(database_path('seeders/images/' . Str::slug($categoryName) . (array_key_first($posts) === $title ? '' : '-2') . '.jpg'))),                ]);
            }
        }

        Post::factory()->create([
            'user_id' => $users->first()->id,
            'category_id' => Category::first()->id,
            'title' => 'My Draft on Web Security',
            'slug' => 'my-draft-on-web-security',
            'body' => 'Notes on passwords, tokens and input validation. This post is not finished yet.',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $comments = [
            'Great post, this was very helpful.',
            'Thanks for sharing. I will try this.',
            'I had not thought of it that way before.',
            'Simple and clear. Well done!',
            'Could you write more about this topic?',
        ];

        foreach (Post::published()->get() as $post) {
            foreach (collect($comments)->random(2) as $body) {
                Comment::factory()->create([
                    'post_id' => $post->id,
                    'user_id' => $users->random()->id,
                    'body' => $body,
                ]);
            }
        }
    }
}