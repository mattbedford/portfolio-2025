@extends('layouts.app')

@section('title', 'About - Your Name')

@section('content')
    <div class="max-w-3xl">
        <h1 class="text-4xl font-bold mb-8">About Me</h1>

        <div class="prose prose-lg max-w-none">
            <p class="text-lg text-gray-700 leading-relaxed mb-6">
                I'm a developer based in [Your Location] with a passion for building
                web applications that are both functional and maintainable.
            </p>

            <h2 class="text-2xl font-bold mt-8 mb-4">What I Do</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                I specialize in backend development with Laravel and PHP, creating robust
                systems that scale. I believe in writing clean, well-documented code and
                keeping things simple when possible.
            </p>

            <h2 class="text-2xl font-bold mt-8 mb-4">Skills & Technologies</h2>
            <ul class="list-disc list-inside text-gray-700 space-y-2 mb-6">
                <li>PHP & Laravel</li>
                <li>MySQL / SQLite</li>
                <li>HTML, CSS, Tailwind</li>
                <li>Git & Version Control</li>
                <li>API Development</li>
            </ul>

            <h2 class="text-2xl font-bold mt-8 mb-4">Get In Touch</h2>
            <p class="text-gray-700 leading-relaxed">
                I'm always interested in hearing about new projects and opportunities.
                Feel free to reach out via email at
                <a href="mailto:your@email.com" class="text-blue-600 hover:underline">your@email.com</a>
            </p>
        </div>
    </div>
@endsection
