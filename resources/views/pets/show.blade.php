@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">🐾 Pet Details: {{ $pet->name }}</h2>

    <a href="{{ route('pets.index') }}" class="btn btn-secondary mb-3">← Back to Pet List</a>

    <div class="card shadow-sm">
        <div class="row g-0">
            <div class="col-md-4 d-flex align-items-center justify-content-center p-3">
                @if ($pet->photo)
                    <img src="{{ asset('storage/' . $pet->photo) }}" alt="{{ $pet->name }}" class="img-fluid rounded border" style="max-height: 300px;">
                @else
                    <div class="text-center text-muted">No photo available</div>
                @endif
            </div>

            <div class="col-md-8">
                <div class="card-body">
                    <h4 class="card-title">{{ $pet->name }}</h4>
                    <p class="card-text"><strong>Breed:</strong> {{ $pet->breed }}</p>
                    <p class="card-text"><strong>Age:</strong> {{ $pet->age }}</p>
                    <p class="card-text"><strong>Description:</strong><br>{{ $pet->description }}</p>
                    <p class="card-text text-muted"><small>Added on {{ $pet->created_at->format('F j, Y') }}</small></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
