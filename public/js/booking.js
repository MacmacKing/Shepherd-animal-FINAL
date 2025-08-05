document.addEventListener('DOMContentLoaded', function () {
    console.log('PayPal containers:', document.querySelectorAll('[id^="paypal-container-"]').length);
    console.log('✅ booking.js loaded');

    // Initialize PayPal buttons
    function initializePayPalButtons() {
        // Check if PayPal is loaded
        if (typeof paypal === 'undefined') {
            console.error('PayPal SDK not loaded');
            setTimeout(initializePayPalButtons, 500); // Retry after delay
            return;
        }

        document.querySelectorAll('[id^="paypal-container-"]').forEach(container => {
            const bookingId = container.id.replace('paypal-container-', '');
            const amount = container.dataset.amount || '500'; // Default amount if not set

            paypal.HostedButtons({
                hostedButtonId: "AED734G8CMTPW",
                onApprove: function(data, actions) {
                    return fetch(`/bookings/${bookingId}/process-payment`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            payment_id: data.orderID,
                            amount: amount
                        })
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            showToast('Payment successful! Booking confirmed.', 'success');
                            setTimeout(() => window.location.reload(), 1500);
                        } else {
                            showToast(result.message || 'Payment failed', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('Payment processing error', 'error');
                    });
                },
                onError: function(err) {
                    console.error('PayPal error:', err);
                    showToast('Payment error: ' + err.message, 'error');
                }
            }).render(container);
        });
    }

    // View booking modal handler
    const viewButtons = document.querySelectorAll('.view-booking');
    viewButtons.forEach(button => {
        button.addEventListener('click', function () {
            const bookingId = this.dataset.id;
            fetch(`/admin/bookings/${bookingId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modal-pet-name').textContent = data.pet_name;
                    document.getElementById('modal-owner').textContent = data.owner_name;
                    document.getElementById('modal-service').textContent = data.service_type;
                    document.getElementById('modal-date').textContent = data.date;
                    document.getElementById('modal-time').textContent = data.time;
                    
                    const statusBadge = document.getElementById('modal-status');
                    statusBadge.textContent = data.status;
                    statusBadge.className = 'badge ' + getStatusBadgeClass(data.status);
                    
                    new bootstrap.Modal(document.getElementById('viewBookingModal')).show();
                })
                .catch(console.error);
        });
    });

    // Edit booking redirect handler
    document.querySelectorAll('.btn-edit-booking').forEach(button => {
        button.addEventListener('click', function () {
            window.location.href = `/admin/bookings/${this.dataset.bookingId}/edit`;
        });
    });

    // Delete handler for both bookings and pets
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-booking-btn, .delete-pet')) {
            e.preventDefault();
            const button = e.target.closest('.delete-booking-btn, .delete-pet');
            const form = button.closest('form');
            
            if (confirm('Are you sure you want to delete this?')) {
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: '_method=DELETE&_token=' + encodeURIComponent(form.querySelector('input[name="_token"]').value)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        form.closest('tr').remove();
                        showToast('Deleted successfully', 'success');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Error deleting', 'error');
                });
            }
        }
    });

    // Edit booking handler
    document.querySelectorAll('.btn-edit-booking').forEach(button => {
        button.addEventListener('click', function () {
            window.location.href = `/admin/bookings/${this.dataset.bookingId}/edit`;
        });
    });

    // Delete handler
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-booking-btn, .delete-pet')) {
            e.preventDefault();
            const form = e.target.closest('form');
            
            if (confirm('Are you sure you want to delete this?')) {
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: '_method=DELETE'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Deleted successfully', 'success');
                        form.closest('tr').remove();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Error deleting', 'error');
                });
            }
        }
    });

    // Helper function for status badges
    function getStatusBadgeClass(status) {
        switch (status.toLowerCase()) {
            case 'pending': return 'bg-warning text-dark';
            case 'confirmed': return 'bg-success';
            case 'cancelled': return 'bg-danger';
            default: return 'bg-secondary';
        }
    }

    // Toast notification helper
    function showToast(message, type = 'success') {
        const bgColor = type === 'success' ? '#4CAF50' : '#dc3545';
        if (typeof Toastify === 'function') {
            Toastify({
                text: message,
                duration: 3000,
                close: true,
                gravity: 'top',
                position: 'right',
                backgroundColor: bgColor,
            }).showToast();
        } else {
            alert(`${type.toUpperCase()}: ${message}`);
        }
    }

    // Initialize PayPal buttons
    initializePayPalButtons();
});