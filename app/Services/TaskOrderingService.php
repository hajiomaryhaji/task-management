<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TaskOrderingService
{
    public function reorder(Project $project, array $taskIds): void
    {
        DB::transaction(function () use ($project, $taskIds) {

            // Normalize submitted IDs.
            $submittedIds = array_map('intval', $taskIds);

            // Retrieve and lock project tasks.
            $tasks = $project->tasks()
                ->lockForUpdate()
                ->get();

            // Get existing task IDs.
            $existingIds = $tasks->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            // Check for duplicate IDs.
            if (count($submittedIds) !== count(array_unique($submittedIds))) {
                throw ValidationException::withMessages([
                    'task_ids' => 'Duplicate task IDs are not allowed.',
                ]);
            }

            // Compare task membership regardless of ordering.
            $submittedForComparison = $submittedIds;
            $existingForComparison = $existingIds;

            sort($submittedForComparison);
            sort($existingForComparison);

            if ($submittedForComparison !== $existingForComparison) {
                throw ValidationException::withMessages([
                    'task_ids' => 'Invalid task ordering.',
                ]);
            }

            // Move existing priorities to a temporary range.
            $temporaryPriority = ($tasks->max('priority') ?? 0)
                + $tasks->count() + 1;

            foreach ($tasks as $index => $task) {
                $task->update([
                    'priority' => $temporaryPriority + $index,
                ]);
            }

            // Assign final priorities based on submitted order.
            foreach ($submittedIds as $index => $taskId) {
                $project->tasks()
                    ->whereKey($taskId)
                    ->update([
                        'priority' => $index + 1,
                    ]);
            }
        });
    }
}
