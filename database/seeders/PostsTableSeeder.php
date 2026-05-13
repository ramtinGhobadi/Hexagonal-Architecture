<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;

class PostsTableSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $categories = Category::pluck('id')->toArray();
        $tags = Tag::pluck('id')->toArray();

        for ($i = 1; $i <= 5; $i++) {
            $post = Post::create([
                'user_id' => $user->id,
                'title' => "مقاله تستی شماره $i",
                'slug' => "test-post-$i",
                'excerpt' => "این خلاصه‌ای کوتاه از مقاله شماره $i است.",
                'content' => "این یک متن تستی برای مقاله شماره $i است. هدف از این متن بررسی قالب و ظاهر سایت فارسی است. محتوای تستی کمک می‌کند تا چیدمان، سئو، عنوان و تگ‌ها را بهتر تنظیم کنیم.",
                'status' => 'published',
                'published_at' => now(),
                'views_count' => rand(50, 500),
            ]);

            $post->categories()->attach(array_rand(array_flip($categories), 1));
            $post->tags()->attach(array_rand(array_flip($tags), 2));
        }
    }
}
