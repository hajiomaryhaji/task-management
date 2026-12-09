<div
    id="edit-task-{{ $task->id }}"
    class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4"
>

    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Edit Task
        </h3>

        <form
            method="POST"
            action="{{ route('tasks.update', $task) }}"
            class="space-y-4"
        >

            @csrf
            @method('PUT')

            <div>

                <label
                    for="task-name-{{ $task->id }}"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Task Name
                </label>

                <input
                    type="text"
                    id="task-name-{{ $task->id }}"
                    name="name"
                    value="{{ $task->name }}"
                    required
                    class="w-full border rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                >

            </div>

            <div class="flex justify-end gap-3">

                <button
                    type="button"
                    onclick="document.getElementById('edit-task-{{ $task->id }}').classList.add('hidden')"
                    class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-50"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                >
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>
