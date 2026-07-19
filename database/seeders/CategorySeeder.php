<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => ['ar' => 'تقنية', 'en' => 'Technology'],
                'slug' => ['ar' => 'تقنية', 'en' => 'technology'],
                'sort_order' => 1,
            ],
            [
                'name' => ['ar' => 'أعمال', 'en' => 'Business'],
                'slug' => ['ar' => 'أعمال', 'en' => 'business'],
                'sort_order' => 2,
            ],
            [
                'name' => ['ar' => 'أخبار', 'en' => 'News'],
                'slug' => ['ar' => 'أخبار', 'en' => 'news'],
                'sort_order' => 3,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
