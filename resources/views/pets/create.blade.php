@extends('layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pets.css') }}">
@endpush
@section('content')
    <div class="form-container">
        <form action="{{ route('pets.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="mb-3">
            <label for="photo" class="form-label">Photo</label>
            <input type="file" name="photo" class="form-control">
        </div>


        <div class="mb-3">
            <label for="name" class="form-label">Pet Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="gender" class="form-label">Gender</label>
            <select name="gender" id="gender" class="form-select" required>
                <option value="">Select Gender</option>
                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="breed" class="form-label">Breed</label>
            <input type="text" name="breed" class="form-control" value="{{ old('breed') }}" required>
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Age</label>
            <input type="number" name="age" class="form-control" value="{{ old('age') }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>

        <div class="button-group">
            <button type="submit" class="btn btn-success w-100">Save Pet</button>
            <a href="{{ route('pets.index') }}" class="btn btn-secondary w-100">Cancel</a>
        </div>

        </form>
    </div>

@endsection
