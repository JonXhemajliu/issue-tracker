@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h4 class="mb-0">Tags</h4>
            </div>
            <div class="card-body">
                @if($tags->isEmpty())
                    <p class="text-muted">No tags yet.</p>
                @else
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($tags as $tag)
                            <span class="badge fs-6" style="background: {{ $tag->color ?? '#6c757d' }}">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4 class="mb-0">Create Tag</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('tags.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <input type="color" name="color" class="form-control form-control-color @error('color') is-invalid @enderror" value="{{ old('color', '#6c757d') }}">
                        @error('color') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Create Tag</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection