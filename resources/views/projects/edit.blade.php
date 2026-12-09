@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')

<div class="max-w-2xl mx-auto">

    <div class="mb-6">

        <a href="{{ route('projects.index') }}"
           class="text-sm text-blue-600 hover:underline">
            ← Back to Projects
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">
            Edit Project
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Update your project information.
        </p>

    </div>

    <div class="bg-white rounded-xl shadow-sm border p-6">

        <form method="POST"
              action="{{ route('projects.update', $project) }}"
              class="space-y-5">

            @csrf
            @method('PUT')

            {{-- Project Name --}}
            <div>
                <label for="name"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Project Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $project->name) }}"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none"
                >

                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none"
                >{{ old('description', $project->description) }}</textarea>

                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex justify-end gap-3 pt-4 border-t">

                <a href="{{ route('projects.index') }}"
                   class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-50">
                    Cancel
                </a>

                <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
