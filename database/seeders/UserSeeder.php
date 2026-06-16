<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@blog.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Author
        User::create([
            'name'     => 'Author User',
            'email'    => 'author@blog.com',
            'password' => Hash::make('password'),
            'role'     => 'author',
        ]);

        // Reader
        User::create([
            'name'     => 'Reader User',
            'email'    => 'reader@blog.com',
            'password' => Hash::make('password'),
            'role'     => 'reader',
        ]);
    }
}