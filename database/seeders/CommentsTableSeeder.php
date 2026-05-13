<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comment;
use App\Models\Post;

class CommentsTableSeeder extends Seeder
{
    public function run(): void
    {
        $posts = Post::all();

        foreach ($posts as $post) {
            Comment::create([
                'post_id' => $post->id,
                'name' => 'کاربر تستی',
                'email' => 'test@example.com',
                'content' => 'این یک نظر تستی برای بررسی بخش دیدگاه‌ها است.',
                'status' => 'approved',
            ]);
        }
    }
}
