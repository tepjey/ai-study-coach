@extends('layouts.app')

@section('content')
<h1 class="h4 fw-bold mb-3">Edit Study Note</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('notes.update', $note) }}" method="POST">
            @csrf @method('PUT')
            @include('notes._form')
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Study Note</button>
                <a href="{{ route('notes.show', $note) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
