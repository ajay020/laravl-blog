@extends('layouts.app')

@section('title', 'Home - My Blog')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="mb-8 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Page Heading --}}
        <div class="mb-10 border-b border-gray-200 pb-8">
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 mb-3">
                Discover & Explore
            </p>

            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-gray-900">
                {{ $title }}
            </h1>

            <p class="mt-4 text-lg text-gray-500 max-w-2xl">
                Explore ideas, stories, and insights from our community of writers.
            </p>
        </div>

        {{-- Search --}}
        <form action="{{ route('home') }}" method="GET" class="mb-8">
            <div class="flex flex-col sm:flex-row gap-3">

                <input type="search" name="search" value="{{ $search ?? '' }}" placeholder="Search blog posts..."
                    class="flex-1 border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                <button type="submit"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg text-sm font-semibold hover:bg-blue-700 transition">
                    Search
                </button>

                @if (!empty($search))
                    <a href="{{ route('home') }}"
                        class="text-center border border-gray-300 text-gray-700 px-5 py-3 rounded-lg text-sm font-semibold hover:bg-gray-50 transition">
                        Clear
                    </a>
                @endif

            </div>
        </form>


        {{-- Posts Grid --}}
        @forelse ($posts as $post)
            @if ($loop->first)
                <div class="mb-12">
                    <p class="text-xs font-bold uppercase tracking-widest text-indigo-600 mb-4">
                        Featured Article
                    </p>

                    <article
                        class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500 mb-4">
                            <span class="font-medium text-gray-700">
                                <a href="{{ route('authors.show', $post->user) }}"
                                    class="font-medium text-gray-700 hover:text-indigo-600 transition-colors">
                                    {{ $post->user->name }}
                                </a>
                            </span>
                            <span>•</span>
                            <span>{{ $post->created_at->format('M d, Y') }}</span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 leading-tight">
                            <a href="{{ route('posts.show', $post->slug) }}"
                                class="hover:text-indigo-600 transition-colors">
                                {{ $post->title }}
                            </a>
                        </h2>

                        {{-- Tags --}}
                        @if ($post->tags->isNotEmpty())
                            <div class="flex flex-wrap gap-2 mt-4">
                                @foreach ($post->tags as $tag)
                                    <a href="{{ route('tags.show', $tag->slug) }}"
                                        class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100 transition">
                                        {{ $tag->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <p class="mt-4 text-gray-600 leading-relaxed max-w-3xl">
                            {{ $post->excerpt }}
                        </p>

                        <a href="{{ route('posts.show', $post->slug) }}"
                            class="inline-flex items-center gap-2 mt-6 font-semibold text-indigo-600 hover:text-indigo-800">
                            Read article
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>
                </div>
            @else
                @if ($loop->index == 1)
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">
                            Latest Articles
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @endif

                <article class="rounded-xl border border-gray-200 bg-white p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
                        <span>{{ $post->created_at->format('M d, Y') }}</span>
                        <span>•</span>
                        <a href="{{ route('authors.show', $post->user) }}"
                            class="font-medium text-gray-700 hover:text-indigo-600 transition-colors">
                            {{ $post->user->name }}
                        </a>
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 leading-snug">
                        <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-indigo-600 transition-colors">
                            {{ $post->title }}
                        </a>
                    </h3>

                    {{-- Tags --}}
                    @if ($post->tags->isNotEmpty())
                        <div class="flex flex-wrap gap-2 mt-3">
                            @foreach ($post->tags as $tag)
                                <a href="{{ route('tags.show', $tag->slug) }}"
                                    class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100 transition">
                                    {{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <p class="mt-3 text-gray-600 leading-relaxed">
                        {{ $post->excerpt }}
                    </p>

                    <a href="{{ route('posts.show', $post->slug) }}"
                        class="inline-block mt-5 font-semibold text-indigo-600 hover:text-indigo-800">
                        Read more &rarr;
                    </a>
                </article>

                @if ($loop->last)
    </div>
    @endif
    @endif

@empty
    <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 py-16 text-center">
        <h2 class="text-xl font-semibold text-gray-900">
            No posts yet
        </h2>
        <p class="mt-2 text-gray-500">
            Check back later for new articles.
        </p>
    </div>
    @endforelse

    {{-- Pagination --}}
    <div class="mt-12">
        {{ $posts->links() }}
    </div>

    </div>
@endsection
