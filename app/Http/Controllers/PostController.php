<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function show(int $id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }
     public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:5|max:255|unique:posts',
            'content' => 'required|min:10'
        ]);

        Post::create([
            'title' => $validated['title'],
            'content' => $validated['content']
        ]);

        return redirect('/posts')->with('success', 'Post created successfully!');
    }
}