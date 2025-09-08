<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = [
            'Tech', 'Finance', 'Politics', 'Economy', 'Beauty',
            'Food', 'Home', 'Garden', 'Cars', 'Lifestyle', 'Hobby'
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category]);
        }

        $categoryIds = Category::pluck('id')->all();

        // Step 2: Seed users with posts, categories, and comments
        User::factory(10)->create()->each(function ($user) use ($categoryIds) {
            $posts = Post::factory(5)->for($user, 'author')->create();

            $posts->each(function ($post) use ($categoryIds) {
                // Step 3: Attach random categories (1–3 per post)
                $randomCategories = collect($categoryIds)
                    ->random(rand(1, 3))
                    ->toArray();
                $post->categories()->attach($randomCategories);

                // Step 4: Add random number of comments (0–5 per post)
                Comment::factory(rand(0, 5))->create([
                    'post_id' => $post->id,
                ]);
            });
        });
    }
}
