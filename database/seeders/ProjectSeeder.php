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
                'title'       => 'E-Commerce Platform',
                'slug'        => 'e-commerce-platform',
                'description' => 'Multi-tenant toko online dengan payment gateway Midtrans & Stripe.',
                'content'     => 'Deskripsi lengkap project...',
                'tech_stack'  => ['Laravel', 'Vue.js', 'MySQL', 'Midtrans'],
                'demo_url'    => 'https://demo.example.com',
                'github_url'  => 'https://github.com/username/project',
                'is_featured' => true,
                'order'       => 1,
            ],
            [
                'title'       => 'HRIS System',
                'slug'        => 'hris-system',
                'description' => 'Manajemen SDM & payroll otomatis untuk 500+ karyawan.',
                'content'     => 'Deskripsi lengkap project...',
                'tech_stack'  => ['Laravel', 'Livewire', 'MySQL', 'Redis'],
                'demo_url'    => null,
                'github_url'  => null,
                'is_featured' => true,
                'order'       => 2,
            ],
            [
                'title'       => 'Realtime Dashboard',
                'slug'        => 'realtime-dashboard',
                'description' => 'Monitoring IoT sensor real-time menggunakan WebSocket & Reverb.',
                'content'     => 'Deskripsi lengkap project...',
                'tech_stack'  => ['Laravel', 'Livewire', 'Redis', 'Reverb'],
                'demo_url'    => 'https://demo2.example.com',
                'github_url'  => 'https://github.com/username/dashboard',
                'is_featured' => true,
                'order'       => 3,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}