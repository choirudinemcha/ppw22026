@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Projects</h1>
        <form method="GET" action="{{ route('projects') }}">
            <input name="search" value="{{ request('search') }}">
            <select name="category">
                <option value="">Semua kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
            <button>Cari</button>
        </form>

        <br>

        @forelse ($projects as $project)
            @if ($loop->first)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            @endif

                <a href="{{  route('projects.show', $project) }}"
                    class="block border border-gray-200 rounded overflow-hidden hover:shadow-md transition">
                    @if ($project->thumbnail)
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}"
                            class="w-full h-40 object-cover">
                    @else
                        <div class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400">No Image</div>
                    @endif
                    <div class="p-4">
                        <h2 class="font-semibold text-gray-900">{{ $project->name }}</h2>
                    </div>
                </a>

                @if ($loop->last)
                    </div>
                @endif
        @empty
            <p class="text-gray-500">Belum ada project.</p>
        @endforelse

        {{ $projects->links() }}
    </div>
@endsection