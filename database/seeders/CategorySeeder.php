<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Index',
                'slug' => 'index',
                'type' => 'index'
            ],
            [
                'name' => 'Tech',
                'slug' => 'tech',
                'type' => 'tech'
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'type' => 'fashion'
            ]
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
} 