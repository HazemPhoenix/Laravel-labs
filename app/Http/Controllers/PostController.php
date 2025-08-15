<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public $posts = [
        ['id' => 1, 'title' => 'Sample Post', 'content' => 'This is a sample post content.', 'author' => 'John Doe', 'created_at' => '2023-10-01'],
        ['id' => 2, 'title' => 'Another Post', 'content' => 'This is another post content.', 'author' => 'Jane Smith', 'created_at' => '2023-10-02'],
        ['id' => 3, 'title' => 'Third Post', 'content' => 'This is the content of the third post.', 'author' => 'Alice Johnson', 'created_at' => '2023-10-03'],
        ['id' => 4, 'title' => 'Fourth Post', 'content' => 'This is the content of the fourth post.', 'author' => 'Bob Brown', 'created_at' => '2023-10-04'],
        ['id' => 5, 'title' => 'Fifth Post', 'content' => 'This is the content of the fifth post.', 'author' => 'Charlie Davis', 'created_at' => '2023-10-05']
    ];

    public $authors = [
        ['id' => 1, 'name' => 'John Doe'],
        ['id' => 2, 'name' => 'Jane Smith'],
        ['id' => 3, 'name' => 'Alice Johnson'],
        ['id' => 4, 'name' => 'Bob Brown'],
        ['id' => 5, 'name' => 'Charlie Davis']
    ];

    public function index()
    {
        return view('posts.index', ['posts' => $this->posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|min:5|max:255',
            'content' => 'required|string|min:10|max:1000',
            'author' => 'required|string|min:1|max:255',
        ]);

        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = array_filter($this->posts, function ($post) use ($id) {
            return $post['id'] == $id;
        });

        return view('posts.show', ['post' => reset($post)]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = array_filter($this->posts, function ($post) use ($id) {
            return $post['id'] == $id;
        });

        return view('posts.edit', ['post' => reset($post), 'authors' => $this->authors]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|min:5|max:255',
            'content' => 'required|string|min:10|max:1000'
        ]);

        return redirect()->route('posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
