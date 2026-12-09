<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>
            @yield('title', 'Task Management')
        </title>

        @fonts

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 min-h-screen flex flex-col">

    {{-- Navigation --}}
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">

            <a href="/"
            class="text-xl font-bold text-blue-600">
                Task Management
            </a>

            <div class="flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('projects.index') }}"
                class="text-gray-600 hover:text-blue-600">
                    Projects
                </a>

                <a href="{{ route('tasks.index') }}"
                class="text-gray-600 hover:text-blue-600">
                    Tasks
                </a>
            </div>

        </div>
    </nav>

    {{-- Main Content --}}
    <main class="max-w-7xl w-full mx-auto px-4 py-8 flex-1">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    {{-- Footer --}}
    <footer class="text-center text-gray-500 text-sm py-6">
        &copy; {{ date('Y') }} Task Management System.
        All rights reserved.
    </footer>

</body>
</html>
