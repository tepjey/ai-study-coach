@extends('layouts.app')

@section('content')
<h1 class="h4 fw-bold mb-3">Create Weekly Study Plan</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('plans.store') }}" method="POST">
            @csrf
            @include('plans._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">Generate & Save Plan</button>
                <a href="{{ route('plans.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
