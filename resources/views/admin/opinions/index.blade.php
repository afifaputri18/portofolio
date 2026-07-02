@extends('layouts.admin')

@section('title', 'Kelola Opini')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold text-stone-800">Kelola Opini (Galeri)</h1>
        <a href="{{ route('admin.opinions.create') }}" class="bg-gradient-to-r from-[#4a2c17] to-[#a86b35] text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 shadow-md">
            + Tambah Opini
        </a>
    </div>

    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
        @forelse ($opinions as $opinion)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-amber-100">
                <img src="{{ asset('storage/'.$opinion->image) }}" class="w-full h-40 object-cover" alt="{{ $opinion->caption }}">
                <div class="p-4">
                    <p class="text-sm font-medium text-stone-700">{{ $opinion->caption }}</p>
                    <div class="mt-3 flex justify-between text-sm">
                        <a href="{{ route('admin.opinions.edit', $opinion) }}" class="text-[#8a5a34] font-medium hover:underline">Edit</a>
                        <form action="{{ route('admin.opinions.destroy', $opinion) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus opini ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-stone-400 col-span-3">Belum ada opini.</p>
        @endforelse
    </div>
@endsection
