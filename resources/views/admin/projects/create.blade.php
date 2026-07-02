@extends('layouts.admin')

@section('title', 'Tambah Proyek')

@section('content')
    <h1 class="text-xl font-bold mb-6">Tambah Proyek Baru</h1>

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
            @include('admin.projects._form')
        </form>
    </div>
@endsection
