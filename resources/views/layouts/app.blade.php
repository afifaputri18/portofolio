<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portofolio')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .brown-gradient-bg { background: linear-gradient(135deg, #4a2c17 0%, #7c4a24 45%, #a86b35 100%); }
        .brown-gradient-text { background: linear-gradient(90deg, #7c4a24, #b9784a); -webkit-background-clip: text; background-clip: text; color: transparent; }
    </style>
</head>
<body class="bg-[#fdf8f3] text-stone-800">

    <nav class="bg-gradient-to-r from-[#3d2314] via-[#6b4226] to-[#8a5a34] shadow-md sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-6 py-4 flex justify-between items-center flex-wrap gap-y-2">
            <a href="{{ route('home') }}" class="font-bold text-lg text-amber-50 tracking-wide">Portofolio</a>

            <div class="flex items-center gap-6 text-sm font-medium text-amber-100">
                <a href="{{ route('home') }}#beranda" class="hover:text-white transition">Beranda</a>
                <a href="{{ route('home') }}#tentang" class="hover:text-white transition">Tentang Saya</a>
                <a href="{{ route('home') }}#portofolio" class="hover:text-white transition">Portofolio</a>
                <a href="{{ route('home') }}#opini" class="hover:text-white transition">Opini</a>
                <a href="{{ route('home') }}#contact" class="hover:text-white transition">Contact</a>

                <div class="relative">
                    <button type="button" onclick="event.stopPropagation(); document.getElementById('lainnya-dropdown').classList.toggle('hidden')"
                            class="hover:text-white transition flex items-center gap-1">
                        Lainnya
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div id="lainnya-dropdown"
                         class="hidden absolute right-0 mt-3 bg-white rounded-lg shadow-xl py-2 w-44 text-stone-700 text-sm z-50 border border-amber-100">
                        @if (!empty($profile?->instagram_url))
                            <a href="{{ $profile->instagram_url }}" target="_blank" class="block px-4 py-2 hover:bg-amber-50">📷 Instagram</a>
                        @endif
                        @if (!empty($profile?->tiktok_url))
                            <a href="{{ $profile->tiktok_url }}" target="_blank" class="block px-4 py-2 hover:bg-amber-50">🎵 TikTok</a>
                        @endif
                        @if (!empty($profile?->youtube_url))
                            <a href="{{ $profile->youtube_url }}" target="_blank" class="block px-4 py-2 hover:bg-amber-50">▶️ YouTube</a>
                        @endif
                        @if (empty($profile?->instagram_url) && empty($profile?->tiktok_url) && empty($profile?->youtube_url))
                            <span class="block px-4 py-2 text-stone-400">Belum ada link</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-gradient-to-r from-[#3d2314] to-[#6b4226] mt-16 py-6 text-center text-sm text-amber-100">
        &copy; {{ date('Y') }} {{ $profile->name ?? '' }} — Portofolio Saya
    </footer>

    <script>
        // Tutup dropdown "Lainnya" saat klik di luar area dropdown
        document.addEventListener('click', function () {
            const dropdown = document.getElementById('lainnya-dropdown');
            if (dropdown) dropdown.classList.add('hidden');
        });
    </script>

</body>
</html>
