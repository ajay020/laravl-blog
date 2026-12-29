@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article class="max-w-3xl mx-auto px-4 py-10">

        {{-- Back link --}}
        <a href="{{ route('home') }}"
            class="inline-flex items-center text-sm text-gray-500 hover:text-gray-900 mb-8 transition">
            &larr; Back to all posts
        </a>

        {{-- Article header --}}
        <header class="mb-8">

            <h1 class="text-3xl md:text-4xl font-bold tracking-tight text-gray-900 leading-tight mb-5">
                {{ $post->title }}
            </h1>

            {{-- Tags --}}
            @if ($post->tags->isNotEmpty())
                <div class="flex flex-wrap gap-2 my-3">
                    @foreach ($post->tags as $tag)
                        <a href="{{ route('tags.show', $tag->slug) }}"
                            class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100 transition">
                            {{ $tag->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-gray-500">
                <span>By
                    <a href="{{ route('authors.show', $post->user) }}"
                        class="font-medium text-gray-700 hover:text-indigo-600 transition-colors">
                        {{ $post->user->name }}
                    </a>
                </span>

                <span class="text-gray-300">|</span>

                <time datetime="{{ $post->created_at->toDateString() }}">
                    {{ $post->created_at->format('M d, Y') }}
                </time>
            </div>

        </header>

        {{-- Author actions --}}
        @canany(['update', 'delete'], $post)
            <div class="flex gap-3 border-y border-gray-200 py-4 mb-8">

                @can('update', $post)
                    <a href="{{ route('posts.edit', $post) }}"
                        class="bg-gray-900 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                        Edit Post
                    </a>
                @endcan

                @can('delete', $post)
                    <form action="{{ route('posts.destroy', $post) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this post?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="border border-red-200 text-red-600 text-sm font-medium px-4 py-2 rounded-lg hover:bg-red-50 transition">
                            Delete Post
                        </button>
                    </form>
                @endcan

            </div>
        @endcanany

        {{-- Article content --}}
        <div class="text-gray-700 text-lg leading-8 whitespace-pre-line break-words">
            {{ $post->body }}
        </div>

        {{-- Article footer --}}
        <footer class="mt-12 pt-6 border-t border-gray-200">
            <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">
                &larr; Back to all posts
            </a>
        </footer>

    </article>
    {{-- Related Articles --}}
    @if ($relatedPosts->isNotEmpty())
        <section class="max-w-6xl mx-auto px-4 pb-12">

            <div class="border-t border-gray-200 pt-10">

                <div class="mb-6">
                    <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 mb-2">
                        Keep Reading
                    </p>

                    <h2 class="text-2xl font-bold text-gray-900">
                        Related Articles
                    </h2>

                    <p class="mt-2 text-gray-500">
                        More articles you might find interesting.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    @foreach ($relatedPosts as $relatedPost)
                        <article class="rounded-xl border border-gray-200 bg-white p-6 hover:shadow-md transition-shadow">

                            <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
                                <span>{{ $relatedPost->created_at->format('M d, Y') }}</span>
                                <span>•</span>
                                <span>{{ $relatedPost->user->name }}</span>
                            </div>

                            <h3 class="text-xl font-bold text-gray-900 leading-snug">
                                <a href="{{ route('posts.show', $relatedPost->slug) }}"
                                    class="hover:text-indigo-600 transition-colors">
                                    {{ $relatedPost->title }}
                                </a>
                            </h3>

                            {{-- Tags --}}
                            @if ($relatedPost->tags->isNotEmpty())
                                <div class="flex flex-wrap gap-2 mt-3">
                                    @foreach ($relatedPost->tags as $tag)
                                        <a href="{{ route('tags.show', $tag->slug) }}"
                                            class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100 transition">
                                            {{ $tag->name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <p class="mt-3 text-gray-600 leading-relaxed">
                                {{ $relatedPost->excerpt }}
                            </p>

                            <a href="{{ route('posts.show', $relatedPost->slug) }}"
                                class="inline-block mt-5 font-semibold text-indigo-600 hover:text-indigo-800">
                                Read more &rarr;
                            </a>

                        </article>
                    @endforeach

                </div>
            </div>
        </section>
    @endif
@endsection
