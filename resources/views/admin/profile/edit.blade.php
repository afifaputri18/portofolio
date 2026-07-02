@extends('layouts.admin')

@section('title', 'Edit Profil')

@section('content')
    <h1 class="text-xl font-bold mb-6 text-stone-800">Edit Profil, Kontak & Sosial Media</h1>

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl border border-amber-100">
        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1 text-stone-700">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $profile->name) }}"
                       class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-stone-700">Bio Singkat (tampil di Beranda, bawah nama)</label>
                <input type="text" name="bio" value="{{ old('bio', $profile->bio) }}"
                       placeholder="contoh: Mahasiswa Teknik Informatika · Mobile & Web Developer"
                       class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('bio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-stone-700">Tentang Saya (isi lengkap, tampil di section "Tentang Saya")</label>
                <textarea name="about" rows="6" placeholder="Ceritakan tentang dirimu lebih lengkap di sini..."
                          class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">{{ old('about', $profile->about) }}</textarea>
                @error('about') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-stone-700">Foto Profil</label>
                <input type="file" name="photo" class="w-full border border-amber-200 rounded-lg px-4 py-2">
                @if ($profile->photo)
                    <img src="{{ asset('storage/'.$profile->photo) }}" class="w-20 h-20 object-cover rounded-full mt-2 border border-amber-100"
                         onerror="this.style.display='none'; document.getElementById('photo-missing-note').style.display='block';">
                    <p id="photo-missing-note" class="text-xs text-red-500 mt-1" style="display:none;">
                        File foto tidak ditemukan. Kemungkinan <code>php artisan storage:link</code> belum dijalankan.
                    </p>
                @endif
            </div>

            <hr class="border-amber-100">
            <p class="text-sm font-semibold text-stone-600">Kontak</p>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1 text-stone-700">Email</label>
                    <input type="email" name="email" value="{{ old('email', $profile->email) }}"
                           class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1 text-stone-700">No. HP</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}"
                           class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-stone-700">Alamat</label>
                <input type="text" name="address" value="{{ old('address', $profile->address) }}"
                       class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-stone-700">Link Embed Google Maps</label>
                <textarea name="map_embed_url" rows="2" placeholder="https://www.google.com/maps/embed?pb=..."
                          class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">{{ old('map_embed_url', $profile->map_embed_url) }}</textarea>
                <div class="text-xs text-stone-500 mt-1 space-y-1">
                    <p class="font-semibold">⚠️ Harus link EMBED, bukan link biasa. Cara mendapatkannya:</p>
                    <ol class="list-decimal list-inside space-y-0.5">
                        <li>Buka <span class="font-medium">google.com/maps</span>, cari lokasimu</li>
                        <li>Klik tombol <span class="font-medium">"Bagikan"</span></li>
                        <li>Pilih tab <span class="font-medium">"Sematkan peta"</span> (bukan "Kirim link")</li>
                        <li>Klik "Salin HTML", lalu ambil hanya bagian di dalam tanda kutip <code>src="..."</code></li>
                        <li>Hasilnya harus diawali <code>https://www.google.com/maps/embed?pb=...</code></li>
                    </ol>
                    @if ($profile->map_embed_url && !str_contains($profile->map_embed_url, '/maps/embed'))
                        <p class="text-red-500 font-medium">Link yang tersimpan saat ini sepertinya BUKAN link embed — ini kemungkinan penyebab peta tidak muncul.</p>
                    @endif
                </div>
            </div>

            <hr class="border-amber-100">
            <p class="text-sm font-semibold text-stone-600">Sosial Media (untuk menu "Lainnya")</p>

            <div>
                <label class="block text-sm font-medium mb-1 text-stone-700">Instagram URL</label>
                <input type="text" name="instagram_url" value="{{ old('instagram_url', $profile->instagram_url) }}"
                       class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-stone-700">TikTok URL</label>
                <input type="text" name="tiktok_url" value="{{ old('tiktok_url', $profile->tiktok_url) }}"
                       class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-stone-700">YouTube URL</label>
                <input type="text" name="youtube_url" value="{{ old('youtube_url', $profile->youtube_url) }}"
                       class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <button type="submit" class="bg-gradient-to-r from-[#4a2c17] to-[#a86b35] text-white px-6 py-2.5 rounded-lg font-semibold hover:opacity-90 shadow-md">
                Simpan Profil
            </button>
        </form>
    </div>
@endsection
