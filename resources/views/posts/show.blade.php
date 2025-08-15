@extends('layout.layout')

@section('content')
<div class="max-w-2xl mx-auto shadow-lg rounded-lg bg-white p-10">
    <h1 class="text-2xl font-bold mb-4">{{ $post['title'] }}</h1>
    <p class="mb-4">{{ $post['content'] }}</p>
    <p class="text-gray-600 mb-4">Author: {{ $post['author'] }}</p>
    <p class="text-gray-600 mb-4">Created At: {{ $post['created_at'] }}</p>

    <div class="flex justify-center space-x-2">
        <a href="{{ route('posts.index') }}"
            class="text-blue-600 transition border-1 rounded-lg px-2 py-1 hover:bg-blue-500 hover:text-white hover:border-blue-600">Back to Posts</a>
        <a href="{{ route('posts.edit', $post['id']) }}"
            class="text-yellow-600 transition border-1 rounded-lg px-2 py-1 hover:bg-yellow-500 hover:text-white hover:border-yellow-600">Edit</a>
        <a href="{{ route('posts.destroy', $post['id']) }}"
            class="text-red-600 transition border-1 rounded-lg px-2 py-1 hover:bg-red-500 hover:text-white hover:border-red-600">Delete</a>
    </div>
</div>
@endsection