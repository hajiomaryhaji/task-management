<div
    data-id="{{ $task->id }}"
    class="flex items-center justify-between gap-4 px-5 py-4 hover:bg-gray-50 transition"
>

    {{-- Task Information --}}
    <div class="flex items-center gap-4 min-w-0">

        <button
            type="button"
            class="drag-handle cursor-grab active:cursor-grabbing text-gray-400 hover:text-gray-700"
            title="Drag to reorder"
        >
            ⠿
        </button>

        <span class="task-priority flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-700 text-sm font-semibold shrink-0">
            {{ $task->priority }}
        </span>

        <div class="min-w-0">

            <p class="text-sm font-medium text-gray-800 break-words">
                {{ $task->name }}
            </p>

            <p class="text-xs text-gray-400 mt-1">
                Created {{ $task->created_at->diffForHumans() }}
            </p>

        </div>

    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-3 shrink-0">

        <button
            type="button"
            onclick="document.getElementById('edit-task-{{ $task->id }}').classList.remove('hidden')"
            class="text-sm text-indigo-600 hover:text-indigo-800"
        >
            Edit
        </button>

        <form
            method="POST"
            action="{{ route('tasks.destroy', $task) }}"
            onsubmit="return confirm('Are you sure you want to delete this task?')"
        >

            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="text-sm text-red-600 hover:text-red-800"
            >
                Delete
            </button>

        </form>

    </div>

</div>

{{-- Edit Modal --}}
@include('tasks.partials.edit-modal', ['task' => $task])
