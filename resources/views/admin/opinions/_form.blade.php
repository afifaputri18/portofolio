@csrf

<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium mb-1 text-stone-700">Caption</label>
        <input type="text" name="caption" value="{{ old('caption', $opinion->caption ?? '') }}"
               placeholder="contoh: Menang juara 2 lomba bola dalam kotak"
               class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
        @error('caption') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1 text-stone-700">Urutan Tampil</label>
        <input type="number" name="order" value="{{ old('order', $opinion->order ?? 0) }}"
               class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1 text-stone-700">Foto</label>
        <input type="file" name="image" class="w-full border border-amber-200 rounded-lg px-4 py-2">
        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

        @isset($opinion)
            <img src="{{ asset('storage/'.$opinion->image) }}" class="w-32 h-20 object-cover rounded-lg mt-2 border border-amber-100">
        @endisset
    </div>

    <button type="submit" class="bg-gradient-to-r from-[#4a2c17] to-[#a86b35] text-white px-6 py-2.5 rounded-lg font-semibold hover:opacity-90 shadow-md">
        Simpan
    </button>
</div>
