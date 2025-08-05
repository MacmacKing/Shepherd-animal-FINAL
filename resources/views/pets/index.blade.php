@extends('layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pets.css') }}">
@endpush
@section('content')
<div class="container mt-5">
    <h2 class="mb-4">🐾 My Pet Records</h2>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('pets.create') }}" class="btn btn-success">➕ Add New Pet</a>

        <div class="d-flex gap-2">
            <a href="{{ url('/bookings/dashboard') }}" class="btn btn-info">
                📋 My Bookings
            </a>
            <a href="{{ url('/') }}" class="btn btn-outline-secondary">🏠 Home</a>
        </div>
    </div>


    @if(session('success'))
        <div id="successAlert" class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($pets->count())
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Breed</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pets as $pet)
                    <tr>
                        <td>
                            @if($pet->photo)
                            <img src="{{ asset('storage/' . $pet->photo) }}" alt="{{ $pet->name }}" style="max-width: 100px; max-height: 100px; object-fit: contain; border-radius: 8px;">
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $pet->name }}</td>
                        <td>{{ $pet->breed }}</td>
                        <td>{{ $pet->age }}</td>
                        <td>{{ $pet->gender }}</td>
                        
                        <td>
                            <div style="display: flex; gap: 6px; align-items: center;">
                                <a href="{{ route('pets.edit', $pet->id) }}" class="btn btn-sm btn-primary">Edit</a>

                                <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this pet?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 d-flex justify-content-center">
            {{ $pets->links() }}
        </div>
    @else
        <p>You don't have any pets registered yet.</p>
    @endif
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const alert = document.getElementById("successAlert");
        if (alert) {
            setTimeout(() => {
                alert.style.transition = "opacity 0.5s ease";
                alert.style.opacity = 0;
                setTimeout(() => alert.remove(), 500);
            }, 3000);
        }
    });
</script>
@endsection
