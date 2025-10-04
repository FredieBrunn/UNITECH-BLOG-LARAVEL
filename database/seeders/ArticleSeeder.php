<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Article::create([
            'title' => 'The Rise of AI in Everyday Life',
            'content' => 'Artificial Intelligence (AI) is becoming an integral part of our daily lives, from virtual assistants to personalized recommendations. This article explores the various applications of AI and its impact on society.',
            'slug' => 'the-rise-of-ai-in-everyday-life',
            'image' => 'ai.jpg',
            'author_id' => 1,
            'category_id' => 1,
        ]);
        Article::create([
            'title' => '10 Tips for a Healthier Lifestyle',
            'content' => 'Living a healthier lifestyle doesn\'t have to be complicated. Here are 10 simple tips to help you improve your overall well-being, from eating balanced meals to staying active.',
            'slug' => '10-tips-for-a-healthier-lifestyle',
            'image' => 'healthy_lifestyle.jpg',
            'author_id' => 2,
            'category_id' => 3,
        ]);
    }
}
