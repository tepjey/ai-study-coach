@extends('layouts.app')

@section('content')
<h1 class="h4 fw-bold mb-3">Add Study Note</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('notes.store') }}" method="POST">
            @csrf
            @include('notes._form')
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save Study Note</button>
                <a href="{{ route('notes.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
