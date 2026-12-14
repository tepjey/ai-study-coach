<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Study Coach — BICS 2306</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; }
        .navbar-teal { background-color: #0f766e; }
        .card { border-radius: 12px; border: 1px solid #e2e8f0; }
        .badge-tech { background-color: #ccfbf1; color: #0f766e; font-weight: 600; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-teal shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">AI Study Coach</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('profiles.*') ? 'active fw-semibold' : '' }}" href="{{ route('profiles.index') }}">1. Study Profiles</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('notes.*') ? 'active fw-semibold' : '' }}" href="{{ route('notes.index') }}">2. Study Notes</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('plans.*') ? 'active fw-semibold' : '' }}" href="{{ route('plans.index') }}">3. Weekly Study Plans</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('flashcards.*') ? 'active fw-semibold' : '' }}" href="{{ route('flashcards.index') }}">4. Flashcards</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="border-top bg-white py-3 mt-auto">
    <div class="container text-muted small d-flex justify-content-between flex-wrap gap-2">
        <span>AI Study Coach — Group 7 (AuraMind) | BICS 2306 Software Engineering</span>
        <span>Disclaimer: Study plans and flashcards are study aids grounded in your notes; verify against official course materials.</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
