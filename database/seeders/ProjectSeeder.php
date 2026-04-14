<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title'       => 'E-Commerce Catalog & Cart Engine',
                'slug'        => 'e-commerce-catalog-cart-engine',
                'description' => 'Membangun fondasi arsitektur backend untuk ritel pakaian. Berfokus pada desain database relasional untuk manajemen inventaris produk, logika keranjang belanja dinamis, dan manajemen sesi menggunakan pola arsitektur MVC.',
                'content'     => 'Deskripsi lengkap project...',
                'image'       => 'ecommerce.jpg',
                'tech_stack'  => ['Laravel', 'PHP', 'Tailwind CSS', 'MySQL'],
                'demo_url'    => null,
                'github_url'  => 'https://github.com/VanHeatcliff/LABDatabase_Finpro.git',
                'is_featured' => true,
                'order'       => 1,
            ],
            [
                'title'       => 'Chloris-AI: Plant Disease Detector',
                'slug'        => 'chloris-ai-plant-disease-detector',
                'description' => 'Mengembangkan aplikasi mobile cerdas untuk menganalisis citra daun dan mengidentifikasi patogen tanaman. Mengintegrasikan model object detection YOLOv8 untuk pemrosesan visual akurat yang dibalut antarmuka responsif.',
                'content'     => 'Deskripsi lengkap project...',
                'image'       => 'chloris.jpg',
                'tech_stack'  => ['Flutter', 'Python', 'YOLOv8', 'Dart'],
                'demo_url'    => null,
                'github_url'  => 'https://github.com/Hyphen-14/Chloris-ai.git',
                'is_featured' => true,
                'order'       => 2,
            ],
            [
                'title'       => 'NutriCare',
                'slug'        => 'nutricare',
                'description' => 'Merancang layanan backend berbasis RESTful untuk memproses parameter kondisi kesehatan. Mengintegrasikan API Gemini untuk menghasilkan rekomendasi nutrisi terpersonalisasi secara real-time dengan antarmuka web interaktif.',
                'content'     => 'Deskripsi lengkap project...',
                'image'       => 'nutricare.jpg',
                'tech_stack'  => ['Java Spring Boot', 'Gemini API', 'Maven'],
                'demo_url'    => null,
                'github_url'  => 'https://github.com/Raynerqt/food-recomendation.git',
                'is_featured' => true,
                'order'       => 3,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}