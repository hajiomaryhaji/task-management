<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Services\TaskOrderingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    // Display tasks
    public function index(Request $request)
    {
        $projects = Project::orderBy('name')->get();

        // Use the requested project or default to the first project.
        $projectId = $request->integer('project_id') ?: $projects->first()?->id;

        $selectedProject = $projectId
            ? Project::findOrFail($projectId)
            : null;

        $tasks = $selectedProject
            ? $selectedProject->tasks()->orderBy('priority')->get()
            : collect();

        return view('tasks.index', compact(
            'projects',
            'selectedProject',
            'tasks'
        ));
    }

    // Create task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|integer|exists:projects,id',
            'name' => 'required|string|max:255',
        ]);

        $project = Project::findOrFail($validated['project_id']);

        $priority = ($project->tasks()->max('priority') ?? 0) + 1;

        $project->tasks()->create([
            'name' => $validated['name'],
            'priority' => $priority,
        ]);

        return back(201)->with('success', 'Task created successfully.');
    }

    // Update task
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $task->update($validated);

        return back()->with('success', 'Task updated successfully.');
    }

    // Delete task
    public function destroy(Task $task)
    {
        $project = $task->project;

        DB::transaction(function () use ($task, $project) {
            $task->delete();

            $remainingTasks = $project->tasks()
                ->orderBy('priority')
                ->get();

            foreach ($remainingTasks as $index => $remainingTask) {
                $remainingTask->update(['priority' => $index + 1]);
            }
        });

        return back()->with('success', 'Task deleted successfully.');
    }

    // Reorder task
    public function reorder(Request $request, Project $project, TaskOrderingService $orderingService)
    {
        $validated = $request->validate([
            'task_ids' => 'required|array',
            'task_ids.*' => 'required|integer|distinct',
        ]);

        $orderingService->reorder($project, $validated['task_ids']);

        return response()->json([
            'message' => 'Task priorities updated successfully.',
        ]);
    }
}
