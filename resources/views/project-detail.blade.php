@extends('layouts.app')

@section('title', $project->title)

@section('content')
<section class="max-w-3xl mx-auto px-6 py-16">
    <a href="{{ route('home') }}" class="text-[#8a5a34] text-sm font-medium hover:underline">&larr; Kembali</a>

    @if ($project->image)
        <img src="{{ asset('storage/'.$project->image) }}" class="w-full h-64 object-cover rounded-xl mt-4 border border-amber-100" alt="{{ $project->title }}">
    @else
        <div class="w-full h-64 bg-gradient-to-br from-amber-100 to-amber-200 rounded-xl mt-4 flex items-center justify-center text-[#6b4226] font-semibold text-xl">
            {{ $project->title }}
        </div>
    @endif

    <h1 class="text-3xl font-bold mt-6 text-stone-800">{{ $project->title }}</h1>

    @if ($project->tech_stack)
        <p class="text-sm text-amber-700/80 mt-2 font-medium">{{ $project->tech_stack }}</p>
    @endif

    <p class="text-stone-600 leading-relaxed mt-6 whitespace-pre-line">{{ $project->description }}</p>

    <div class="mt-8 flex gap-4">
        @if ($project->project_url)
            <a href="{{ $project->project_url }}" target="_blank" class="bg-gradient-to-r from-[#4a2c17] to-[#a86b35] text-white px-5 py-2 rounded-full text-sm font-medium hover:opacity-90 shadow-md">
                Live Demo
            </a>
        @endif
        @if ($project->github_url)
            <a href="{{ $project->github_url }}" target="_blank" class="border border-amber-300 text-[#6b4226] px-5 py-2 rounded-full text-sm font-medium hover:bg-amber-50">
                Lihat di GitHub
            </a>
        @endif
    </div>
</section>
@endsection
