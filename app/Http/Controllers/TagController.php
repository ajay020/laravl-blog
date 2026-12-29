<?php

namespace App\Http\Controllers;

use App\Models\Tag;

class TagController extends Controller
{
    public function show(Tag $tag)
    {
        $posts = $tag->posts()
            ->with(['user', 'tags'])
            ->where('published', true)
            ->latest()
            ->paginate(5);

        return view('tags.show', compact('tag', 'posts'));
    }
}
