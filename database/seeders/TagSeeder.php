<?php
// database/seeders/TagSeeder.php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run()
    {
        $tags = [
            ['name' => 'Laravel',    'slug' => 'laravel'],
            ['name' => 'PHP',        'slug' => 'php'],
            ['name' => 'MySQL',      'slug' => 'mysql'],
            ['name' => 'REST API',   'slug' => 'rest-api'],
            ['name' => 'Beginner',   'slug' => 'beginner'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }
}