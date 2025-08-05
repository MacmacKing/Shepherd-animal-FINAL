document.addEventListener('DOMContentLoaded', function () {
    // View pet modal handler
    const viewButtons = document.querySelectorAll('.view-pet');
    viewButtons.forEach(button => {
        button.addEventListener('click', function () {
            const petId = this.dataset.id;
            fetch(`/admin/pets/${petId}`)  // This now matches our route
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Update modal content
                    document.getElementById('modal-pet-name').textContent = data.name;
                    document.getElementById('modal-breed').textContent = data.breed;
                    document.getElementById('modal-gender').textContent = data.gender;
                    document.getElementById('modal-age').textContent = `${data.age} years`;
                    document.getElementById('modal-owner').textContent = data.user.name;
                    document.getElementById('modal-owner-email').textContent = data.user.email;
                    document.getElementById('modal-description').textContent = data.description || 'No description';
                    
                    // Handle photo
                    const photoElement = document.getElementById('modal-photo');
                    if (data.photo) {
                        photoElement.src = `/storage/${data.photo}`;
                        photoElement.style.display = 'block';
                    } else {
                        photoElement.style.display = 'none';
                    }
                    
                    // Show modal
                    new bootstrap.Modal(document.getElementById('viewPetModal')).show();
                })
                .catch(error => {
                    console.error('Error fetching pet details:', error);
                    alert('Failed to load pet details');
                });
        });
    });
    
   // Delete Pet Handler
   document.addEventListener('click', function(e) {
    if (e.target.closest('.delete-pet')) {
        e.preventDefault();
        const form = e.target.closest('form');
        
        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new URLSearchParams({
                _method: 'DELETE'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                form.closest('tr').remove(); // Remove the row from table
                // Optional: Show a small notification
                const alert = document.createElement('div');
                alert.className = 'alert alert-success fixed-top m-3';
                alert.textContent = 'Pet deleted successfully';
                document.body.appendChild(alert);
                setTimeout(() => alert.remove(), 3000);
            }
        })
        .catch(error => console.error('Error:', error));
    }
});
});
 