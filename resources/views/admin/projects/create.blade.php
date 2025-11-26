@extends('layouts.app')

@section('title', 'Create Project')

@section('content')
    <div class="max-w-3xl">
        <h1 class="text-4xl font-bold mb-8">Create New Project</h1>

        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium mb-2">Title *</label>
                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old('title') }}"
                       class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                       required>
                @error('title')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium mb-2">Short Description *</label>
                <textarea id="description"
                          name="description"
                          rows="3"
                          class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                          required>{{ old('description') }}</textarea>
                <p class="text-sm text-gray-500 mt-1">Appears on project cards</p>
                @error('description')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Body (Markdown) -->
            <div>
                <label for="body" class="block text-sm font-medium mb-2">Full Case Study (Markdown) *</label>
                <textarea id="body"
                          name="body"
                          rows="15"
                          class="w-full border border-gray-300 rounded px-4 py-2 font-mono text-sm focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                          required>{{ old('body') }}</textarea>
                <p class="text-sm text-gray-500 mt-1">Write in Markdown format</p>
                @error('body')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image -->
            <div>
                <label for="image" class="block text-sm font-medium mb-2">Project Image</label>
                <input type="file"
                       id="image"
                       name="image"
                       accept="image/*"
                       class="w-full border border-gray-300 rounded px-4 py-2">
                @error('image')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- URL -->
            <div>
                <label for="url" class="block text-sm font-medium mb-2">Live Project URL</label>
                <input type="url"
                       id="url"
                       name="url"
                       value="{{ old('url') }}"
                       placeholder="https://example.com"
                       class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                @error('url')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Technologies -->
            <div>
                <label for="technologies" class="block text-sm font-medium mb-2">Technologies</label>
                <input type="text"
                       id="technologies"
                       name="technologies"
                       value="{{ old('technologies') }}"
                       placeholder="Laravel, Vue, Tailwind"
                       class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                <p class="text-sm text-gray-500 mt-1">Comma-separated list</p>
                @error('technologies')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Featured -->
            <div>
                <label class="flex items-center">
                    <input type="checkbox"
                           name="featured"
                           value="1"
                           {{ old('featured') ? 'checked' : '' }}
                           class="rounded border-gray-300 text-gray-900 focus:ring-gray-900">
                    <span class="ml-2 text-sm">Feature this project</span>
                </label>
            </div>

            <!-- Published At -->
            <div>
                <label for="published_at" class="block text-sm font-medium mb-2">Publish Date</label>
                <input type="datetime-local"
                       id="published_at"
                       name="published_at"
                       value="{{ old('published_at') }}"
                       class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                <p class="text-sm text-gray-500 mt-1">Leave empty to save as draft</p>
                @error('published_at')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex gap-4">
                <button type="submit"
                        class="bg-gray-900 text-white px-6 py-3 rounded hover:bg-gray-700 transition">
                    Create Project
                </button>
                <a href="{{ route('admin.projects.index') }}"
                   class="border border-gray-300 px-6 py-3 rounded hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
