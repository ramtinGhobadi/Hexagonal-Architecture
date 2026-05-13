<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ad;

class AdsTableSeeder extends Seeder
{
    public function run(): void
    {
        $ads = [
            [
                'title' => 'تبلیغ ویژه لپ‌تاپ',
                'image_url' => '/images/ads/laptop.jpg',
                'link_url' => 'https://example.com/laptop',
                'position' => 'sidebar',
                'status' => 'active',
            ],
            [
                'title' => 'پیشنهاد ویژه کتاب‌خوان‌ها',
                'image_url' => '/images/ads/books.jpg',
                'link_url' => 'https://example.com/books',
                'position' => 'footer',
                'status' => 'active',
            ],
        ];

        foreach ($ads as $ad) {
            Ad::create($ad);
        }
    }
}
