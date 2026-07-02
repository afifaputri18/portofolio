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
                'title' => 'PlantDrill - Robot Pelubang Tanah Otomatis',
                'description' => 'Robot IoT berbasis ESP32 untuk membuat lubang biopori otomatis, dilengkapi sensor kelembaban tanah dan kontrol via Blynk.',
                'tech_stack' => 'ESP32, Arduino, Blynk, IoT',
                'project_url' => null,
                'github_url' => null,
                'is_featured' => true,
            ],
            [
                'title' => 'Website Sekolah MTs Al-Yakin',
                'description' => 'Website resmi sekolah dengan sistem PPDB online, dibangun menggunakan Next.js, Express.js, dan MySQL.',
                'tech_stack' => 'Next.js, Express.js, MySQL, Tailwind CSS',
                'project_url' => 'https://mts-alyakin.vercel.app',
                'github_url' => null,
                'is_featured' => true,
            ],
            [
                'title' => 'My Activity - Aplikasi Penjadwal Harian',
                'description' => 'Aplikasi mobile Flutter untuk mengelola aktivitas harian, statistik, dan notifikasi lokal.',
                'tech_stack' => 'Flutter, Dart, SQLite',
                'project_url' => null,
                'github_url' => null,
                'is_featured' => false,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
