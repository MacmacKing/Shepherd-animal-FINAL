document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ booking.js loaded');

    // Navigation functionality
            document.querySelectorAll('.nav-item').forEach(item => {
                item.addEventListener('click', function() {
                    // Update active state in sidebar
                    document.querySelectorAll('.nav-item').forEach(nav => {
                        nav.classList.remove('active');
                    });
                    this.classList.add('active');
                    
                    // Show the corresponding section
                    const section = this.getAttribute('data-section');
                    document.querySelectorAll('.section').forEach(sec => {
                        sec.classList.remove('active');
                    });
                    document.querySelector(`#${section}-section`).classList.add('active');
                });
            }); 
          });

          