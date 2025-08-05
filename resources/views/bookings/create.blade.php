<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/bookings.css') }}">
    <script src="{{ asset('js/bookings.js') }}"></script>
    <title>Shepherd Animal Clinic - Book an Appointment</title>
</head>
<body>
    <header>
        <div class="clinic-name">SHEPHERD ANIMAL CLINIC</div>
        <div class="clinic-subtitle">Compassionate Care for Your Beloved Pets</div>
        <h1>Book an Appointment</h1>
    </header>
    
    <div class="form-container">
    <form method="POST" action="{{ route('bookings.store') }}">
        @csrf
        
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        <div class="form-row">
                <div class="form-group">
                    <label for="firstName" class="required">First Name</label>
                    <input type="text" id="firstName" name="firstName" required>
                </div>
                <div class="form-group">
                    <label for="lastName" class="required">Last Name</label>
                    <input type="text" id="lastName" name="lastName" required>
                </div>
            </div>
            
             <!-- Pet's Name -->
            <div class="form-group">
                <label for="pet_name" class="required">Pet's Name</label>
                <input type="text" id="pet_name" name="pet_name" required>
            </div>
            
            
           
            <!-- Appointment Type -->
            <div class="form-group">
                    <label for="service_type" class="required">Appointment Type</label>
                    <select id="service_type" name="service_type" required>
                        <option value="">Select...</option>
                        <option value="grooming">Grooming</option>
                        <option value="vaccination">Vaccination</option>
                        <option value="consultation">Consultation</option>
                        <option value="surgery">Surgery</option>
                        <option value="laboratory">Laboratory</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            
                <!-- Preferred Date -->
                <div class="form-group">
                    <label for="preferred_date" class="required">Preferred Date</label>
                    <input type="date" id="preferred_date" name="preferred_date" required>
                </div>

                <!-- Preferred Time -->
                <div class="form-group">
                    <label for="preferred_time" class="required">Preferred Time</label>
                    <select id="preferred_time" name="preferred_time" required>
                        <option value="">Select...</option>
                        <option value="09:00:00">Morning (8am - 12pm)</option>
                        <option value="13:00:00">Afternoon (12pm - 4pm)</option>
                        <option value="17:00:00">Evening (4pm - 7pm)</option>
                    </select>
                </div>

            
                 <!-- Contact -->
            <div class="form-group">
                <label for="contact" class="required">Phone</label>
                <input type="tel" id="contact" name="contact" required>
            </div>

             <!-- Notes -->
            <div class="form-group">
                <label for="notes">Additional Notes</label>
                <textarea id="notes" name="notes" rows="3"></textarea>
            </div>
            
            <div class="button-group">
                <button type="button" class="button-secondary" onclick="window.history.back()">Go Back</button>
                <button type="submit">Book Appointment</button>
            </div> 
            </form> 

        
        <div class="confirmation" id="confirmation">
            <h2>Thank You!</h2>
            <p>Your appointment request has been submitted successfully.</p>
            <p>We will contact you shortly to confirm your appointment details.</p>
            <p>For immediate assistance, please call us at (555) 123-4567</p>
        </div>
    </div>
</body>
</html>