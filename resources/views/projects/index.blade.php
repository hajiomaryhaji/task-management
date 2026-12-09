@extends('layouts.app')

@section('title', 'Projects')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Projects
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Manage your projects and associated tasks.
            </p>
        </div>

        <a href="{{ route('projects.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            + New Project
        </a>
    </div>

    {{-- Projects Table --}}
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

        <table class="w-full text-sm text-left">

            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4">Project</th>
                    <th class="px-6 py-4">Description</th>
                    <th class="px-6 py-4">Tasks</th>
                    <th class="px-6 py-4">Created</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse ($projects as $project)

                    <tr class="hover:bg-gray-50">

                        <td class="px-6 py-4 font-medium text-gray-800">
                            <a href="{{ route('projects.show', $project) }}"
                               class="hover:text-blue-600">
                                {{ $project->name }}
                            </a>
                        </td>

                        <td class="px-6 py-4 text-gray-500">
                            {{ Str::limit($project->description ?? 'No description', 60) }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full">
                                {{ $project->tasks_count }} tasks
                            </span>
                        </td>

                        <td class="px-6 py-4 text-gray-500">
                            {{ $project->created_at->format('d M Y') }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-3">

                                <a href="{{ route('projects.show', $project) }}"
                                   class="text-blue-600 hover:underline">
                                    View
                                </a>

                                <a href="{{ route('projects.edit', $project) }}"
                                   class="text-indigo-600 hover:underline">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('projects.destroy', $project) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this project?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 hover:underline">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <p class="text-lg font-medium">No projects found.</p>
                            <p class="text-sm mt-1">Create your first project to get started.</p>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="px-6 py-4">
            {{ $projects->links() }}
        </div>

    </div>

</div>

@endsection
