@extends('layouts.admin')

@section('title', 'Edit Opini')

@section('content')
    <h1 class="text-xl font-bold mb-6 text-stone-800">Edit Opini</h1>

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-xl border border-amber-100">
        <form method="POST" action="{{ route('admin.opinions.update', $opinion) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.opinions._form')
        </form>
    </div>
@endsection
