@extends('layouts.admin')

@section('title', 'Edit Kegiatan')

@section('content')
    <h1 class="text-xl font-bold mb-6 text-stone-800">Edit Kegiatan</h1>
    <div class="bg-white rounded-xl shadow-sm p-6 max-w-xl border border-amber-100">
        <form method="POST" action="{{ route('admin.activities.update', $activity) }}"enctype="multipart/form-data">
            @method('PUT')
            @include('admin.activities._form')
        </form>
    </div>
@endsection