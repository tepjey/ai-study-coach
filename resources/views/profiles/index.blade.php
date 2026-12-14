@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 fw-bold mb-0">Module 1: Study Habit Profiles</h1>
    <a href="{{ route('profiles.create') }}" class="btn btn-success">+ Take 7-Question Study Quiz</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Student</th>
                    <th>Recommended Techniques</th>
                    <th>Academic Goal</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($profiles as $profile)
                    <tr>
                        <td class="fw-semibold">{{ $profile->student_name }}</td>
                        <td>
                            <span class="badge badge-tech">{{ $profile->recommended_technique_1 }}</span>
                            <span class="badge badge-tech">{{ $profile->recommended_technique_2 }}</span>
                        </td>
                        <td>{{ $profile->academic_goal }}</td>
                        <td class="text-end">
                            <a href="{{ route('profiles.show', $profile) }}" class="btn btn-sm btn-outline-primary">View</a>
                            <a href="{{ route('profiles.edit', $profile) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('profiles.destroy', $profile) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this profile?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No study profiles yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
