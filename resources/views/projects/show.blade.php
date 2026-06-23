@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">{{ $project->name }}</h1>
        <p class="text-muted">{{ $project->description }}</p>
    </div>
    <div>
       @auth
    @can('update', $project)
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-secondary me-2">Edit</a>
        <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger" onclick="return confirm('Delete this project?')">Delete</button>
        </form>
    @endcan
@endauth
    </div>
</div>

@if($project->start_date || $project->deadline)
    <div class="mb-4">
        @if($project->start_date)
            <span class="badge bg-secondary me-2">Start: {{ $project->start_date }}</span>
        @endif
        @if($project->deadline)
            <span class="badge bg-warning text-dark">Deadline: {{ $project->deadline }}</span>
        @endif
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Issues</h4>
@can('update', $project)
    <a href="{{ route('issues.create') }}" class="btn btn-primary btn-sm">
        + New Issue
    </a>
@endcan</div>

@if($project->issues->isEmpty())
    <div class="alert alert-info">No issues yet.</div>
@else
    <div class="table-responsive">
        <table class="table table-hover bg-white shadow-sm rounded">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Tags</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($project->issues as $issue)
                    <tr>
                        <td><a href="{{ route('issues.show', $issue) }}">{{ $issue->title }}</a></td>
                        <td><span class="badge badge-{{ $issue->status }}">{{ $issue->status }}</span></td>
                        <td><span class="badge badge-{{ $issue->priority }}">{{ $issue->priority }}</span></td>
                        <td>
                            @foreach($issue->tags as $tag)
                                <span class="badge" style="background: {{ $tag->color ?? '#6c757d' }}">{{ $tag->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $issue->due_date ?? '-' }}</td>
                        <td>
                            <a href="{{ route('issues.edit', $issue) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('issues.destroy', $issue) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection