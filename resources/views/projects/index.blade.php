@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Projects</h1>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">+ New Project</a>
</div>

@if($projects->isEmpty())
    <div class="alert alert-info">No projects yet. Create one!</div>
@else
    <div class="row">
        @foreach($projects as $project)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $project->name }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($project->description, 100) }}</p>
                        <p class="mb-1"><small class="text-muted">Issues: <strong>{{ $project->issues_count }}</strong></small></p>
                        @if($project->deadline)
                            <p class="mb-0"><small class="text-muted">Deadline: <strong>{{ $project->deadline }}</strong></small></p>
                        @endif
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-primary">View</a>
                        <div>
                           @can('update', $project)
    <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
    <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this project?')">Delete</button>
    </form>
@endcan
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection