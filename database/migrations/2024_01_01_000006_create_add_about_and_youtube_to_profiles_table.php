<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->text('about')->nullable()->after('bio'); // Isi lengkap untuk section "Tentang Saya"
            $table->string('youtube_url')->nullable()->after('tiktok_url');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['about', 'youtube_url']);
        });
    }
};
