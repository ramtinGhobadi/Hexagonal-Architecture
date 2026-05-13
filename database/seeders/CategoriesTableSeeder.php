<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'تکنولوژی', 'slug' => 'technology'],
            ['name' => 'زندگی و موفقیت', 'slug' => 'life-success'],
            ['name' => 'فرهنگ و هنر', 'slug' => 'culture-art'],
            ['name' => 'سلامتی و تغذیه', 'slug' => 'health-food'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
