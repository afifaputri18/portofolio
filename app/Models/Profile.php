<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'bio',
        'about',
        'photo',
        'email',
        'phone',
        'address',
        'map_embed_url',
        'instagram_url',
        'tiktok_url',
        'youtube_url',
    ];

    // Ambil data profil (buat baru jika belum ada sama sekali)
    public static function current(): self
    {
        return static::first() ?? static::create([
            'name' => 'Nama Anda',
            'bio' => 'Mahasiswa Teknik Informatika · Mobile & Web Developer',
        ]);
    }
}
