@extends('layouts.admin') {{-- or any layout you use --}}
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush
@section('title', 'Shepherd Animal Clinic')

@section('content')

<div class="main-content">
    <div class="topbar">
        <div class="user-profile">
            <div class="user-avatar">
            <img src="https://placehold.co/40x40" alt="Admin Avatar">
            </div>
            <div class="user-details">
                <span class="user-name">Admin User</span>
                <span class="user-role">Administrator</span>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="section active" id="pet-records-section">
            <div class="section-header">
                <div class="section-title">Pet Records</div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Breed</th>
                        <th>Age</th>
                        <th>Owner</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pets as $pet)
                        <tr>
                            <td>{{ $pet->name }}</td>
                            <td>{{ ucfirst($pet->gender ?? 'N/A') }}</td>
                            <td>{{ $pet->breed ?? 'N/A' }}</td>
                            <td>{{ $pet->age }}</td>
                            <td>{{ $pet->user->name ?? 'Unknown' }}</td>
                            <td class="notes-cell">{{ $pet->description ?? 'No notes' }}</td>
                            <td>
                            <button class="btn btn-primary btn-sm view-pet" data-id="{{ $pet->id }}">
                                <i class="fas fa-eye"></i>
                            </button>
                                <a href="{{ route('admin.pets.edit', $pet->id) }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.pets.destroy', $pet->id) }}" class="delete-pet-form" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">No pet records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="content">
    <div class="section" id="appointments-section">
        <div class="section-header">
            <div class="section-title">Appointments</div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Pet Name</th>
                    <th>Owner</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->pet_name ?? 'N/A' }}</td>
                        <td>{{ $booking->user->name ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->preferred_date)->format('M d, Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->preferred_time)->format('h:i A') }}</td>
                        <td>{{ $booking->service_type ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-{{ 
                                $booking->status === 'Pending' ? 'warning' :
                                ($booking->status === 'Completed' ? 'success' : 'secondary') 
                            }}">
                                {{ $booking->status }}
                            </span>
                        </td>
                        <td>
                        <button class="btn btn-sm btn-info view-booking" data-id="{{ $booking->id }}">
                        <i class="fas fa-eye"></i>
                    </button>
                    <a href="{{ route('admin.bookings.edit', $booking->id) }}" class="btn btn-success btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form method="POST" action="{{ route('admin.bookings.destroy', $booking->id) }}" class="delete-booking-form" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm delete-booking-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                            </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No bookings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>
<!-- View Booking Modal -->
<div class="modal fade" id="viewBookingModal" tabindex="-1" aria-labelledby="viewBookingModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewBookingModalLabel">Booking Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>Pet Name:</strong> <span id="modal-pet-name"></span></p>
        <p><strong>Owner:</strong> <span id="modal-owner"></span></p>
        <p><strong>Service:</strong> <span id="modal-service"></span></p>
        <p><strong>Date:</strong> <span id="modal-date"></span></p>
        <p><strong>Time:</strong> <span id="modal-time"></span></p>
        <p><strong>Status:</strong> <span id="modal-status" class="badge"></span></p>
    
      </div>
    </div>
  </div>
</div>

<!-- Edit Booking Modal -->
<div class="modal fade" id="editBookingModal" tabindex="-1" aria-labelledby="editBookingModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="editBookingForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editBookingModalLabel">Edit Booking</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="edit-booking-id">

          <div class="mb-3">
            <label for="edit-pet-name" class="form-label">Pet Name</label>
            <input type="text" class="form-control" id="edit-pet-name" name="pet_name">
          </div>

          <div class="mb-3">
            <label for="edit-service" class="form-label">Service</label>
            <input type="text" class="form-control" id="edit-service" name="service_type">
          </div>

          <div class="mb-3">
            <label for="edit-date" class="form-label">Preferred Date</label>
            <input type="date" class="form-control" id="edit-date" name="preferred_date">
          </div>

          <div class="mb-3">
            <label for="edit-time" class="form-label">Preferred Time</label>
            <input type="time" class="form-control" id="edit-time" name="preferred_time">
          </div>

          <div class="mb-3">
            <label for="edit-status" class="form-label">Status</label>
            <select class="form-select" id="edit-status" name="status">
              <option value="pending">Pending</option>
              <option value="confirmed">Confirmed</option>
              <option value="cancelled">Cancelled</option>
            </select>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save Changes</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteBookingModal" tabindex="-1" aria-labelledby="deleteBookingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteBookingModalLabel">Confirm Deletion</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this booking?
      </div>
    </div>
  </div>
</div>

<!-- View Pet Modal -->
<div class="modal fade" id="viewPetModal" tabindex="-1" aria-labelledby="viewPetModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewPetModalLabel">Pet Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-4">
            <img id="modal-photo" src="" alt="Pet photo" class="img-fluid rounded mb-3" style="max-height: 200px; display: none;">
          </div>
          <div class="col-md-8">
            <div class="mb-3">
              <h5><span id="modal-pet-name" class="fw-bold"></span></h5>
              <p class="text-muted mb-1"><strong>Breed:</strong> <span id="modal-breed"></span></p>
              <p class="text-muted mb-1"><strong>Gender:</strong> <span id="modal-gender"></span></p>
              <p class="text-muted mb-1"><strong>Age:</strong> <span id="modal-age"></span></p>
            </div>
            <hr>
            <div class="mb-3">
              <h6>Owner Information</h6>
              <p class="text-muted mb-1"><strong>Name:</strong> <span id="modal-owner"></span></p>
              <p class="text-muted mb-1"><strong>Email:</strong> <span id="modal-owner-email"></span></p>
            </div>
            <hr>
            <div class="mb-3">
              <h6>Description</h6>
              <p id="modal-description" class="text-muted"></p>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/admin.js') }}"></script>
<script src="{{ asset('js/booking.js') }}"></script>
<script src="{{ asset('js/pets.js') }}"></script>
@endpush
@endsection





