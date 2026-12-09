<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Display projects
    public function index()
    {
        $projects = Project::withCount('tasks')
            ->latest()
            ->paginate(10);

        return view('projects.index', compact('projects'));
    }

    // Create view
    public function create()
    {
        return view('projects.create');
    }

    // Store project
    public function store(Request $request)
    {
        $validated= $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000'
        ]);

        if (Project::where('name', $validated['name'])->count() > 0) {
            abort(422, 'Oops! Please use another valid name.');
        }

        Project::create($validated);

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    // Display single project
    public function show(Project $project)
    {
        $project->load('tasks');

        $project->loadCount('tasks');

        return view('projects.show', compact('project'));
    }

    // Edit view
    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    // Update project
    public function update(Request $request, Project $project)
    {
        $validated= $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000'
        ]);

        $project->update($validated);

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    // Delete project
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
}
