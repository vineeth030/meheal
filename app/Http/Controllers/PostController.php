<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController
{
    public function home()
    {
        $latestPosts = Post::published()->take(3)->get();

        return view('home', compact('latestPosts'));
    }

    public function index()
    {
        $posts = Post::published()->paginate(9);

        return view('posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        if (!$post->published_at || $post->published_at->isFuture()) {
            abort(404);
        }

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }

    public function viewSubscribe()
    {
        return view('subscribe');
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'name'  => 'required|max:255',
            'email' => 'required|email',
        ]);

        // Save to your database, Google Sheets, Mailchimp, SES, etc.
        // For now, just return success.

        return back()->with('success', 'Thank you for subscribing!');
    }
}
