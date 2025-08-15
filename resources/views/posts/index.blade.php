@extends('layout.layout')


@section('content')
<table class="min-w-full divide-y divide-gray-200 border border-gray-200 ">
    <thead class="bg-gray-50">
        <tr>
            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                Title
            </th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                Content
            </th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                Author
            </th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                Created At
            </th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                Actions
            </th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        @foreach ($posts as $post)
        <tr>
            <td class="text-center p-3">{{ $post['title'] }}</td>
            <td class="text-center p-3">{{ $post['content'] }}</td>
            <td class="text-center p-3">{{ $post['author'] }}</td>
            <td class="text-center p-3">{{ $post['created_at'] }}</td>
            <td>
                <div class="flex justify-center space-x-2">
                    <a href="{{ route('posts.show', $post['id']) }}"
                        class="text-blue-600 transition border-1 rounded-lg px-2 py-1 hover:bg-blue-500 hover:text-white hover:border-blue-600">View</a>
                    <a href="{{ route('posts.edit', $post['id']) }}"
                        class="text-yellow-600 transition border-1 rounded-lg px-2 py-1 hover:bg-yellow-500 hover:text-white hover:border-yellow-600">Edit</a>
                    <a href="{{ route('posts.destroy', $post['id']) }}"
                        class="text-red-600 transition border-1 rounded-lg px-2 py-1 hover:bg-red-500 hover:text-white hover:border-red-600 ">Delete</a>
                </div>
            </td>
            </div>
            @endforeach
        </tr>
    </tbody>
</table>

@endsection