@extends('layouts.app')

@section('content')
<div class="p-4 mb-4 bg-white rounded-3 shadow-sm border">
    <h1 class="h3 fw-bold mb-1">AI Study Coach: Diagnose How You Study, Then Fix It</h1>
    <p class="text-muted mb-0">A Laravel + MySQL study management system with 4 CRUD modules grounded in evidence-based learning techniques.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Module 1</div>
                <h2 class="h5 fw-bold mt-1">Study Profiles</h2>
                <p class="display-6 fw-bold text-success mb-2">{{ $profileCount }}</p>
                <a href="{{ route('profiles.index') }}" class="btn btn-sm btn-outline-success">Manage Profiles</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Module 2</div>
                <h2 class="h5 fw-bold mt-1">Study Notes</h2>
                <p class="display-6 fw-bold text-primary mb-2">{{ $noteCount }}</p>
                <a href="{{ route('notes.index') }}" class="btn btn-sm btn-outline-primary">Manage Notes</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm h-100 border-success">
            <div class="card-body">
                <div class="text-success small fw-semibold">Module 3 (Main Use Case)</div>
                <h2 class="h5 fw-bold mt-1">Weekly Study Plans</h2>
                <p class="display-6 fw-bold text-dark mb-2">{{ $planCount }}</p>
                <a href="{{ route('plans.index') }}" class="btn btn-sm btn-success">Manage Plans</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Module 4</div>
                <h2 class="h5 fw-bold mt-1">Flashcards & Questions</h2>
                <p class="display-6 fw-bold text-warning mb-2">{{ $flashcardCount }}</p>
                <a href="{{ route('flashcards.index') }}" class="btn btn-sm btn-outline-dark">Manage Flashcards</a>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">Recent Weekly Study Plans</span>
        <a href="{{ route('plans.create') }}" class="btn btn-sm btn-success">+ Create New Plan</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Subject</th>
                    <th>Source Note</th>
                    <th>Hours / Week</th>
                    <th>Days Until Exam</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentPlans as $plan)
                    <tr>
                        <td class="fw-semibold">{{ $plan->subject }}</td>
                        <td>{{ $plan->studyNote->title ?? 'N/A' }}</td>
                        <td>{{ $plan->hours_per_week }} hrs</td>
                        <td>{{ $plan->days_until_exam }} days</td>
                        <td><a href="{{ route('plans.show', $plan) }}" class="btn btn-sm btn-outline-primary">View Plan</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No study plans yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
