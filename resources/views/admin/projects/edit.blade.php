@extends('layouts.admin')

@section('title', 'Edit Proyek')

@section('content')
    <h1 class="text-xl font-bold mb-6">Edit Proyek</h1>

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.projects._form')
        </form>
    </div>
@endsection
