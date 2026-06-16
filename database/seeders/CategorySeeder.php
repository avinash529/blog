<?php
// database/seeders/CategorySeeder.php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Tech articles'],
            ['name' => 'Laravel',    'slug' => 'laravel',    'description' => 'Laravel articles'],
            ['name' => 'PHP',        'slug' => 'php',        'description' => 'PHP articles'],
            ['name' => 'JavaScript', 'slug' => 'javascript', 'description' => 'JS articles'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}