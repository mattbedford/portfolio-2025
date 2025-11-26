@extends('layouts.app')

@section('title', 'Blog - Matt Bedford')

@section('content')
    <div>
        <h1 class="text-4xl font-bold mb-4">Blog</h1>
        <p class="text-xl text-gray-600 mb-12">Thoughts on development, technology, and building things</p>

        @if($posts->count())
            <div class="space-y-12">
                @foreach($posts as $post)
                    <article class="border-b border-gray-200 pb-12 last:border-0">
                        <a href="{{ route('posts.show', $post->slug) }}" class="group">
                            <h2 class="text-3xl font-bold mb-3 group-hover:text-gray-600 transition">
                                {{ $post->title }}
                            </h2>
                        </a>

                        <div class="text-gray-500 text-sm mb-4">
                            {{ $post->published_at->format('F j, Y') }}
                            @if($post->reading_time)
                                · {{ $post->reading_time }} min read
                            @endif
                        </div>

                        @if($post->excerpt)
                            <p class="text-gray-700 leading-relaxed mb-4">{{ $post->excerpt }}</p>
                        @endif

                        <a href="{{ route('posts.show', $post->slug) }}"
                           class="text-blue-600 hover:underline">
                            Read more →
                        </a>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        @else
            <p class="text-gray-600">No posts yet. Check back soon!</p>
        @endif
    </div>
@endsection
