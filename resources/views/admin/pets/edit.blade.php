@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <h2>Edit Pet</h2>

    <form action="{{ route('admin.pets.update', $pet->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Pet Name</label>
            <input type="text" name="name" class="form-control" value="{{ $pet->name }}" required>
        </div>

        <div class="mb-3">
            <label>Breed</label>
            <input type="text" name="breed" class="form-control" value="{{ $pet->breed }}" required>
        </div>

        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="Male" {{ $pet->gender === 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $pet->gender === 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Age (Years)</label>
            <input type="number" name="age" class="form-control" value="{{ $pet->age }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $pet->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Photo</label>
            <input type="file" name="photo" class="form-control">
            @if($pet->photo)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $pet->photo) }}" width="100" class="img-thumbnail">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update Pet</button>
        <a href="{{ route('admin.pets.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection