<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <a href="{{ route('post.dashboard.index') }}"
                    class="text-xl font-bold text-blue-600 hover:text-blue-800">
                    ComPro
                </a>

                {{Auth::user()->name ?? ''}}

                <div class="flex items-center space-x-4 sm:space-x-6 text-sm sm:text-base">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600 transition">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-600 hover:text-blue-600 transition">About</a>
                    <a href="{{ route('education') }}"
                        class="text-gray-600 hover:text-blue-600 transition">Education</a>
                    <a href="{{ route('projects') }}" class="text-gray-600 hover:text-blue-600 transition">Projects</a>

                    @if(Auth::user())
                        <a href="{{ route('post.dashboard.index') }}"
                            class="text-gray-600 hover:text-blue-600 transition">Posts</a>
                        <a href="{{ route('profile.edit') }}"
                            class="text-gray-600 hover:text-blue-600 transition">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-blue-600 transition">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 transition">Login</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-gray-300 text-center py-6 mt-8">
        <p class="text-sm">
            @yield('footer', '© ' . date('Y') . ' Company Profile. All rights reserved.')
        </p>
    </footer>

    @stack('scripts')
</body>

</html>