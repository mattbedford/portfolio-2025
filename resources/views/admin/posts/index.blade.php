@extends('layouts.app')

@section('title', 'Admin - Posts')

@section('content')
    <div>
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold">Manage Blog Posts</h1>
            <a href="{{ route('admin.posts.create') }}"
               class="bg-gray-900 text-white px-6 py-3 rounded hover:bg-gray-700 transition">
                + New Post
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($posts->count())
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Title</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Reading Time</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @foreach($posts as $post)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-medium">{{ $post->title }}</div>
                                @if($post->excerpt)
                                    <div class="text-sm text-gray-500">{{ Str::limit($post->excerpt, 60) }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($post->published_at && $post->published_at <= now())
                                    <span class="text-green-600 text-sm">Published</span>
                                @else
                                    <span class="text-gray-500 text-sm">Draft</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-600">{{ $post->reading_time ?? '-' }} min</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.posts.edit', $post) }}"
                                   class="text-blue-600 hover:underline text-sm mr-4">Edit</a>

                                <form action="{{ route('admin.posts.destroy', $post) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this post?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-600">No posts yet. Create your first one!</p>
        @endif
    </div>
@endsection
