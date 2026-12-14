@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 fw-bold mb-0">Module 2: Study Notes Management</h1>
    <a href="{{ route('notes.create') }}" class="btn btn-primary">+ Add Study Note</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Subject</th>
                    <th>Title</th>
                    <th>Preview</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($notes as $note)
                    <tr>
                        <td><span class="badge bg-light text-dark border">{{ $note->subject }}</span></td>
                        <td class="fw-semibold">{{ $note->title }}</td>
                        <td class="text-muted small">{{ \Illuminate\Support\Str::limit($note->content, 80) }}</td>
                        <td class="text-end">
                            <a href="{{ route('notes.show', $note) }}" class="btn btn-sm btn-outline-primary">View</a>
                            <a href="{{ route('notes.edit', $note) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this note?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No study notes yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
