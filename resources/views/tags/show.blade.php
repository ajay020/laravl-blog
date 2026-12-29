@extends('layouts.app')

@section('title', $tag->name . ' - Blog')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Page Heading --}}
        <div class="mb-10 border-b border-gray-200 pb-8">
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 mb-3">
                Browse by Topic
            </p>

            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-gray-900">
                {{ $tag->name }}
            </h1>

            <p class="mt-4 text-lg text-gray-500">
                Explore articles tagged with {{ $tag->name }}.
            </p>

            <p class="mt-3 text-sm text-gray-500">
                {{ $posts->total() }} {{ Str::plural('article', $posts->total()) }} found
            </p>
        </div>

        {{-- Posts Grid --}}
        @forelse ($posts as $post)
            @if ($loop->first)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @endif

            <article class="rounded-xl border border-gray-200 bg-white p-6 hover:shadow-md transition-shadow">

                <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
                    <span>{{ $post->created_at->format('M d, Y') }}</span>
                    <span>•</span>
                    <span>
                        <a href="{{ route('authors.show', $post->user) }}"
                            class="font-medium text-gray-700 hover:text-indigo-600 transition-colors">
                            {{ $post->user->name }}
                        </a>
                    </span>
                </div>

                <h2 class="text-xl font-bold text-gray-900 leading-snug">
                    <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-indigo-600 transition-colors">
                        {{ $post->title }}
                    </a>
                </h2>

                {{-- Tags --}}
                @if ($post->tags->isNotEmpty())
                    <div class="flex flex-wrap gap-2 mt-3">
                        @foreach ($post->tags as $postTag)
                            <a href="{{ route('tags.show', $tag->slug) }}"
                                class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100 transition">
                                {{ $postTag->name }}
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

@empty
    <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 py-16 text-center">
        <h2 class="text-xl font-semibold text-gray-900">
            No articles found
        </h2>

        <p class="mt-2 text-gray-500">
            There are currently no published articles with this tag.
        </p>
    </div>
    @endforelse

    {{-- Pagination --}}
    <div class="mt-12">
        {{ $posts->links() }}
    </div>

    {{-- Back to Home --}}
    <div class="mt-8">
        <a href="{{ route('home') }}" class="font-semibold text-indigo-600 hover:text-indigo-800">
            &larr; Back to all articles
        </a>
    </div>

    </div>
@endsection
