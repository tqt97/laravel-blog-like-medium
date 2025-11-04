<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // Create categories & tags
        $categories = Category::factory(5)->create();
        $tags = Tag::factory(10)->create();

        // Create posts (assign random categories & tags)
        Post::factory(20)
            ->create()
            ->each(function ($post) use ($tags, $categories) {
                $post->categories()->attach($categories->random(rand(1, 3))->pluck('id'));
                $post->tags()->attach($tags->random(rand(1, 4))->pluck('id'));
                Comment::factory(rand(2, 5))->create(['post_id' => $post->id]);
            });

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
