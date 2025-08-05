@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <h2>Edit Booking</h2>

    <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Pet Name</label>
            <input type="text" name="pet_name" class="form-control" value="{{ $booking->pet_name }}" required>
        </div>

        <div class="mb-3">
            <label>Service Type</label>
            <select name="service_type" class="form-control">
                <option value="Checkup" {{ old('service_type', $booking->service_type) == 'Checkup' ? 'selected' : '' }}>Checkup</option>
                <option value="Vaccination" {{ old('service_type', $booking->service_type) == 'Vaccination' ? 'selected' : '' }}>Vaccination</option>
                <option value="Deworming" {{ old('service_type', $booking->service_type) == 'Deworming' ? 'selected' : '' }}>Deworming</option>
                <option value="Grooming" {{ old('service_type', $booking->service_type) == 'Grooming' ? 'selected' : '' }}>Grooming</option>
            </select>

        </div>

        <div class="mb-3">
            <label>Contact</label>
            <input type="text" name="contact" class="form-control" value="{{ $booking->contact }}" required>
        </div>

        <div class="mb-3">
            <label>Preferred Date</label>
            <input type="date" name="preferred_date" class="form-control" value="{{ $booking->preferred_date }}" required>
        </div>

        <div class="mb-3">
            <label>Preferred Time</label>
            <input type="time" name="preferred_time" class="form-control" value="{{ $booking->preferred_time }}" required>
        </div>

        <div class="mb-3">
            <label>Notes</label>
            <textarea name="notes" class="form-control">{{ $booking->notes }}</textarea>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Pending" {{ $booking->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Completed" {{ $booking->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                <option value="Cancelled" {{ $booking->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Booking</button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection