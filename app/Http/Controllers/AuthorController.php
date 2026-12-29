<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function show(User $user)
    {
        $posts = $user->posts()
            ->where('published', true)
            ->with('tags')
            ->latest()
            ->paginate(6);

        return view('authors.show', compact('user', 'posts'));
    }
}
