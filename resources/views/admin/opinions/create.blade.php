@extends('layouts.admin')

@section('title', 'Tambah Opini')

@section('content')
    <h1 class="text-xl font-bold mb-6 text-stone-800">Tambah Opini Baru</h1>

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-xl border border-amber-100">
        <form method="POST" action="{{ route('admin.opinions.store') }}" enctype="multipart/form-data">
            @include('admin.opinions._form')
        </form>
    </div>
@endsection
