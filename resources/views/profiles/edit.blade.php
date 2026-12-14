@extends('layouts.app')

@section('content')
<h1 class="h4 fw-bold mb-3">Edit Study Habit Profile</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('profiles.update', $profile) }}" method="POST">
            @csrf @method('PUT')
            @include('profiles._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">Update Study Profile</button>
                <a href="{{ route('profiles.show', $profile) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
