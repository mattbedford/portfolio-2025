@extends('layouts.app')

@section('title', $project->title . ' - Matt Bedford')

@section('content')
    <div class="max-w-4xl">
        <!-- Back link -->
        <a href="{{ route('projects.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-8">
            ← Back to Work
        </a>

        <!-- Project header -->
        <h1 class="text-4xl font-bold mb-4">{{ $project->title }}</h1>

        @if($project->technologies)
            <div class="flex flex-wrap gap-2 mb-8">
                @foreach($project->technologies as $tech)
                    <span class="text-sm px-3 py-1 bg-gray-100 rounded">{{ $tech }}</span>
                @endforeach
            </div>
        @endif

        @if($project->url)
            <a href="{{ $project->url }}" target="_blank"
               class="inline-block mb-8 text-blue-600 hover:underline">
                View Live Project →
            </a>
        @endif

        <!-- Project image -->
        @if($project->image)
            <img src="{{ asset('storage/' . $project->image) }}"
                 alt="{{ $project->title }}"
                 class="w-full rounded-lg mb-12">
        @endif

        <!-- Project body (markdown) -->
        <div class="prose prose-lg max-w-none">
            @markdown($project->body)
        </div>
    </div>
@endsection
