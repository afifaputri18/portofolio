@csrf

<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium mb-1 text-stone-700">Nama Kegiatan</label>
        <input type="text" name="name" value="{{ old('name', $activity->name ?? '') }}" placeholder="contoh: IT Camp"
               class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1 text-stone-700">Waktu (Tahun)</label>
        <input type="text" name="year" value="{{ old('year', $activity->year ?? '') }}" placeholder="contoh: 2025"
               class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
        @error('year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1 text-stone-700">Urutan Tampil (angka lebih kecil tampil duluan)</label>
        <input type="number" name="order" value="{{ old('order', $activity->order ?? 0) }}"
               class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1 text-stone-700">File Bukti / Sertifikat (gambar atau PDF)</label>
        <input type="file" name="proof" class="w-full border border-amber-200 rounded-lg px-4 py-2">
        @error('proof') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

        @isset($activity)
            @if ($activity->proof)
                <a href="{{ asset('storage/'.$activity->proof) }}" target="_blank" class="inline-block mt-2 text-sm text-[#8a5a34] hover:underline">Lihat file saat ini</a>
            @endif
        @endisset
    </div>

    <button type="submit" class="bg-gradient-to-r from-[#4a2c17] to-[#a86b35] text-white px-6 py-2.5 rounded-lg font-semibold hover:opacity-90 shadow-md">
        Simpan
    </button>
</div>
