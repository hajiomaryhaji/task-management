<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Tasks
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Organize your work and manage task priorities.
        </p>
    </div>

    @if ($selectedProject)
        <span class="text-sm bg-blue-50 text-blue-700 px-4 py-2 rounded-lg">
            {{ $selectedProject->name }}
        </span>
    @endif

</div>
