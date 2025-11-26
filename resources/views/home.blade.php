@extends('layouts.app')

@section('title', 'Home - Your Name')

@section('content')
    <div class="max-w-3xl">
        <h1 class="text-5xl font-bold mb-6">
            Hi, I'm Your Name 👋
        </h1>

        <p class="text-xl text-gray-700 leading-relaxed mb-8">
            I'm a developer focused on building clean, functional web applications.
            I work with Laravel, PHP, and modern web technologies to create solutions
            that solve real problems.
        </p>

        <div class="flex gap-4">
            <a href="{{ route('projects.index') }}"
               class="inline-block bg-gray-900 text-white px-6 py-3 rounded hover:bg-gray-700 transition">
                View My Work
            </a>
            <a href="{{ route('about') }}"
               class="inline-block border border-gray-900 text-gray-900 px-6 py-3 rounded hover:bg-gray-50 transition">
                More About Me
            </a>
        </div>
    </div>
@endsection
