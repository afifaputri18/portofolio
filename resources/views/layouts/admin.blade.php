<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-[#fdf8f3] text-stone-800">

    <nav class="bg-gradient-to-r from-[#3d2314] via-[#6b4226] to-[#8a5a34] text-amber-50 px-6 py-4 flex justify-between items-center shadow-md flex-wrap gap-y-2">
        <span class="font-semibold tracking-wide">Admin Panel</span>
        <div class="flex items-center gap-4 text-sm flex-wrap">
            <a href="{{ route('admin.profile.edit') }}" class="hover:text-white transition">Profil</a>
            <a href="{{ route('admin.activities.index') }}" class="hover:text-white transition">Kegiatan</a>
            <a href="{{ route('admin.opinions.index') }}" class="hover:text-white transition">Opini</a>
            <a href="{{ route('admin.projects.index') }}" class="hover:text-white transition">Proyek</a>
            <a href="{{ route('admin.messages.index') }}" class="hover:text-white transition relative">
                Pesan
                @php $unread = \App\Models\Message::where('is_read', false)->count(); @endphp
                @if ($unread > 0)
                    <span class="ml-1 inline-flex items-center justify-center bg-red-500 text-white text-[10px] font-bold rounded-full w-4 h-4">{{ $unread }}</span>
                @endif
            </a>
            <a href="{{ route('home') }}" class="hover:text-white transition" target="_blank">Lihat Situs</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="hover:text-red-200 transition">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-10">
        @if (session('success'))
            <div class="bg-amber-50 text-[#6b4226] px-4 py-3 rounded-lg mb-6 text-sm border border-amber-200">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
