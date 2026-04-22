<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Cow', 'slug' => 'cow', 'icon' => '🐄'],
            ['name' => 'Goat', 'slug' => 'goat', 'icon' => '🐐'],
            ['name' => 'Sheep', 'slug' => 'sheep', 'icon' => '🐑'],
            ['name' => 'Camel', 'slug' => 'camel', 'icon' => '🐪'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
