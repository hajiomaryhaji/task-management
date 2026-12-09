@extends('layouts.app')

@section('title', 'Tasks')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    @include('tasks.partials.header')

    {{-- Project Selection --}}
    @include('tasks.partials.project-selector')

    @if ($selectedProject)

        {{-- Create Task --}}
        @include('tasks.partials.create-form')

        {{-- Task List --}}
        @include('tasks.partials.task-list')

    @else

        {{-- Empty State --}}
        @include('tasks.partials.empty-state')

    @endif

</div>

@endsection

@push('scripts')
    @vite('resources/js/tasks.js')
@endpush
