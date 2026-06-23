<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Issue Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .navbar { background: #2d3748; }
        .badge-open { background: #48bb78; }
        .badge-in_progress { background: #ed8936; }
        .badge-closed { background: #a0aec0; }
        .badge-low { background: #68d391; }
        .badge-medium { background: #f6ad55; }
        .badge-high { background: #fc8181; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('projects.index') }}">🐛 Issue Tracker</a>
            <div>
                <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-light me-2">Projects</a>
                <a href="{{ route('issues.index') }}" class="btn btn-sm btn-outline-light me-2">Issues</a>
                <a href="{{ route('tags.index') }}" class="btn btn-sm btn-outline-light me-2">Tags</a>
                @auth
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-light me-2">Profile</a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-outline-light">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>