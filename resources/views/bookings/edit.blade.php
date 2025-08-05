@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/bookings.css') }}">
@endpush

@section('content')
<div class="form-container">
    <h1>Edit Appointment</h1>

    <form method="POST" action="{{ route('bookings.update', $booking->id) }}">
        @csrf
        @method('PUT')

        <!-- Pet's Name -->
        <div class="form-group">
            <label for="pet_name" class="required">Pet's Name</label>
            <input type="text" id="pet_name" name="pet_name" value="{{ old('pet_name', $booking->pet_name) }}" required>
        </div>

        <!-- Appointment Type -->
        <div class="form-group">
            <label for="service_type" class="required">Appointment Type</label>
            <select id="service_type" name="service_type" required>
                <option value="">Select...</option>
                @foreach(['grooming', 'vaccination', 'consultation', 'surgery', 'laboratory', 'other'] as $type)
                    <option value="{{ $type }}" {{ $booking->service_type === $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Preferred Date -->
        <div class="form-group">
            <label for="preferred_date" class="required">Preferred Date</label>
            <input type="date" id="preferred_date" name="preferred_date" value="{{ $booking->preferred_date }}" required>
        </div>

        <!-- Preferred Time -->
        <div class="form-group">
            <label for="preferred_time" class="required">Preferred Time</label>
            <select id="preferred_time" name="preferred_time" required>
                <option value="">Select...</option>
                <option value="09:00:00" {{ $booking->preferred_time == '09:00:00' ? 'selected' : '' }}>Morning (8am - 12pm)</option>
                <option value="13:00:00" {{ $booking->preferred_time == '13:00:00' ? 'selected' : '' }}>Afternoon (12pm - 4pm)</option>
                <option value="17:00:00" {{ $booking->preferred_time == '17:00:00' ? 'selected' : '' }}>Evening (4pm - 7pm)</option>
            </select>
        </div>

        <!-- Contact -->
        <div class="form-group">
            <label for="contact" class="required">Phone</label>
            <input type="tel" id="contact" name="contact" value="{{ old('contact', $booking->contact) }}" required>
        </div>

        <!-- Notes -->
        <div class="form-group">
            <label for="notes">Additional Notes</label>
            <textarea id="notes" name="notes" rows="3">{{ old('notes', $booking->notes) }}</textarea>
        </div>

        <div class="button-group">
            <button type="button" class="button-secondary" onclick="window.history.back()">Go Back</button>
            <button type="submit">Update Appointment</button>
        </div>
    </form>
</div>
@endsection
