@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/bookings.css') }}">
@endpush

@section('content')
<div class="form-container">
    <h1>Cancel Appointment</h1>

    <p>Are you sure you want to cancel your appointment for <strong>{{ $booking->pet_name }}</strong> ({{ ucfirst($booking->service_type) }}) scheduled on <strong>{{ \Carbon\Carbon::parse($booking->preferred_date)->format('F j, Y') }}</strong> at <strong>{{ \Carbon\Carbon::parse($booking->preferred_time)->format('g:i A') }}</strong>?</p>

    <form method="POST" action="{{ route('bookings.destroy', $booking->id) }}">
        @csrf
        @method('DELETE')

        <div class="button-group">
            <button type="button" class="button-secondary" onclick="window.history.back()">Go Back</button>
            <button type="submit" class="button-danger">Yes, Cancel Appointment</button>
        </div>
    </form>
</div>
@endsection
