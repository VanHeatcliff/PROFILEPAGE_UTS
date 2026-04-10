<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title'        => 'Optimasi Query dengan Eager Loading & Query Scopes',
                'slug'         => 'optimasi-query-eager-loading',
                'excerpt'      => 'Cara menghindari masalah N+1 query di Laravel dengan teknik eager loading.',
                'content'      => '## Pendahuluan\n\nN+1 problem adalah salah satu masalah performa...',
                'category'     => 'Laravel',
                'reading_time' => 8,
                'is_published' => true,
                'published_at' => now()->subDays(7),
            ],
            [
                'title'        => 'Membangun REST API yang Aman dengan Laravel Sanctum',
                'slug'         => 'rest-api-laravel-sanctum',
                'excerpt'      => 'Panduan lengkap mengamankan API Laravel menggunakan Sanctum.',
                'content'      => '## Apa itu Sanctum?\n\nLaravel Sanctum menyediakan...',
                'category'     => 'API',
                'reading_time' => 12,
                'is_published' => true,
                'published_at' => now()->subDays(21),
            ],
            [
                'title'        => 'Deploy Laravel ke VPS dengan Docker, Nginx & GitHub Actions',
                'slug'         => 'deploy-laravel-docker-nginx',
                'excerpt'      => 'Setup CI/CD pipeline untuk deploy Laravel secara otomatis ke VPS.',
                'content'      => '## Persiapan VPS\n\nPastikan VPS sudah terinstall Docker...',
                'category'     => 'DevOps',
                'reading_time' => 15,
                'is_published' => true,
                'published_at' => now()->subDays(35),
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}