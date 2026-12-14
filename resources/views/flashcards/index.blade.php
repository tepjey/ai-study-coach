@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h4 fw-bold mb-0">Module 4: Flashcards & Practice Questions</h1>
    <div class="d-flex gap-2">
        <form action="{{ route('flashcards.generate') }}" method="POST" class="d-flex gap-2">
            @csrf
            <select name="study_note_id" class="form-select form-select-sm" required>
                @foreach ($notes as $n)
                    <option value="{{ $n->id }}">{{ $n->title }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-outline-success text-nowrap">Auto-Generate from Note</button>
        </form>
        <a href="{{ route('flashcards.create') }}" class="btn btn-sm btn-dark text-nowrap">+ Add Item</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Type</th>
                    <th>Difficulty</th>
                    <th>Question</th>
                    <th>Source Citation</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($flashcards as $card)
                    <tr>
                        <td><span class="badge bg-light text-dark border">{{ ucfirst(str_replace('_', ' ', $card->item_type)) }}</span></td>
                        <td><span class="badge badge-tech">{{ ucfirst($card->difficulty) }}</span></td>
                        <td class="fw-semibold">{{ \Illuminate\Support\Str::limit($card->question, 65) }}</td>
                        <td class="text-muted small">{{ $card->source_citation }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('flashcards.show', $card) }}" class="btn btn-sm btn-outline-primary">View</a>
                            <a href="{{ route('flashcards.edit', $card) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('flashcards.destroy', $card) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this item?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No flashcards or practice questions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
