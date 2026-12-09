<div class="bg-white border rounded-xl p-5">

    <h2 class="text-lg font-semibold text-gray-800 mb-4">
        Add New Task
    </h2>

    <form method="POST"
          action="{{ route('tasks.store') }}"
          class="flex flex-col sm:flex-row gap-3">

        @csrf

        <input
            type="hidden"
            name="project_id"
            value="{{ $selectedProject->id }}"
        >

        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="What needs to be done?"
            required
            class="flex-1 border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none"
        >

        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium"
        >
            + Add Task
        </button>

    </form>

    @error('name')
        <p class="text-sm text-red-600 mt-2">
            {{ $message }}
        </p>
    @enderror

</div>
