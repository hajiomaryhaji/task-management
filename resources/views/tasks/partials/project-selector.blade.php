<div class="bg-white border rounded-xl p-5">

    <label for="project_id"
           class="block text-sm font-medium text-gray-700 mb-2">
        Select Project
    </label>

    <form method="GET" action="{{ route('tasks.index') }}">

        <select
            id="project_id"
            name="project_id"
            onchange="this.form.submit()"
            class="w-full sm:max-w-md border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
        >
            @forelse ($projects as $project)

                <option
                    value="{{ $project->id }}"
                    @selected($selectedProject?->id === $project->id)
                >
                    {{ $project->name }}
                </option>
            @empty
                <option value="">Choose a project</option>
            @endforelse

        </select>

    </form>

</div>
