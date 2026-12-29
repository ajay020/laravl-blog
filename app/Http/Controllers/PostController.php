<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{

    public function index(Request $request)
    {
        $title = 'Latest Blog Posts';

        $search = $request->input('search');

        $posts = Post::with(['user', 'tags'])
            ->where('published', true)
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('home', compact('title', 'posts', 'search'));
    }


    public function about()
    {
        return view('about');
    }

    public function show(Post $post)
    {
        $post->load('tags', 'user');

        $relatedPosts = Post::with(['user', 'tags'])
            ->where('published', true)
            ->where('id', '!=', $post->id)
            ->whereHas('tags', function ($query) use ($post) {
                $query->whereIn('tags.id', $post->tags->pluck('id'));
            })
            ->latest()
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }

    public function create()
    {
        $tags = Tag::orderBy('name')->get();

        return view('posts.create', compact('tags'));
    }

    public function store(StorePostRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated) {

            $slug = str()->slug($validated['title']);

            $post = $request->user()->posts()->create([
                'title' => $validated['title'],
                'slug' => $slug,
                'excerpt' => $validated['excerpt'] ?? null,
                'body' => $validated['body'],
                'published' => $request->boolean('published'),
            ]);

            $this->syncTags($post, $validated['new_tags'] ?? '');
        });

        return redirect()->route('home')
            ->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        $newTags = $post->tags->pluck('name')->implode(', ');

        return view('posts.edit', compact('post', 'newTags'));
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        Gate::authorize('update', $post);

        $validated = $request->validated();

        DB::transaction(function () use ($request, $post, $validated) {

            $post->update([
                'title' => $validated['title'],
                'slug' => $validated['slug'],
                'excerpt' => $validated['excerpt'] ?? null,
                'body' => $validated['body'],
                'published' => $request->boolean('published'),
            ]);

            $this->syncTags($post, $validated['new_tags'] ?? '');
        });

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        // some logic to check if the user is authorized to delete the post
        Gate::authorize('delete', $post);

        $post->delete();

        return redirect()
            ->route('home')
            ->with('success', 'Post deleted successfully.');
    }

    private function syncTags(Post $post, ?string $newTags): void
    {
        // Split tags using commas.
        $newTags = explode(',', $newTags ?? '');

        // Remove whitespace and empty values.
        $newTags = array_filter(array_map('trim', $newTags));

        // Remove duplicate names (case-insensitive).
        $uniqueTags = [];

        foreach ($newTags as $name) {
            $uniqueTags[mb_strtolower($name)] = $name;
        }

        $tagIds = [];

        // Find existing tags or create new ones.
        foreach ($uniqueTags as $name) {

            $tag = Tag::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->first();

            if (!$tag) {
                $baseSlug = Str::slug($name);

                if ($baseSlug === '') {
                    continue;
                }

                $slug = $baseSlug;
                $counter = 2;

                // Ensure the slug is unique.
                while (Tag::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }

                $tag = Tag::create([
                    'name' => $name,
                    'slug' => $slug,
                ]);
            }

            $tagIds[] = $tag->id;
        }

        // Replace the post's existing tags.
        $post->tags()->sync($tagIds);
    }
}
