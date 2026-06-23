@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">{{ $issue->title }}</h1>
        <p class="text-muted">{{ $issue->description }}</p>
    </div>
    <div>
        @can('update', $issue->project)
    <a href="{{ route('issues.edit', $issue) }}" class="btn btn-outline-secondary me-2">Edit</a>
@endcan
        @can('update', $issue->project)
    <form action="{{ route('issues.destroy', $issue) }}" method="POST" class="d-inline">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger">Delete</button>
    </form>
@endcan
    </div>
</div>

<div class="row">
    <div class="col-md-8">

        {{-- Issue Details --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <small class="text-muted">Status</small>
                        <p><span class="badge badge-{{ $issue->status }}">{{ $issue->status }}</span></p>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Priority</small>
                        <p><span class="badge badge-{{ $issue->priority }}">{{ $issue->priority }}</span></p>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Due Date</small>
                        <p>{{ $issue->due_date ?? '-' }}</p>
                    </div>
                </div>
                <div>
                    <small class="text-muted">Project</small>
                    <p><a href="{{ route('projects.show', $issue->project) }}">{{ $issue->project->name }}</a></p>
                </div>
            </div>
        </div>

        {{-- Tags --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Tags</h5>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#tagModal">Manage Tags</button>
            </div>
            <div class="card-body" id="tags-container">
                @foreach($issue->tags as $tag)
                    <span class="badge me-1 tag-badge" data-tag-id="{{ $tag->id }}" style="background: {{ $tag->color ?? '#6c757d' }}">
                        {{ $tag->name }}
                        <span class="ms-1" style="cursor:pointer" onclick="detachTag({{ $tag->id }})">×</span>
                    </span>
                @endforeach
            </div>
        </div>

        {{-- Assigned Members --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Assigned Members</h5>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#userModal">Manage Members</button>
            </div>
            <div class="card-body" id="users-container">
                @foreach($issue->users as $user)
                    <span class="badge bg-secondary me-1 user-badge" data-user-id="{{ $user->id }}">
                        {{ $user->name }}
                        <span class="ms-1" style="cursor:pointer" onclick="detachUser({{ $user->id }})">×</span>
                    </span>
                @endforeach
            </div>
        </div>

        {{-- Comments --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h5 class="mb-0">Comments</h5></div>
            <div class="card-body">
                <div id="comments-list"></div>
                <div id="comments-pagination" class="mt-3"></div>
            </div>
        </div>

        {{-- Add Comment --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h5 class="mb-0">Add Comment</h5></div>
            <div class="card-body">
                <div id="comment-errors" class="alert alert-danger d-none"></div>
                <div class="mb-3">
                    <label class="form-label">Your Name *</label>
                    <input type="text" id="author_name" class="form-control" placeholder="Your name">
                </div>
                <div class="mb-3">
                    <label class="form-label">Comment *</label>
                    <textarea id="body" rows="3" class="form-control" placeholder="Write a comment..."></textarea>
                </div>
                <button onclick="submitComment()" class="btn btn-primary">Post Comment</button>
            </div>
        </div>

    </div>
</div>

{{-- Tag Modal --}}
<div class="modal fade" id="tagModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Manage Tags</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @foreach($tags as $tag)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge" style="background: {{ $tag->color ?? '#6c757d' }}">{{ $tag->name }}</span>
                        <button class="btn btn-sm btn-outline-primary" onclick="attachTag({{ $tag->id }}, '{{ $tag->name }}', '{{ $tag->color ?? '#6c757d' }}')">Attach</button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- User Modal --}}
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Manage Members</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @foreach($users as $user)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>{{ $user->name }}</span>
                        <button class="btn btn-sm btn-outline-primary" onclick="attachUser({{ $user->id }}, '{{ $user->name }}')">Assign</button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const issueId = {{ $issue->id }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Load comments
    function loadComments(page = 1) {
        fetch(`/issues/${issueId}/comments?page=${page}`)
            .then(res => res.json())
            .then(data => {
                const list = document.getElementById('comments-list');
                list.innerHTML = '';
                if (data.data.length === 0) {
                    list.innerHTML = '<p class="text-muted">No comments yet.</p>';
                    return;
                }
                data.data.forEach(comment => {
                    list.innerHTML += `
                        <div class="border-bottom pb-3 mb-3">
                            <strong>${comment.author_name}</strong>
                            <small class="text-muted ms-2">${new Date(comment.created_at).toLocaleString()}</small>
                            <p class="mb-0 mt-1">${comment.body}</p>
                        </div>`;
                });
                let pagination = document.getElementById('comments-pagination');
                pagination.innerHTML = '';
console.log('PAGINATION RUNNING');
if (data.last_page > 1)
     {                    for (let i = 1; i <= data.last_page; i++) {
                        pagination.innerHTML += `<button class="btn btn-sm ${i === data.current_page ? 'btn-primary' : 'btn-outline-primary'} me-1" onclick="loadComments(${i})">${i}</button>`;
                    }
                }
                console.log('last_page:', data.last_page);
console.log('current_page:', data.current_page);
            });
    }

    // Submit comment
    function submitComment() {
        const author_name = document.getElementById('author_name').value;
        const body = document.getElementById('body').value;
        const errorsDiv = document.getElementById('comment-errors');
        fetch(`/issues/${issueId}/comments`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ author_name, body })
        })
        .then(res => res.json())
        .then(data => {
            if (data.errors) {
                errorsDiv.classList.remove('d-none');
                errorsDiv.innerHTML = Object.values(data.errors).flat().join('<br>');
                return;
            }
            errorsDiv.classList.add('d-none');
            document.getElementById('author_name').value = '';
            document.getElementById('body').value = '';
            const list = document.getElementById('comments-list');
            list.innerHTML = `
                <div class="border-bottom pb-3 mb-3">
                    <strong>${data.author_name}</strong>
                    <small class="text-muted ms-2">${new Date(data.created_at).toLocaleString()}</small>
                    <p class="mb-0 mt-1">${data.body}</p>
                </div>` + list.innerHTML;
        });
    }

    // Attach tag
    function attachTag(tagId, tagName, tagColor) {
        fetch(`/issues/${issueId}/tags/attach`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ tag_id: tagId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const container = document.getElementById('tags-container');
                if (!document.querySelector(`.tag-badge[data-tag-id="${tagId}"]`)) {
                    container.innerHTML += `
                        <span class="badge me-1 tag-badge" data-tag-id="${tagId}" style="background: ${tagColor}">
                            ${tagName}
                            <span class="ms-1" style="cursor:pointer" onclick="detachTag(${tagId})">×</span>
                        </span>`;
                }
            }
        });
    }

    // Detach tag
    function detachTag(tagId) {
        fetch(`/issues/${issueId}/tags/${tagId}/detach`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.querySelector(`.tag-badge[data-tag-id="${tagId}"]`).remove();
            }
        });
    }

    // Attach user
    function attachUser(userId, userName) {
        fetch(`/issues/${issueId}/users/attach`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ user_id: userId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const container = document.getElementById('users-container');
                if (!document.querySelector(`.user-badge[data-user-id="${userId}"]`)) {
                    container.innerHTML += `
                        <span class="badge bg-secondary me-1 user-badge" data-user-id="${userId}">
                            ${userName}
                            <span class="ms-1" style="cursor:pointer" onclick="detachUser(${userId})">×</span>
                        </span>`;
                }
            }
        });
    }

    // Detach user
    function detachUser(userId) {
        fetch(`/issues/${issueId}/users/${userId}/detach`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.querySelector(`.user-badge[data-user-id="${userId}"]`).remove();
            }
        });
    }

    loadComments();
</script>
@endsection