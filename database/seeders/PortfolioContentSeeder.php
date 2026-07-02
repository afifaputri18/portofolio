<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Opinion;
use App\Models\Profile;
use Illuminate\Database\Seeder;

class PortfolioContentSeeder extends Seeder
{
    public function run(): void
    {
        // Profil dasar - silakan ubah lewat panel admin nanti
        Profile::firstOrCreate([], [
            'name' => 'Afifa Putri Tyan Nurhaliza',
            'bio' => 'Mahasiswa Teknik Informatika UNUGIRI Bojonegoro · Mobile & Web Developer',
            'email' => 'contoh@email.com',
            'phone' => '08xxxxxxxxxx',
            'address' => 'Bojonegoro, Jawa Timur',
            'map_embed_url' => null, // isi dengan link embed Google Maps lewat admin
            'instagram_url' => 'https://instagram.com/',
            'tiktok_url' => 'https://tiktok.com/',
            'facebook_url' => 'https://facebook.com/',
        ]);

        $activities = [
            ['name' => 'IT Camp', 'year' => '2025', 'order' => 1],
            ['name' => 'Workshop Tari', 'year' => '2025', 'order' => 2],
            ['name' => 'Seminar AI Talk', 'year' => '2025', 'order' => 3],
        ];

        foreach ($activities as $activity) {
            Activity::create($activity);
        }

        $opinions = [
            ['image' => 'opinions/placeholder1.jpg', 'caption' => 'Teknik Informatika mengadakan IT Camp di TPG Balen', 'order' => 1],
            ['image' => 'opinions/placeholder2.jpg', 'caption' => 'Menang juara 2 lomba bola dalam kotak secara kelompok', 'order' => 2],
            ['image' => 'opinions/placeholder3.jpg', 'caption' => 'Puisi berantai dalam acara IT Camp / hiburan malam', 'order' => 3],
        ];

        foreach ($opinions as $opinion) {
            Opinion::create($opinion);
        }
    }
}
