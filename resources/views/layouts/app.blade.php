<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Laravel Blog')</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Keep your existing generated Tailwind CSS fallback here --}}
    @endif
</head>

<body class="min-h-screen bg-gray-50 text-gray-900 antialiased flex flex-col">

    {{-- Header --}}
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-4">

            <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tight text-gray-900">
                My<span class="text-blue-600">Blog.</span>
            </a>

            <nav class="flex flex-wrap items-center gap-4 sm:gap-6 text-sm font-medium">

                <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600 transition">
                    Home
                </a>

                @auth
                    <a href="{{ route('my-articles.index') }}" class="text-sm text-gray-600 hover:text-blue-600 transition">
                        My Articles
                    </a>

                    <a href="{{ route('posts.create') }}"
                        class="bg-gray-900 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                        Create Post
                    </a>

                    <span class="text-gray-500 hidden sm:inline">
                        Hi, {{ auth()->user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-red-600 transition">
                            Logout
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 transition">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="bg-gray-900 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                        Register
                    </a>
                @endguest

            </nav>
        </div>
    </header>

    {{-- Main content --}}
    <main class="flex-1 w-full">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 text-center">
            <p class="text-sm text-gray-500">
                &copy; {{ date('Y') }} MyBlog. All rights reserved.
            </p>
        </div>
    </footer>

</body>

</html>
