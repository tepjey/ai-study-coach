@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 fw-bold mb-0">Module 3: Weekly Study Plans (Main Use Case)</h1>
    <a href="{{ route('plans.create') }}" class="btn btn-success">+ Create New Plan</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Subject</th>
                    <th>Source Note</th>
                    <th>Student Profile</th>
                    <th>Hours / Week</th>
                    <th>Days Left</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($plans as $plan)
                    <tr>
                        <td class="fw-semibold">{{ $plan->subject }}</td>
                        <td>{{ $plan->studyNote->title ?? 'N/A' }}</td>
                        <td>{{ $plan->studyProfile->student_name ?? 'Default' }}</td>
                        <td>{{ $plan->hours_per_week }} hrs</td>
                        <td>{{ $plan->days_until_exam }} days</td>
                        <td class="text-end">
                            <a href="{{ route('plans.show', $plan) }}" class="btn btn-sm btn-outline-primary">View & Adjust</a>
                            <a href="{{ route('plans.edit', $plan) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('plans.destroy', $plan) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this study plan?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No weekly study plans yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
