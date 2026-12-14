@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 fw-bold mb-0">{{ ucfirst(str_replace('_', ' ', $flashcard->item_type)) }} ({{ ucfirst($flashcard->difficulty) }})</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('flashcards.edit', $flashcard) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
        <a href="{{ route('flashcards.index') }}" class="btn btn-outline-primary btn-sm">Back to List</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <p class="fw-bold mb-2">Front (Question):</p>
        <p class="fs-5 mb-4">{{ $flashcard->question }}</p>
        <p class="fw-bold mb-2">Back (Answer):</p>
        <p class="mb-3">{{ $flashcard->answer }}</p>
        <span class="badge bg-light text-dark border">{{ $flashcard->source_citation }}</span>
    </div>
</div>
@endsection
