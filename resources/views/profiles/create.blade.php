@extends('layouts.app')

@section('content')
<h1 class="h4 fw-bold mb-3">Create Study Habit Profile (7-Question Quiz)</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('profiles.store') }}" method="POST">
            @csrf
            @include('profiles._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">Generate & Save Study Profile</button>
                <a href="{{ route('profiles.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
