@extends('layouts.admin')

@section('title', 'Kelola Kegiatan')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold text-stone-800">Kelola Kegiatan (Portofolio)</h1>
        <a href="{{ route('admin.activities.create') }}" class="bg-gradient-to-r from-[#4a2c17] to-[#a86b35] text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 shadow-md">
            + Tambah Kegiatan
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-amber-100">
        <table class="w-full text-sm text-left">
            <thead class="bg-amber-50 text-[#6b4226] uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Nama Kegiatan</th>
                    <th class="px-6 py-3">Waktu</th>
                    <th class="px-6 py-3">Bukti</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber-100">
                @forelse ($activities as $activity)
                    <tr class="hover:bg-amber-50/50">
                        <td class="px-6 py-4 font-medium text-stone-800">{{ $activity->name }}</td>
                        <td class="px-6 py-4">{{ $activity->year }}</td>
                        <td class="px-6 py-4">
                            @if ($activity->proof)
                                <a href="{{ asset('storage/'.$activity->proof) }}" target="_blank" class="text-[#8a5a34] hover:underline">Lihat</a>
                            @else
                                <span class="text-stone-300">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-3">
                            <a href="{{ route('admin.activities.edit', $activity) }}" class="text-[#8a5a34] font-medium hover:underline">Edit</a>
                            <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-stone-400">Belum ada kegiatan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
