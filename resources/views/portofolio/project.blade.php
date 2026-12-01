@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <a href="{{ route('projects') }}" class="text-blue-600 hover:underline text-sm">&larr; Kembali ke daftar project</a>

        <h1 class="text-3xl font-bold text-gray-900 mt-4 mb-1">{{ $project->name }}</h1>
        @if ($project->category)
            <p class="text-sm text-blue-600 mb-4">Kategori #{{ $project->category->id }}</p>
        @endif

        @if ($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}"
                class="w-full max-h-96 object-cover rounded mb-6">
        @endif

        <h2 class="text-xl font-semibold mb-3">Gallery</h2>
        @if ($project->images->isNotEmpty())
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach ($project->images as $img)
                    <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?: $project->name }}"
                        class="w-full h-40 object-cover rounded">
                @endforeach
            </div>
        @else
            <p class="text-gray-500">Belum ada gambar gallery.</p>
        @endif
    </div>
@endsection
