@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $post->title }}</h1>
        <p class="text-gray-600">{{ $post->description }}</p>
        <a href="{{ route('posts.edit', $post->id) }}" class="text-blue-600 hover:text-blue-800">Edit</a> |
        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
        </form> |
        <a href="{{ route('posts.index') }}" class="text-blue-600 hover:text-blue-800">Back to List</a>
    </div>
@endsection