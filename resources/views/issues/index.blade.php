@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Issues</h1>
    <a href="{{ route('issues.create') }}" class="btn btn-primary">+ New Issue</a>
</div>

{{-- Filters --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('issues.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" id="search-input" class="form-control" placeholder="Search issues..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="priority" class="form-select">
                        <option value="">All Priorities</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="tag" class="form-select">
                        <option value="">All Tags</option>
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" {{ request('tag') == $tag->id ? 'selected' : '' }}>{{ $tag->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>

@if($issues->isEmpty())
    <div class="alert alert-info">No issues found.</div>
@else
    <div class="table-responsive">
        <table class="table table-hover bg-white shadow-sm rounded">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Project</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Tags</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($issues as $issue)
                    <tr>
                        <td><a href="{{ route('issues.show', $issue) }}">{{ $issue->title }}</a></td>
                        <td><a href="{{ route('projects.show', $issue->project) }}">{{ $issue->project->name }}</a></td>
                        <td><span class="badge badge-{{ $issue->status }}">{{ $issue->status }}</span></td>
                        <td><span class="badge badge-{{ $issue->priority }}">{{ $issue->priority }}</span></td>
                        <td>
                            @foreach($issue->tags as $tag)
                                <span class="badge" style="background: {{ $tag->color ?? '#6c757d' }}">{{ $tag->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $issue->due_date ?? '-' }}</td>
                        <td>
<a href="{{ route('issues.show', $issue) }}" class="btn btn-sm btn-outline-secondary">View / Edit</a>                            <form action="{{ route('issues.destroy', $issue) }}" method="POST" class="d-inline">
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

@section('scripts')
<script>
    // Search debounce
    let searchTimeout;
    document.getElementById('search-input').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            this.closest('form').submit();
        }, 500);
    });
</script>
@endsection