@extends('layouts.app')

@section('title', 'Post')

@section('content')
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Post</h1>

        <form action="{{ route('posts.store') }}" method="post">
            @csrf
            <div>
                <label for="title">Title</label>
            </div>
            <div>
                <input type="text" name="title" id="title" value="{{ old('title') }}"
                    class="border border-gray-300 p-2 rounded w-full" required>
            </div>
            <div>
                <label for="description">Description</label>
            </div>
            <div>
                <textarea name="description" id="description" value="{{ old('description') }}"
                    class="border border-gray-300 p-2 rounded w-full" required></textarea>
            </div>
            <button type="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Submit</button>
        </form>
    </div>
@endsection