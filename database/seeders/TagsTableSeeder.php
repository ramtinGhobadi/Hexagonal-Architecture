<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagsTableSeeder extends Seeder
{
    public function run(): void
    {
        $tags = ['انگیزشی', 'علمی', 'الهام‌بخش', 'مقاله روز', 'تکنولوژی نو'];

        foreach ($tags as $tag) {
            Tag::create([
                'name' => $tag,
                'slug' => \Str::slug($tag, '-'),
            ]);
        }
    }
}
