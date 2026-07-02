@extends('layouts.admin')

@section('title', 'Kelola Proyek')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold text-stone-800">Kelola Proyek</h1>
        <a href="{{ route('admin.projects.create') }}" class="bg-gradient-to-r from-[#4a2c17] to-[#a86b35] text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 shadow-md">
            + Tambah Proyek
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-amber-100">
        <table class="w-full text-sm text-left">
            <thead class="bg-amber-50 text-[#6b4226] uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Judul</th>
                    <th class="px-6 py-3">Unggulan</th>
                    <th class="px-6 py-3">Dibuat</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber-100">
                @forelse ($projects as $project)
                    <tr class="hover:bg-amber-50/50">
                        <td class="px-6 py-4 font-medium text-stone-800">{{ $project->title }}</td>
                        <td class="px-6 py-4">{{ $project->is_featured ? 'Ya' : 'Tidak' }}</td>
                        <td class="px-6 py-4">{{ $project->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-right space-x-3">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-[#8a5a34] font-medium hover:underline">Edit</a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-stone-400">Belum ada proyek.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $projects->links() }}
    </div>
@endsection
