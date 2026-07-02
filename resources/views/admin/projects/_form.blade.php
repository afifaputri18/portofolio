@csrf

<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium mb-1 text-stone-700">Judul</label>
        <input type="text" name="title" value="{{ old('title', $project->title ?? '') }}"
               class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1 text-stone-700">Deskripsi</label>
        <textarea name="description" rows="5" class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">{{ old('description', $project->description ?? '') }}</textarea>
        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1 text-stone-700">Tech Stack</label>
        <input type="text" name="tech_stack" value="{{ old('tech_stack', $project->tech_stack ?? '') }}"
               placeholder="contoh: Laravel, Tailwind, MySQL"
               class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1 text-stone-700">URL Demo</label>
            <input type="text" name="project_url" value="{{ old('project_url', $project->project_url ?? '') }}"
                   class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
            @error('project_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1 text-stone-700">URL GitHub</label>
            <input type="text" name="github_url" value="{{ old('github_url', $project->github_url ?? '') }}"
                   class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
            @error('github_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1 text-stone-700">Gambar</label>
        <input type="file" name="image" class="w-full border border-amber-200 rounded-lg px-4 py-2">
        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

        @isset($project)
            @if ($project->image)
                <img src="{{ asset('storage/'.$project->image) }}" class="w-32 h-20 object-cover rounded-lg mt-2 border border-amber-100">
            @endif
        @endisset
    </div>

    <div class="flex items-center gap-2">
        <input type="checkbox" name="is_featured" id="is_featured" value="1"
               class="accent-[#8a5a34]"
               {{ old('is_featured', $project->is_featured ?? false) ? 'checked' : '' }}>
        <label for="is_featured" class="text-sm text-stone-700">Tandai sebagai proyek unggulan</label>
    </div>

    <button type="submit" class="bg-gradient-to-r from-[#4a2c17] to-[#a86b35] text-white px-6 py-2.5 rounded-lg font-semibold hover:opacity-90 shadow-md">
        Simpan
    </button>
</div>
