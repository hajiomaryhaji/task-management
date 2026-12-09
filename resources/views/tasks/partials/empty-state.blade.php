<div class="bg-white border rounded-xl text-center py-16 px-5">

    <div class="text-4xl text-gray-300 mb-4">
        📋
    </div>

    <h2 class="text-lg font-semibold text-gray-800">
        Select a Project
    </h2>

    <p class="text-sm text-gray-500 mt-2">
        Choose a project above to view and manage its tasks.
    </p>

    @if ($projects->isEmpty())

        <a href="{{ route('projects.create') }}"
           class="inline-block mt-5 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm">
            Create Your First Project
        </a>

    @endif

</div>
