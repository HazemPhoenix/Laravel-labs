<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $posts = Post::paginate(5);
        return view('posts.index', ['posts' => $posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $authors = User::all();
        return view('posts.create', ['authors' => $authors]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|min:5|max:255',
            'content' => 'required|string|min:10|max:1000',
            'author' => 'required|integer|exists:users,id',
        ]);

        Post::create([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'author' => $request->input('author'),
        ]);


        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return view('posts.notfound');
        }

        $author = $post->author()->first()->name;
        return view('posts.show', ['post' => $post, 'author' => $author]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::where('id', $id)->get()->first();
        $authors = User::all();

        if (!$post) {
            return view('posts.notfound');
        }

        return view('posts.edit', ['post' => $post, 'authors' => $authors]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post = Post::find($id); // Remove ->first() as find() already returns a single model

        if (!$post) {
            return view('posts.notfound');
        }

        $request->validate([
            'title' => 'required|string|min:5|max:255',
            'content' => 'required|string|min:10|max:1000',
            'author' => 'integer|exists:users,id', // Validate author as user ID if provided
        ]);

        $post->update($request->only(['title', 'content', 'author']));

        return redirect()->route('posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Post::destroy($id);
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }
}
