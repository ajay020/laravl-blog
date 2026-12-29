<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->posts();

        $status = $request->query('status', 'all');

        if ($status === 'published') {
            $query->where('published', true);
        } elseif ($status === 'drafts') {
            $query->where('published', false);
        }

        $posts = $query
            ->with('tags')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('my-articles.index', compact('posts', 'status'));
    }
}
