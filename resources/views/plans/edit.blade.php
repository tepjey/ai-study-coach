@extends('layouts.app')

@section('content')
<h1 class="h4 fw-bold mb-3">Edit Weekly Study Plan</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('plans.update', $plan) }}" method="POST">
            @csrf @method('PUT')
            @include('plans._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">Update & Regenerate Plan</button>
                <a href="{{ route('plans.show', $plan) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
