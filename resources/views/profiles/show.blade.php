@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 fw-bold mb-0">Study Profile: {{ $profile->student_name }}</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('profiles.edit', $profile) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
        <a href="{{ route('profiles.index') }}" class="btn btn-outline-primary btn-sm">Back to List</a>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h2 class="h6 fw-bold text-uppercase text-muted">Recommended Evidence-Based Techniques</h2>
        <div class="mb-3">
            <span class="badge badge-tech fs-6 me-2">{{ $profile->recommended_technique_1 }}</span>
            <span class="badge badge-tech fs-6">{{ $profile->recommended_technique_2 }}</span>
        </div>
        <p><strong>1) Habits:</strong> {{ $profile->habits_summary }}</p>
        <p><strong>2) Strengths:</strong> {{ $profile->strengths }}</p>
        <p class="mb-0"><strong>3) Risks:</strong> {{ $profile->risks }}</p>
    </div>
</div>
@endsection
