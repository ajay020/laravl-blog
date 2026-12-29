@extends('layouts.app')

@section('title', 'My Articles')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Page Heading --}}
        <div class="mb-10 border-b border-gray-200 pb-8">
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 mb-3">
                Author Dashboard
            </p>

            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-gray-900">
                My Articles
            </h1>

            <p class="mt-4 text-lg text-gray-500">
                Manage your published articles and unpublished drafts.
            </p>
        </div>

        {{-- Status Filters --}}
        <div class="flex flex-wrap gap-3 mb-8">

            <a href="{{ route('my-articles.index') }}"
                class="px-4 py-2 rounded-lg text-sm font-semibold transition
                {{ $status === 'all' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                All Articles
            </a>

            <a href="{{ route('my-articles.index', ['status' => 'published']) }}"
                class="px-4 py-2 rounded-lg text-sm font-semibold transition
                {{ $status === 'published' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Published
            </a>

            <a href="{{ route('my-articles.index', ['status' => 'drafts']) }}"
                class="px-4 py-2 rounded-lg text-sm font-semibold transition
                {{ $status === 'drafts' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Drafts
            </a>

        </div>

        {{-- Articles --}}
        @forelse ($posts as $post)

            <article class="rounded-xl border border-gray-200 bg-white p-6 mb-5 hover:shadow-md transition-shadow">

                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

                    <div class="flex-1">

                        {{-- Title --}}
                        <h2 class="text-xl font-bold text-gray-900">
                            {{ $post->title }}
                        </h2>

                        {{-- Status and Date --}}
                        <div class="flex flex-wrap items-center gap-3 mt-3">

                            @if ($post->published)
                                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                    Published
                                </span>
                            @else
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                    Draft
                                </span>
                            @endif

                            <span class="text-sm text-gray-500">
                                Updated {{ $post->updated_at->format('M d, Y') }}
                            </span>

                        </div>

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

                        {{-- Excerpt --}}
                        <p class="mt-3 text-gray-600 leading-relaxed">
                            {{ $post->excerpt }}
                        </p>

                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-3">

                        <a href="{{ route('posts.edit', $post) }}"
                            class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition">
                            Edit
                        </a>

                        @if ($post->published)
                            <a href="{{ route('posts.show', $post) }}"
                                class="text-sm font-semibold text-gray-600 hover:text-gray-900 transition">
                                View
                            </a>
                        @endif

                    </div>

                </div>

            </article>

        @empty

            <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 py-16 text-center">
                <h2 class="text-xl font-semibold text-gray-900">
                    No articles found
                </h2>

                <p class="mt-2 text-gray-500">
                    You don't have any articles in this category yet.
                </p>
            </div>

        @endforelse

        {{-- Pagination --}}
        <div class="mt-10">
            {{ $posts->links() }}
        </div>

    </div>
@endsection
