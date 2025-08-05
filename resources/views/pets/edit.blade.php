@extends('layouts.app')

@section('content')
<div class="py-5" style="background-color: #D5F5E3; min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">{{ isset($pet) ? '✏️ Edit Pet' : '➕ Add New Pet' }}</h4>
                    </div>
                    <div class="card-body">

                        <form method="POST" action="{{ isset($pet) ? route('pets.update', $pet->id) : route('pets.store') }}" enctype="multipart/form-data">
                            @csrf
                            @if(isset($pet))
                                @method('PUT')
                            @endif

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Pet Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $pet->name ?? '') }}" required>
                            </div>

                            <!-- Breed -->
                            <div class="mb-3">
                                <label for="breed" class="form-label">Breed</label>
                                <input type="text" class="form-control" id="breed" name="breed" value="{{ old('breed', $pet->breed ?? '') }}" required>
                            </div>

                            <!-- Age -->
                            <div class="mb-3">
                                <label for="age" class="form-label">Age</label>
                                <input type="number" class="form-control" id="age" name="age" value="{{ old('age', $pet->age ?? '') }}" required>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', $pet->description ?? '') }}</textarea>
                            </div>

                            <!-- Photo -->
                            <div class="mb-3">
                                <label for="photo" class="form-label">Photo</label>
                                <input type="file" class="form-control" id="photo" name="photo">
                                @if(isset($pet) && $pet->photo)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $pet->photo) }}" alt="Pet Photo" class="img-thumbnail" style="max-height: 120px;">
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('pets.index') }}" class="btn btn-outline-secondary">← Back</a>
                                <button type="submit" class="btn btn-success">{{ isset($pet) ? 'Update Pet' : 'Save Pet' }}</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
