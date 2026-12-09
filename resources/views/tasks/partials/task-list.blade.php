<div class="bg-white border rounded-xl overflow-hidden">

    {{-- List Header --}}
    <div class="px-5 py-4 border-b flex items-center justify-between">

        <div>
            <h2 class="text-lg font-semibold text-gray-800">
                Task List
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Drag tasks to change their priority.
            </p>
        </div>

        <span class="text-sm bg-gray-100 text-gray-600 px-3 py-1 rounded-full">
            {{ $tasks->count() }} Tasks
        </span>

    </div>

    {{-- Tasks --}}
    <div
        id="task-list"
        data-reorder-url="{{ route('projects.tasks.reorder', $selectedProject) }}"
        class="divide-y divide-gray-100"
    >

        @forelse ($tasks as $task)

            @include('tasks.partials.task-item', ['task' => $task])

        @empty

            <div class="text-center py-12 px-4">

                <div class="text-4xl text-gray-300 mb-3">
                    ☑
                </div>

                <h3 class="text-gray-700 font-medium">
                    No tasks yet
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Add your first task to get started.
                </p>

            </div>

        @endforelse

    </div>

    @if ($tasks->isNotEmpty())

        <div class="px-5 py-3 border-t bg-gray-50">
            <p class="text-xs text-gray-500">
                Drag and drop tasks to automatically update their priorities.
            </p>
        </div>

    @endif

</div>
