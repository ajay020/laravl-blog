<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index(Request $request)
    {
        $title = 'Latest Blog Posts';

        $search = $request->input('search');

        $posts = Post::with('user')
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
        return view('posts.show', ['post' => $post]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(StorePostRequest $request)
    {
        $validated = $request->validated();

        $slug = str()->slug($validated['title']);

        $request->user()->posts()->create([
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'],
            'published' => $request->boolean('published'),
        ]);

        return redirect()->route('home')
            ->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        // dd($request->all());

        Gate::authorize('update', $post);

        // Validate the request data
        $validated = $request->validated();

        $validated['published'] = $request->boolean('published');

        $post->update($validated);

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
}
