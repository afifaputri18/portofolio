@extends('layouts.admin')

@section('title', 'Tambah Kegiatan')

@section('content')
    <h1 class="text-xl font-bold mb-6 text-stone-800">Tambah Kegiatan Baru</h1>
    
    <div class="bg-white rounded-xl shadow-sm p-6 max-w-xl border border-amber-100">
        <form method="POST" action="{{ route('admin.activities.store') }}"enctype="multipart/form-data">
            @include('admin.activities._form')
        </form>
    </div>
@endsection