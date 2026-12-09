@extends('layouts.app')

@section('title', $project->name)

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">

        <div>
            <a href="{{ route('projects.index') }}"
               class="text-sm text-blue-600 hover:underline">
                ← Back to Projects
            </a>

            <h1 class="text-2xl font-bold text-gray-800 mt-3">
                {{ $project->name }}
            </h1>

            <p class="text-gray-500 text-sm mt-1">
                {{ $project->description ?? 'No project description.' }}
            </p>
        </div>

        <div class="flex gap-3">

            <a href="{{ route('projects.edit', $project) }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Edit Project
            </a>

            <a href="{{ route('tasks.index', ['project_id' => $project->id]) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Manage Tasks
            </a>

        </div>

    </div>

    {{-- Project Statistics --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white rounded-xl border p-5">
            <p class="text-sm text-gray-500">Total Tasks</p>
            <p class="text-2xl font-bold mt-2">
                {{ $project->tasks_count }}
            </p>
        </div>

        <div class="bg-white rounded-xl border p-5">
            <p class="text-sm text-gray-500">Created</p>
            <p class="text-lg font-semibold mt-2">
                {{ $project->created_at->format('d M Y') }}
            </p>
        </div>

        <div class="bg-white rounded-xl border p-5">
            <p class="text-sm text-gray-500">Last Updated</p>
            <p class="text-lg font-semibold mt-2">
                {{ $project->updated_at->format('d M Y') }}
            </p>
        </div>

    </div>

    {{-- Tasks --}}
    <div class="bg-white rounded-xl border p-6">

        <div class="flex items-center justify-between mb-5">

            <h2 class="text-lg font-semibold text-gray-800">
                Project Tasks
            </h2>

            <a href="{{ route('tasks.index', ['project_id' => $project->id]) }}"
               class="text-blue-600 text-sm hover:underline">
                Manage Tasks →
            </a>

        </div>

        @forelse ($project->tasks as $task)

            <div class="flex items-center gap-4 border-b py-4 last:border-0">

                <span class="text-sm font-bold text-gray-400">
                    {{ $task->priority }}
                </span>

                <span class="text-gray-700">
                    {{ $task->name }}
                </span>

            </div>

        @empty

            <p class="text-center text-gray-500 py-8">
                No tasks have been added to this project yet.
            </p>

        @endforelse

    </div>

</div>

@endsection
