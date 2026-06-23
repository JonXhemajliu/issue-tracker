<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use App\Http\Requests\StoreIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use Illuminate\Http\Request;
use App\Models\User;

class IssueController extends Controller
{
    public function index(Request $request)
    {
        $query = Issue::with(['project', 'tags', 'users']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->priority) {
            $query->where('priority', $request->priority);
        }

        if ($request->tag) {
            $query->whereHas('tags', fn($q) => $q->where('tags.id', $request->tag));
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $issues = $query->latest()->get();
        $tags = Tag::all();

        return view('issues.index', compact('issues', 'tags'));
    }

    public function create()
    {
    $projects = Project::where('user_id', auth()->id())->get();
        return view('issues.create', compact('projects'));
    }

   public function store(StoreIssueRequest $request)
{
$project = Project::findOrFail($request->project_id);

Gate::authorize('update', $project);

    $issue = $project->issues()->create($request->validated());

    return redirect()->route('issues.show', $issue)
        ->with('success', 'Issue created!');
}

    public function show(Issue $issue)
    {
        $issue->load(['project', 'tags', 'users']);
        $tags = Tag::all();
$users = User::all();
return view('issues.show', compact('issue', 'tags', 'users'));    }



    public function edit(Issue $issue)
{
Gate::authorize('update', $issue);
$projects = Project::all();
    return view('issues.edit', compact('issue', 'projects'));
}



public function update(UpdateIssueRequest $request, Issue $issue)
{
    Gate::authorize('update', $issue->project);

    $issue->update($request->validated()); // project_id will NOT exist anymore

    return redirect()->route('issues.show', $issue)
        ->with('success', 'Issue updated!');
}



    public function destroy(Issue $issue)
{
Gate::authorize('update', $issue);
$project = $issue->project;
    $issue->delete();

    return redirect()->route('projects.show', $project)
        ->with('success', 'Issue deleted!');
}

    



//ATTACH/DETACH
public function attachUser(Request $request, Issue $issue)
{
    Gate::authorize('update', $issue);

    $request->validate([
        'user_id' => 'required|exists:users,id'
    ]);

    $issue->users()->syncWithoutDetaching([$request->user_id]);

    return response()->json(['success' => true]);
}

public function detachUser(Issue $issue, User $user)
{
    Gate::authorize('update', $issue);

    $issue->users()->detach($user->id);

    return response()->json(['success' => true]);
}


// COMMENTS
public function comments(Issue $issue)
{
    return response()->json(
        $issue->comments()->latest()->paginate(5)
    );
}
}