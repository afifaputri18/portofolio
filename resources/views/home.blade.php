@extends('layouts.app')

@section('title', ($profile->name ?? 'Portofolio Saya'))

@section('content')

    {{-- BERANDA / HERO --}}
    <section id="beranda" class="brown-gradient-bg text-white">
        <div class="max-w-5xl mx-auto px-6 py-24 text-center">
            <img src="{{ $profile->photo ? asset('storage/'.$profile->photo) : 'https://ui-avatars.com/api/?name='.urlencode($profile->name ?? 'Nama').'&size=140&background=6b4226&color=fff' }}"
                 class="w-32 h-32 rounded-full mx-auto mb-6 shadow-lg border-4 border-amber-100/30 object-cover" alt="Foto Profil"
                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($profile->name ?? 'Nama') }}&size=140&background=6b4226&color=fff';">
            <h1 class="text-4xl font-bold mb-2">Halo, Saya <span class="text-amber-200">{{ $profile->name ?? 'Nama Anda' }}</span></h1>
            <p class="text-amber-100/90 text-lg mb-6">{{ $profile->bio ?? 'Mahasiswa Teknik Informatika · Mobile & Web Developer' }}</p>
            <a href="#portofolio" class="inline-block bg-amber-100 text-[#4a2c17] px-6 py-3 rounded-full font-semibold hover:bg-white transition shadow-lg">
                Lihat Portofolio Saya
            </a>
        </div>
    </section>

    {{-- TENTANG SAYA --}}
    <section id="tentang" class="bg-white py-20 border-b border-amber-100">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold mb-4 brown-gradient-text">Tentang Saya</h2>
            <p class="text-stone-600 leading-relaxed whitespace-pre-line">
                {{ $profile->about ?? 'Saya adalah mahasiswa Teknik Informatika yang aktif mengembangkan aplikasi mobile, web, dan sistem IoT.' }}
            </p>
        </div>
    </section>

    {{-- PORTOFOLIO: tabel kegiatan + bukti sertifikat --}}
    <section id="portofolio" class="py-20 bg-[#fdf8f3]">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-center mb-10 brown-gradient-text">Portofolio</h2>

            <div class="bg-white rounded-xl shadow-md overflow-hidden border border-amber-100">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gradient-to-r from-[#3d2314] via-[#6b4226] to-[#8a5a34] text-amber-50">
                        <tr>
                            <th class="px-6 py-3 w-16">No</th>
                            <th class="px-6 py-3">Nama Kegiatan</th>
                            <th class="px-6 py-3 w-32">Waktu</th>
                            <th class="px-6 py-3 w-28">Bukti</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-100">
                        @forelse ($activities as $index => $activity)
                            <tr class="hover:bg-amber-50/50">
                                <td class="px-6 py-3 text-stone-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-3 font-medium text-stone-800">{{ $activity->name }}</td>
                                <td class="px-6 py-3 text-stone-600">{{ $activity->year }}</td>
                                <td class="px-6 py-3">
                                    @if ($activity->proof)
                                        <a href="{{ asset('storage/'.$activity->proof) }}" target="_blank"
                                           class="text-[#8a5a34] font-semibold hover:underline">Lihat</a>
                                    @else
                                        <span class="text-stone-300">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-stone-400">Belum ada kegiatan yang ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- OPINI SAYA: galeri foto + caption --}}
    <section id="opini" class="py-20 bg-white border-t border-amber-100">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-center mb-10 brown-gradient-text">Opini Saya</h2>

            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
                @forelse ($opinions as $opinion)
                    <div class="bg-[#fdf8f3] rounded-xl overflow-hidden shadow-sm border border-amber-100 hover:shadow-lg transition">
                        <img src="{{ asset('storage/'.$opinion->image) }}" class="w-full h-44 object-cover" alt="{{ $opinion->caption }}">
                        <p class="px-4 py-3 text-sm font-medium text-stone-700 text-center">{{ $opinion->caption }}</p>
                    </div>
                @empty
                    <p class="text-center text-stone-400 col-span-3">Belum ada opini yang ditambahkan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- PROYEK SAYA (proyek coding, bukan kegiatan) --}}
    <section id="proyek" class="py-20 bg-[#fdf8f3]">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-center mb-12 brown-gradient-text">Proyek Saya</h2>

            <div class="grid md:grid-cols-2 gap-8">
                @forelse ($projects as $project)
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition border border-amber-100">
                        @if ($project->image)
                            <img src="{{ asset('storage/'.$project->image) }}" class="w-full h-48 object-cover" alt="{{ $project->title }}">
                        @else
                            <div class="w-full h-48 bg-gradient-to-br from-amber-100 to-amber-200 flex items-center justify-center text-[#6b4226] font-semibold px-4 text-center">
                                {{ $project->title }}
                            </div>
                        @endif

                        <div class="p-6">
                            @if ($project->is_featured)
                                <span class="text-xs font-semibold text-white bg-gradient-to-r from-[#6b4226] to-[#a86b35] px-2 py-1 rounded-full">Unggulan</span>
                            @endif
                            <h3 class="font-semibold text-lg mt-2 text-stone-800">{{ $project->title }}</h3>
                            <p class="text-stone-500 text-sm mt-1">{{ Str::limit($project->description, 100) }}</p>

                            @if ($project->tech_stack)
                                <p class="text-xs text-amber-700/70 mt-3">{{ $project->tech_stack }}</p>
                            @endif

                            <div class="mt-4 flex gap-3 text-sm">
                                <a href="{{ route('project.show', $project->slug) }}" class="text-[#8a5a34] font-semibold hover:underline">Detail →</a>
                                @if ($project->project_url)
                                    <a href="{{ $project->project_url }}" target="_blank" class="text-stone-500 hover:underline">Live Demo</a>
                                @endif
                                @if ($project->github_url)
                                    <a href="{{ $project->github_url }}" target="_blank" class="text-stone-500 hover:underline">GitHub</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-stone-400 col-span-2">Belum ada proyek yang ditambahkan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CONTACT + MAPS --}}
    <section id="contact" class="bg-white py-20 border-t border-amber-100">
        <div class="max-w-lg mx-auto px-6">
            <h2 class="text-2xl font-bold text-center mb-8 brown-gradient-text">Hubungi Saya</h2>

            @if (session('success'))
                <div class="bg-amber-50 text-[#6b4226] px-4 py-3 rounded-lg mb-6 text-sm border border-amber-200">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('contact.send') }}" class="space-y-4">
                @csrf
                <div>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama"
                           class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email"
                           class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Subjek (opsional)"
                           class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <textarea name="body" rows="4" placeholder="Pesan Anda"
                              class="w-full border border-amber-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">{{ old('body') }}</textarea>
                    @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-[#4a2c17] to-[#a86b35] text-white py-2.5 rounded-lg font-semibold hover:opacity-90 transition shadow-md">
                    Kirim
                </button>
            </form>

            {{-- MAPS --}}
            <div class="mt-10">
                @if ($profile->map_embed_url && str_contains($profile->map_embed_url, '/maps/embed'))
                    <div class="rounded-xl overflow-hidden shadow-md border border-amber-100">
                        <iframe src="{{ $profile->map_embed_url }}" width="100%" height="280" style="border:0;" allowfullscreen loading="lazy"></iframe>
                    </div>
                @elseif ($profile->map_embed_url)
                    <div class="rounded-xl border border-dashed border-red-300 p-6 text-center text-sm text-red-500">
                        Link Maps yang tersimpan bukan link embed yang valid, jadi peta tidak bisa ditampilkan.
                        Buka panel admin → Profil, lalu ganti dengan link dari "Sematkan peta" (bukan "Kirim link").
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-amber-300 p-6 text-center text-sm text-stone-400">
                        Peta lokasi belum diatur. Tambahkan link embed Google Maps lewat panel admin (Profil).
                    </div>
                @endif
            </div>
        </div>
    </section>

@endsection
