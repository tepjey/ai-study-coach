<div class="mb-3">
    <label class="form-label fw-semibold">Subject</label>
    <input type="text" name="subject" class="form-control" value="{{ old('subject', $note->subject ?? '') }}" placeholder="e.g., BICS 2306 Software Engineering" required>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Note Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $note->title ?? '') }}" placeholder="e.g., Requirements Engineering & Process Models" required>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Study Notes Content (one topic/point per line works best)</label>
    <textarea name="content" rows="8" class="form-control" required>{{ old('content', $note->content ?? '') }}</textarea>
</div>
