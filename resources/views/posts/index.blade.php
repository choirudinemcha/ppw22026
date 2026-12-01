@extends('layouts.app')

@section('title', 'Post')

@section('content')
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Post</h1>
        <a href="{{ route('posts.create') }}" class="">Create New Post</a>
        @if (session('success'))
            <div class="bg-green-500 text-white p-2 rounded mb-2">{{ session('success') }}</div>
        @endif

        <br>
        @foreach ($posts as $post)
            <a href="{{ route('posts.show', $post->id) }}" class="text-2xl font-bold text-gray-900">{{ $post->title }}</a>
            <p class="text-gray-600">{{ $post->description }}</p>
            <hr>
        @endforeach

        Halaman : {{ $posts->currentPage() }} <br>
        Jumlah Data : {{ $posts->total() }} <br>
        Data Per Halaman : {{ $posts->perPage() }}

        {{ $posts->links() }}
    </div>
@endsection