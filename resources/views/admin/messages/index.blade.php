@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
    <h1 class="text-xl font-bold mb-6 text-stone-800">Pesan Masuk</h1>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-amber-100">
        <table class="w-full text-sm text-left">
            <thead class="bg-amber-50 text-[#6b4226] uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Subjek</th>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber-100">
                @forelse ($messages as $message)
                    <tr class="hover:bg-amber-50/50 {{ $message->is_read ? '' : 'bg-amber-50/70 font-semibold' }}">
                        <td class="px-6 py-4 text-stone-800">
                            @unless ($message->is_read)
                                <span class="inline-block w-2 h-2 rounded-full bg-[#a86b35] mr-2"></span>
                            @endunless
                            {{ $message->name }}
                        </td>
                        <td class="px-6 py-4 text-stone-600 font-normal">{{ $message->email }}</td>
                        <td class="px-6 py-4 text-stone-600 font-normal">{{ $message->subject ?: '-' }}</td>
                        <td class="px-6 py-4 text-stone-500 font-normal">{{ $message->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-6 py-4 text-right space-x-3 font-normal">
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-[#8a5a34] font-medium hover:underline">Baca</a>
                            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-stone-400">Belum ada pesan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $messages->links() }}
    </div>
@endsection
