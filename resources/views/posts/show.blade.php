@extends('layouts.app')

@section('title', $post->title . ' - Matt Bedford')

@section('content')
    <article class="max-w-3xl">
        <!-- Back link -->
        <a href="{{ route('posts.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-8">
            ← Back to Blog
        </a>

        <!-- Post header -->
        <h1 class="text-4xl font-bold mb-4">{{ $post->title }}</h1>

        <div class="text-gray-500 text-sm mb-8">
            {{ $post->published_at->format('F j, Y') }}
            @if($post->reading_time)
                · {{ $post->reading_time }} min read
            @endif
        </div>

        <!-- Featured image -->
        @if($post->image)
            <img src="{{ asset('storage/' . $post->image) }}"
                 alt="{{ $post->title }}"
                 class="w-full rounded-lg mb-12">
        @endif

        <!-- Post body (markdown) -->
        <div class="prose prose-lg max-w-none">
            @markdown($post->body)
        </div>
    </article>
@endsection
