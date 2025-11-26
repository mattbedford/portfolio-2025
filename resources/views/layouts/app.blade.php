<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Matt Bedford - PHP Software Developer')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-white text-gray-900">
<!-- Navigation -->
<header class="border-b border-gray-200">
    <nav class="max-w-6xl mx-auto px-6 py-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-xl font-bold">Matt Bedford</a>

            <ul class="flex gap-8">
                <li><a href="{{ route('home') }}" class="hover:text-gray-600">Home</a></li>
                <li><a href="{{ route('about') }}" class="hover:text-gray-600">About</a></li>
                <li><a href="{{ route('projects.index') }}" class="hover:text-gray-600">Work</a></li>
                <li><a href="{{ route('posts.index') }}" class="hover:text-gray-600">Blog</a></li>
            </ul>
        </div>
    </nav>
</header>

<!-- Main Content -->
<main class="max-w-6xl mx-auto px-6 py-12">
    @yield('content')
</main>

<!-- Footer -->
<footer class="border-t border-gray-200 mt-20">
    <div class="max-w-6xl mx-auto px-6 py-12">
        <div class="flex justify-between items-center">
            <p class="text-gray-600">&copy; {{ date('Y') }} Your Name</p>

            <div class="flex gap-6">
                <a href="https://github.com/yourusername" target="_blank" class="text-gray-600 hover:text-gray-900">GitHub</a>
                <a href="https://linkedin.com/in/yourusername" target="_blank" class="text-gray-600 hover:text-gray-900">LinkedIn</a>
                <a href="mailto:your@email.com" class="text-gray-600 hover:text-gray-900">Email</a>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
