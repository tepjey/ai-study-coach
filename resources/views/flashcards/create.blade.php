@extends('layouts.app')

@section('content')
<h1 class="h4 fw-bold mb-3">Create Flashcard / Practice Question</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('flashcards.store') }}" method="POST">
            @csrf
            @include('flashcards._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-dark">Save Item</button>
                <a href="{{ route('flashcards.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
