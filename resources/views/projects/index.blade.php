@extends('layouts.app')

@section('title', 'Work - Matt Bedford')

@section('content')
    <div>
        <h1 class="text-4xl font-bold mb-4">Work</h1>
        <p class="text-xl text-gray-600 mb-12">A selection of projects I've worked on</p>

        @if($projects->count())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($projects as $project)
                    <a href="{{ route('projects.show', $project->slug) }}"
                       class="group border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition">

                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}"
                                 alt="{{ $project->title }}"
                                 class="w-full h-64 object-cover">
                        @else
                            <div class="w-full h-64 bg-gray-100 flex items-center justify-center">
                                <span class="text-gray-400">No image</span>
                            </div>
                        @endif

                        <div class="p-6">
                            <h2 class="text-2xl font-bold mb-2 group-hover:text-gray-600 transition">
                                {{ $project->title }}
                            </h2>
                            <p class="text-gray-600 mb-4">{{ $project->description }}</p>

                            @if($project->technologies)
                                <div class="flex flex-wrap gap-2">
                                    @foreach($project->technologies as $tech)
                                        <span class="text-sm px-3 py-1 bg-gray-100 rounded">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-gray-600">No projects yet. Check back soon!</p>
        @endif
    </div>
@endsection
