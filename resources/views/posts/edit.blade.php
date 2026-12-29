@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
    <div class="max-w-2xl mx-auto px-4 py-10">

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">

            {{-- Heading --}}
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900">
                    Edit Post
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    Make changes to your post and save your updates.
                </p>
            </div>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="rounded-lg bg-red-50 border border-red-200 p-4 mb-6">
                    <p class="font-semibold text-red-700 text-sm mb-2">
                        Please fix the following errors:
                    </p>

                    <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('posts.update', $post) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Title --}}
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                        Title
                    </label>

                    <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}"
                        placeholder="Enter your post title"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('title')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror

                    @error('slug')
                        <p class="text-red-600 text-sm mt-2">
                            Title is already taken.
                        </p>
                    @enderror
                </div>

                {{-- Excerpt --}}
                <div>
                    <label for="excerpt" class="block text-sm font-semibold text-gray-700 mb-2">
                        Excerpt
                    </label>

                    <textarea name="excerpt" id="excerpt" rows="3" placeholder="Write a short summary of your post..."
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm resize-y focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('excerpt', $post->excerpt) }}</textarea>

                    @error('excerpt')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Add New Tags --}}
                <div>
                    <label for="new_tags" class="block text-sm font-semibold text-gray-700 mb-2">
                        Add Tags
                    </label>

                    <input type="text" name="new_tags" id="new_tags" value="{{ old('new_tags', $newTags) }}"
                        placeholder="e.g. API Development, Testing, REST API"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    <p class="text-xs text-gray-500 mt-2">
                        Enter multiple tags separated by commas.
                    </p>

                    @error('new_tags')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Body --}}
                <div>
                    <label for="body" class="block text-sm font-semibold text-gray-700 mb-2">
                        Content
                    </label>

                    <textarea name="body" id="body" rows="12" placeholder="Write your post content here..."
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm leading-7 resize-y focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('body', $post->body) }}</textarea>

                    @error('body')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Published --}}
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <label for="published" class="flex items-center gap-3 cursor-pointer">

                        <input type="hidden" name="published" value="0">

                        <input type="checkbox" name="published" id="published" value="1" @checked(old('published', $post->published))
                            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">

                        <span>
                            <span class="block text-sm font-semibold text-gray-700">
                                Publish this post
                            </span>
                            <span class="block text-xs text-gray-500 mt-1">
                                Make this post visible to readers.
                            </span>
                        </span>
                    </label>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-200">

                    <a href="{{ route('posts.show', $post) }}"
                        class="text-center px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition">
                        Cancel
                    </a>

                    <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Update Post
                    </button>

                </div>

            </form>
        </div>
    </div>
@endsection
