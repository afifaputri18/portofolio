@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
    <a href="{{ route('admin.messages.index') }}" class="text-[#8a5a34] text-sm font-medium hover:underline">&larr; Kembali ke Pesan Masuk</a>

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl border border-amber-100 mt-4">
        <h1 class="text-xl font-bold text-stone-800">{{ $message->subject ?: '(Tanpa Subjek)' }}</h1>

        <div class="mt-2 text-sm text-stone-500">
            Dari <span class="font-medium text-stone-700">{{ $message->name }}</span>
            (<a href="mailto:{{ $message->email }}" class="text-[#8a5a34] hover:underline">{{ $message->email }}</a>)
            &middot; {{ $message->created_at->format('d M Y, H:i') }}
        </div>

        <hr class="my-4 border-amber-100">

        <p class="text-stone-700 leading-relaxed whitespace-pre-line">{{ $message->body }}</p>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ urlencode($message->email) }}&su={{ urlencode('Re: '.($message->subject ?: 'Pesan dari Portofolio')) }}&body={{ urlencode("Halo {$message->name},\n\n") }}"
               target="_blank"
               class="bg-gradient-to-r from-[#4a2c17] to-[#a86b35] text-white px-5 py-2 rounded-lg text-sm font-medium hover:opacity-90">
                Balas lewat Gmail
            </a>
            <a href="mailto:{{ $message->email }}?subject={{ urlencode('Afifa: '.($message->subject ?: 'Pesan dari Portofolio')) }}"
               class="border border-amber-300 text-[#6b4226] px-5 py-2 rounded-lg text-sm font-medium hover:bg-amber-50">
                Balas lewat Aplikasi Email
            </a>
            <button type="button" onclick="navigator.clipboard.writeText('{{ $message->email }}'); this.textContent='Tersalin ✓';"
                    class="border border-stone-300 text-stone-600 px-5 py-2 rounded-lg text-sm font-medium hover:bg-stone-50">
                Salin Email
            </button>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="border border-red-300 text-red-500 px-5 py-2 rounded-lg text-sm font-medium hover:bg-red-50">
                    Hapus
                </button>
            </form>
        </div>
    </div>
@endsection
