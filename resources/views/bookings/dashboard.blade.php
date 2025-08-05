@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/bookings.css') }}">
    <!-- Toastify CSS -->
    <link href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="container mt-5">
    @if(auth()->check() && auth()->user()->is_admin)
        <h2 class="mb-4">✅ Booking updated</h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-dark mb-4">🔧 Back to Admin Dashboard</a>
    @else
        <h2 class="mb-4">📅 My Appointments</h2>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('bookings.create') }}" class="btn btn-success">➕ Book New Appointment</a>
            <div>
                <a href="{{ url('/pets') }}" class="btn btn-primary me-2">🐶 My Pets</a>
                <a href="{{ url('/') }}" class="btn btn-outline-secondary">🏠 Home</a>
            </div>
        </div>
    @endif
</div>

@if($bookings->count())
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Pet Name</th>
                <th>Service</th>
                <th>Date</th>
                <th>Time</th>
                <th>Contact</th>
                <th>Notes</th>
                <th>Booked At</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->pet_name }}</td>
                    <td>{{ $booking->service_type }}</td>
                    <td>{{ $booking->preferred_date }}</td>
                    <td>{{ $booking->preferred_time }}</td>
                    <td>{{ $booking->contact }}</td>
                    <td>{{ $booking->notes ?? '—' }}</td>
                    <td>{{ $booking->created_at->format('M d, Y h:i A') }}</td>

                    <td>
                        @if(auth()->user()->is_admin)
                            <form action="{{ route('bookings.updateStatus', $booking->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="Pending" {{ $booking->status == 'Pending' ? 'selected' : '' }}>🟡 Pending</option>
                                    <option value="Confirmed" {{ $booking->status == 'Confirmed' ? 'selected' : '' }}>🔵 Confirmed</option>
                                    <option value="Completed" {{ $booking->status == 'Completed' ? 'selected' : '' }}>🟢 Completed</option>
                                    <option value="Cancelled" {{ $booking->status == 'Cancelled' ? 'selected' : '' }}>🔴 Cancelled</option>
                                </select>
                            </form>
                        @else
                            <div class="d-flex flex-column gap-1">
                                <span class="badge 
                                    @if($booking->status === 'Pending') bg-warning
                                    @elseif($booking->status === 'Confirmed') bg-primary
                                    @elseif($booking->status === 'Completed') bg-success
                                    @elseif($booking->status === 'Cancelled') bg-danger
                                    @endif
                                ">
                                    {{ $booking->status }}
                                </span>
                                
                                <span class="badge 
                                    @if($booking->payment_status === 'paid') bg-success
                                    @else bg-danger
                                    @endif
                                ">
                                    {{ ucfirst($booking->payment_status) }}
                                </span>
                            </div>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex flex-column gap-2">
                            @if($booking->status === 'Pending' && $booking->payment_status !== 'paid')
                                <div id="paypal-button-{{ $booking->id }}" style="width: 150px;"></div>
                            @endif
                        </div>
                    </td>

                    <td>
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('bookings.destroy', $booking) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Permanently delete this booking?')">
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
        {{ $bookings->links() }}
    </div>

    <div class="payment-section mt-4 p-3 border rounded">
        <h4>🔒 Secure Payment</h4>
        <p>Pending payments for: <strong>{{ $bookings->where('status', 'Pending')->count() }}</strong> appointments</p>
        <div id="paypal-bulk-container"></div>
    </div>
@else
    <p>You don't have any appointments yet.</p>
@endif
</div>
@endsection

@push('scripts')
    <!-- Toastify JS -->
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    
    <!-- PayPal SDK -->
    <script src="https://www.paypal.com/sdk/js?client-id=BAAMXMREAE6YVJvRoxcLPnJ8LmmXrRn2FLVOlQRqW4FPzrF3igXuz8ekpUYOZVw75m0B0gmvOpOF_4tyOg&components=hosted-buttons&disable-funding=venmo&currency=PHP"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle alert fade out
        const alert = document.getElementById("successAlert");
        if (alert) {
            setTimeout(() => {
                alert.style.transition = "opacity 0.5s ease";
                alert.style.opacity = 0;
                setTimeout(() => alert.remove(), 500);
            }, 3000);
        }

        // Individual booking buttons
        @foreach($bookings as $booking)
            @if($booking->status === 'Pending' && $booking->payment_status !== 'paid')
                paypal.HostedButtons({
                    hostedButtonId: "AED734G8CMTPW",
                    payment: {
                        amount: {
                            value: "{{ $booking->amount }}",
                            currency_code: "PHP"
                        }
                    },
                    onApprove: function(data, actions) {
                        return fetch('/bookings/{{ $booking->id }}/mark-as-paid', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                payment_id: data.orderID,
                                amount: "{{ $booking->amount }}"
                            })
                        }).then(function(response) {
                            if (response.ok) {
                                Toastify({
                                    text: "Payment successful! Appointment confirmed.",
                                    duration: 3000,
                                    close: true,
                                    gravity: "top",
                                    position: "right",
                                    backgroundColor: "#4CAF50",
                                }).showToast();
                                setTimeout(() => window.location.reload(), 2000);
                            } else {
                                Toastify({
                                    text: "Payment verification failed",
                                    backgroundColor: "#dc3545",
                                }).showToast();
                            }
                        });
                    },
                    onError: function(err) {
                        Toastify({
                            text: "Payment error: " + err.message,
                            backgroundColor: "#dc3545",
                        }).showToast();
                    }
                }).render("#paypal-button-{{ $booking->id }}");
            @endif
        @endforeach
        
        // Bulk payment container
        paypal.HostedButtons({
            hostedButtonId: "AED734G8CMTPW",
            payment: {
                amount: {
                    value: "{{ $bookings->sum('amount') }}",
                    currency_code: "PHP"
                }
            },
            onApprove: function(data, actions) {
                // Handle bulk payment approval
            }
        }).render("#paypal-bulk-container");
    });
    </script>
    
    <!-- Your existing bookings.js -->
    <script src="{{ asset('js/bookings.js') }}"></script>
    @push('scripts')
<script>
src="https://www.paypal.com/sdk/js?client-id=BAAMXMREAE6YVJvRoxcLPnJ8LmmXrRn2FLVOlQRqW4FPzrF3igXuz8ekpUYOZVw75m0B0gmvOpOF_4tyOg&components=hosted-buttons&disable-funding=venmo&currency=PHP">
</script>
@endpush
