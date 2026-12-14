<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Study Habit Profile (Optional)</label>
        <select name="study_profile_id" class="form-select">
            <option value="">-- Default Evidence-Based Profile --</option>
            @foreach ($profiles as $p)
                <option value="{{ $p->id }}" @selected(old('study_profile_id', $plan->study_profile_id ?? '') == $p->id)>
                    {{ $p->student_name }} ({{ $p->recommended_technique_1 }} + {{ $p->recommended_technique_2 }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Study Note (Required)</label>
        <select name="study_note_id" class="form-select">
            <option value="">-- Select Study Note --</option>
            @foreach ($notes as $n)
                <option value="{{ $n->id }}" @selected(old('study_note_id', $plan->study_note_id ?? '') == $n->id)>
                    {{ $n->subject }} — {{ $n->title }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Hours Available Per Week</label>
        <input type="number" name="hours_per_week" class="form-control" value="{{ old('hours_per_week', $plan->hours_per_week ?? 10) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Days Until Exam</label>
        <input type="number" name="days_until_exam" class="form-control" value="{{ old('days_until_exam', $plan->days_until_exam ?? 21) }}" required>
    </div>
</div>
