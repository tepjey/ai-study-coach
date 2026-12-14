@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <span class="badge bg-light text-dark border mb-1">{{ $note->subject }}</span>
        <h1 class="h4 fw-bold mb-0">{{ $note->title }}</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('notes.edit', $note) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
        <a href="{{ route('notes.index') }}" class="btn btn-outline-primary btn-sm">Back to List</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <pre class="mb-0" style="white-space: pre-wrap; font-family: inherit;">{{ $note->content }}</pre>
    </div>
</div>
@endsection
