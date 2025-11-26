@extends('layouts.app')

@section('title', 'Admin - Projects')

@section('content')
    <div>
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold">Manage Projects</h1>
            <a href="{{ route('admin.projects.create') }}"
               class="bg-gray-900 text-white px-6 py-3 rounded hover:bg-gray-700 transition">
                + New Project
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($projects->count())
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Title</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Featured</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @foreach($projects as $project)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-medium">{{ $project->title }}</div>
                                <div class="text-sm text-gray-500">{{ Str::limit($project->description, 60) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($project->published_at && $project->published_at <= now())
                                    <span class="text-green-600 text-sm">Published</span>
                                @else
                                    <span class="text-gray-500 text-sm">Draft</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($project->featured)
                                    <span class="text-blue-600 text-sm">⭐ Yes</span>
                                @else
                                    <span class="text-gray-400 text-sm">No</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.projects.edit', $project) }}"
                                   class="text-blue-600 hover:underline text-sm mr-4">Edit</a>

                                <form action="{{ route('admin.projects.destroy', $project) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this project?');">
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
            <p class="text-gray-600">No projects yet. Create your first one!</p>
        @endif
    </div>
@endsection
