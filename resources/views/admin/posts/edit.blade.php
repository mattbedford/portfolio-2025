@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
    <div class="max-w-3xl">
        <h1 class="text-4xl font-bold mb-8">Edit Blog Post</h1>

        <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium mb-2">Title *</label>
                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old('title', $post->title) }}"
                       class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                       required>
                @error('title')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Excerpt -->
            <div>
                <label for="excerpt" class="block text-sm font-medium mb-2">Excerpt</label>
                <textarea id="excerpt"
                          name="excerpt"
                          rows="3"
                          class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-gray-900 focus:border-transparent">{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Body (Markdown) -->
            <div>
                <label for="body" class="block text-sm font-medium mb-2">Post Content (Markdown) *</label>
                <textarea id="body"
                          name="body"
                          rows="20"
                          class="w-full border border-gray-300 rounded px-4 py-2 font-mono text-sm focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                          required>{{ old('body', $post->body) }}</textarea>
                <p class="text-sm text-gray-500 mt-1">Reading time will be recalculated on save.</p>
                @error('body')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Current Image -->
            @if($post->image)
                <div>
                    <label class="block text-sm font-medium mb-2">Current Image</label>
                    <img src="{{ asset('storage/' . $post->image) }}"
                         alt="{{ $post->title }}"
                         class="w-64 h-auto rounded border border-gray-200">
                </div>
            @endif

            <!-- Image -->
            <div>
                <label for="image" class="block text-sm font-medium mb-2">
                    {{ $post->image ? 'Replace Image' : 'Featured Image' }}
                </label>
                <input type="file"
                       id="image"
                       name="image"
                       accept="image/*"
                       class="w-full border border-gray-300 rounded px-4 py-2">
                @error('image')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Published At -->
            <div>
                <label for="published_at" class="block text-sm font-medium mb-2">Publish Date</label>
                <input type="datetime-local"
                       id="published_at"
                       name="published_at"
                       value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                       class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                @error('published_at')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex gap-4">
                <button type="submit"
                        class="bg-gray-900 text-white px-6 py-3 rounded hover:bg-gray-700 transition">
                    Update Post
                </button>
                <a href="{{ route('admin.posts.index') }}"
                   class="border border-gray-300 px-6 py-3 rounded hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
