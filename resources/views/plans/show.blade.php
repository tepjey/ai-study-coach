@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 fw-bold mb-0">Weekly Study Plan: {{ $plan->subject }}</h1>
        <div class="text-muted small">
            Source Note: <strong>{{ $plan->studyNote->title ?? 'N/A' }}</strong> |
            {{ $plan->hours_per_week }} hrs/week | {{ $plan->days_until_exam }} days until exam
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('plans.edit', $plan) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
        <a href="{{ route('plans.index') }}" class="btn btn-outline-primary btn-sm">Back to List</a>
    </div>
</div>

@if (!empty($plan->plan_json['risk_note']))
    <div class="alert alert-info">{{ $plan->plan_json['risk_note'] }}</div>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Week-by-Week Study Schedule</div>
    <div class="card-body p-0">
        <table class="table table-bordered mb-0">
            <thead class="table-light">
                <tr>
                    <th>Week</th>
                    <th>Topics Covered (From Notes)</th>
                    <th>Main Technique</th>
                    <th>Practice Test</th>
                    <th>Total Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plan->plan_json['weeks'] ?? [] as $row)
                    <tr>
                        <td class="fw-semibold">{{ $row['week'] }}</td>
                        <td>{{ $row['topics'] }}</td>
                        <td><span class="badge badge-tech">{{ $row['technique'] }}</span></td>
                        <td>{{ $row['practice_test'] }}</td>
                        <td>{{ $row['total_time'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Detailed Breakdown (Example Week — Blocks Under 50 Minutes)</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-light">
                <tr>
                    <th>Day</th>
                    <th>Task</th>
                    <th>Technique</th>
                    <th>Duration</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plan->plan_json['example_week'] ?? [] as $day)
                    <tr>
                        <td class="fw-semibold">{{ $day['day'] }}</td>
                        <td>{{ $day['task'] }}</td>
                        <td>{{ $day['technique'] }}</td>
                        <td>{{ $day['duration'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm border-success">
    <div class="card-header bg-white fw-bold text-success">How Did Practice Go? (Adjust Next 3 Days)</div>
    <div class="card-body">
        <form action="{{ route('plans.adjust', $plan) }}" method="POST" class="mb-3">
            @csrf
            <div class="mb-2">
                <label class="form-label">Practice Feedback</label>
                <input type="text" name="practice_feedback" class="form-control" value="{{ old('practice_feedback', $plan->practice_feedback) }}" placeholder="e.g., Struggled with requirements elicitation questions / Got 9 out of 10">
            </div>
            <button type="submit" class="btn btn-success">Adjust Next 3 Days</button>
        </form>

        @if (!empty($plan->adjusted_days_json))
            <div class="alert alert-success">{{ $plan->adjusted_days_json['summary'] }}</div>
            <table class="table table-sm table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Day</th>
                        <th>Adjusted Task</th>
                        <th>Technique</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($plan->adjusted_days_json['days'] ?? [] as $d)
                        <tr>
                            <td class="fw-semibold">{{ $d['day'] }}</td>
                            <td>{{ $d['task'] }}</td>
                            <td><span class="badge badge-tech">{{ $d['technique'] }}</span></td>
                            <td>{{ $d['duration'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
