<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
      
        $request->validate([
            'title' => 'required|min:3',
            'body' => 'required',
            'image' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

       
        Post::create([
            'title' => $request->title,
            'content' => $request->body, 
            'image' => $imagePath,
        ]);

        return redirect()->route('posts.index')->with('success', 'Post creato con successo!');
    }
}