<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Video; // موديل الفيديو
use Illuminate\Support\Str;

class VideosTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $videos = [
            [
                'title' => 'درس Laravel للمبتدئين',
                'description' => 'مقدمة في لارفيل',
                'youtube_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail' => 'thumbnails/laravel.jpg',
                'views_count' => 0,
            ],
            [
                'title' => 'درس jQuery و Ajax',
                'description' => 'شرح مبسط للتعامل مع Ajax',
                'youtube_link' => 'https://youtu.be/abc123xyz',
                'thumbnail' => 'thumbnails/jquery.jpg',
                'views_count' => 0,
            ],
            [
                'title' => 'شرح MySQL',
                'description' => 'كيفية التعامل مع قواعد البيانات',
                'youtube_link' => 'https://www.youtube.com/embed/xyz987',
                'thumbnail' => 'thumbnails/mysql.jpg',
                'views_count' => 0,
            ],
        ];

        foreach ($videos as $video) {
            Video::create($video);
        }
    }
}
