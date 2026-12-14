<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Student Name</label>
        <input type="text" name="student_name" class="form-control" value="{{ old('student_name', $profile->student_name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">1. Biggest Challenge When Studying</label>
        <input type="text" name="challenge" class="form-control" value="{{ old('challenge', $profile->challenge ?? '') }}" placeholder="e.g., Procrastination / limited study time" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">2. What Helps You Understand a New Topic Best?</label>
        <input type="text" name="learning_preference" class="form-control" value="{{ old('learning_preference', $profile->learning_preference ?? '') }}" placeholder="e.g., Hands-on examples, diagrams, structured tables" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">3. How Do You Usually Check Understanding?</label>
        <input type="text" name="self_testing" class="form-control" value="{{ old('self_testing', $profile->self_testing ?? '') }}" placeholder="e.g., Mostly rereading notes / practice quizzes" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">4. Focus Duration</label>
        <input type="text" name="focus_duration" class="form-control" value="{{ old('focus_duration', $profile->focus_duration ?? '') }}" placeholder="e.g., 30-45 minutes" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">5. Main Distraction</label>
        <input type="text" name="distraction" class="form-control" value="{{ old('distraction', $profile->distraction ?? '') }}" placeholder="e.g., Phone notifications" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">6. Break Frequency</label>
        <input type="text" name="break_frequency" class="form-control" value="{{ old('break_frequency', $profile->break_frequency ?? '') }}" placeholder="e.g., Every 45-60 minutes" required>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">7. Main Academic Goal Right Now</label>
        <input type="text" name="academic_goal" class="form-control" value="{{ old('academic_goal', $profile->academic_goal ?? '') }}" placeholder="e.g., Score A in BICS 2306 Software Engineering" required>
    </div>
</div>
