<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::create([
            'name' => 'John Doe',
            'bio' => 'John is a tech enthusiast and writer with over 10 years of experience in the industry.',
            'avatar' => 'john_doe.jpg',
            'email' => 'john.doe@example.com',
        ]);

        Author::create([
            'name' => 'Jane Smith',
            'bio' => 'Jane is a health and wellness expert who loves sharing tips for a balanced lifestyle.',
            'avatar' => 'jane_smith.jpg',
            'email' => 'jane.smith@example.com',
        ]);
    }
}
