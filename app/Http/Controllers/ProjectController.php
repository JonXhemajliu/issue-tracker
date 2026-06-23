<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{

    public function index()
    {
        $projects = Project::withCount('issues')->latest()->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

   public function store(StoreProjectRequest $request)
{
    $project = Project::create(array_merge($request->validated(), ['user_id' => auth()->id()]));
    return redirect()->route('projects.index')->with('success', 'Project created!');
}

    public function show(Project $project)
    {
        $project->load(['issues.tags', 'issues.users']);
        return view('projects.show', compact('project'));
    }

  public function edit(Project $project)
{

    Gate::authorize('update', $project);
    return view('projects.edit', compact('project'));
}

public function update(UpdateProjectRequest $request, Project $project)
{
    Gate::authorize('update', $project);
    $project->update($request->validated());
    return redirect()->route('projects.show', $project)->with('success', 'Project updated!');
}

public function destroy(Project $project)
{
    Gate::authorize('update', $project);
    $project->delete();
    return redirect()->route('projects.index')->with('success', 'Project deleted!');
}
}