<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Source Study Note</label>
        <select name="study_note_id" class="form-select" required>
            @foreach ($notes as $n)
                <option value="{{ $n->id }}" @selected(old('study_note_id', $flashcard->study_note_id ?? '') == $n->id)>
                    {{ $n->subject }} — {{ $n->title }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Type</label>
        <select name="item_type" class="form-select" required>
            <option value="flashcard" @selected(old('item_type', $flashcard->item_type ?? '') === 'flashcard')>Flashcard</option>
            <option value="practice_question" @selected(old('item_type', $flashcard->item_type ?? '') === 'practice_question')>Practice Question</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Difficulty</label>
        <select name="difficulty" class="form-select" required>
            <option value="easy" @selected(old('difficulty', $flashcard->difficulty ?? '') === 'easy')>Easy</option>
            <option value="medium" @selected(old('difficulty', $flashcard->difficulty ?? '') === 'medium')>Medium</option>
            <option value="hard" @selected(old('difficulty', $flashcard->difficulty ?? '') === 'hard')>Hard</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Front / Question</label>
        <textarea name="question" rows="2" class="form-control" required>{{ old('question', $flashcard->question ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Back / Answer</label>
        <textarea name="answer" rows="3" class="form-control" required>{{ old('answer', $flashcard->answer ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Source Citation (leave blank to auto-fill from note title)</label>
        <input type="text" name="source_citation" class="form-control" value="{{ old('source_citation', $flashcard->source_citation ?? '') }}" placeholder="e.g., Source - Requirements Engineering & Process Models">
    </div>
</div>
