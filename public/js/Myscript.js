document.addEventListener('DOMContentLoaded', function() {
    
    const promptLogin = document.getElementById('promptLogin');
        if (promptLogin) {
            promptLogin.addEventListener('click', function () {
                document.getElementById('loginDropdown').setAttribute('aria-hidden', 'false');
                document.getElementById('loginDropdown').style.display = 'block';
            });
        }
    
    
    // Constants and Data
    const servicesData = {
        grooming: {
            title: "Professional Grooming",
            description: "Our full grooming service includes bath, haircut, nail trimming, and ear cleaning.",
            price: "1",
            duration: "1-2 hours",
            image: "images/grooming.jpg"
        },
        consultation: {
            title: "Veterinary Consultation",
            description: "Comprehensive health assessments with our experienced veterinarians.",
            price: "2",
            duration: "30-45 minutes",
            image: "images/consultation.jpg"
        },
        surgery: {
            title: "Surgical Services",
          
            description: "Our surgical suite is equipped for a range of procedures.",
            contactForBooking: true
        },
        laboratory: {
            title: "Diagnostic Laboratory",
            description: "On-site laboratory services for fast, accurate results.",
            price: "3"
        },
        vaccination: {
            title: "Vaccination Services",
            description: "Essential vaccinations including rabies, distemper, parvovirus.",
            price: "4"
        },
        appointment: {
            title: "Appointment Booking",
            description: "Schedule your pet's visit with our veterinary team.",
            bookable: true
        }
    };

   // Show login when clicking "Book Now"
   document.getElementById('promptLogin')?.addEventListener('click', function () {
    const loginDropdown = document.getElementById('loginDropdown');
    const signupDropdown = document.getElementById('signupDropdown');

    // Close signup dropdown
    signupDropdown?.classList.remove('show');

    // Show login dropdown
    loginDropdown.classList.add('show');

    // Scroll up
    setTimeout(() => {
        loginDropdown.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }, 100); // slight delay for DOM to render

    // Add a temporary class to indicate it was opened via Book Now
    loginDropdown.dataset.openedByPrompt = "true";
});


// Close login when clicking X button
document.getElementById('closeLoginBtn')?.addEventListener('click', function () {
    const loginDropdown = document.getElementById('loginDropdown');
    loginDropdown.classList.remove('show');
    loginDropdown.dataset.openedByPrompt = "false";
});


// Close dropdowns when clicking outside
document.addEventListener('click', function (event) {
    const loginDropdown = document.getElementById('loginDropdown');
    const signupDropdown = document.getElementById('signupDropdown');

    // Only proceed if loginDropdown is actually shown
    const isLoginVisible = loginDropdown?.classList.contains('show');
    const isSignupVisible = signupDropdown?.classList.contains('show');

    const clickedInsideLogin = loginDropdown?.contains(event.target);
    const clickedLoginTrigger = event.target.id === 'loginBtn' || event.target.id === 'promptLogin';

    const clickedInsideSignup = signupDropdown?.contains(event.target);
    const clickedSignupTrigger = event.target.id === 'signupBtn';

    if (isLoginVisible && !clickedInsideLogin && !clickedLoginTrigger) {
        loginDropdown.classList.remove('show');
        loginDropdown.dataset.openedByPrompt = "false";
    }

    if (isSignupVisible && !clickedInsideSignup && !clickedSignupTrigger) {
        signupDropdown.classList.remove('show');
    }
});


    // Modal functionality
    const serviceModal = document.getElementById('serviceModal');
    const serviceModalTitle = document.getElementById('modalTitle');
    const serviceModalDescription = document.getElementById('modalDescription');
    const serviceModalDetails = document.getElementById('modalDetails');
    const serviceModalFooter = document.querySelector('.modal-footer');
    const serviceModalCloseBtn = document.querySelector('#serviceModal .close-btn');
const serviceModalImage = document.getElementById('modalServiceImage');
      // Show service modal function
    function showServiceModal(service) {
        serviceModalTitle.textContent = service.title;
        serviceModalDescription.textContent = service.description;
        
        
        // Clear previous details and footer
       serviceModalDetails.innerHTML = '';
        serviceModalFooter.innerHTML = '';
        
        if (service.price || service.duration) {
            let detailsHTML = '';
            if (service.price) detailsHTML += `<p><strong>Price:</strong> ${service.price}</p>`;
            if (service.duration) detailsHTML += `<p><strong>Duration:</strong> ${service.duration}</p>`;
            serviceModalDetails.innerHTML = detailsHTML;
        }
        
        // Add booking options
        if (service.bookable) {
            const bookBtn = document.createElement('button');
            bookBtn.className = 'book-btn';
            bookBtn.textContent = 'Book Now';
            bookBtn.addEventListener('click', function() {
                alert(`Booking ${service.title} service`);
            });
            serviceModalFooter.appendChild(bookBtn);
        } else if (service.contactForBooking) {
            const contactMsg = document.createElement('p');
            contactMsg.className = 'contact-msg';
            contactMsg.innerHTML = `Please <a href="contact.html">contact us</a> to schedule this service`;
            serviceModalFooter.appendChild(contactMsg);
        }
        
        serviceModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    // Close modal function
    function closeServiceModal() {
        serviceModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Set up service card click handlers
    document.querySelectorAll('.service-card .view-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const serviceCard = this.closest('.service-card');
            if (serviceCard) {
                const serviceTitle = serviceCard.querySelector('h3').textContent;
                
                // Find matching service (case-insensitive)
                const serviceKey = Object.keys(servicesData).find(key => 
                    servicesData[key].title.toLowerCase() === serviceTitle.toLowerCase()
                );
                
                if (serviceKey) {
                    showServiceModal(servicesData[serviceKey]);
                } else {
                    console.error('Service not found:', serviceTitle);
                }
            }
        });
    });

    // Close modal events
    serviceModalCloseBtn.addEventListener('click', closeServiceModal);
    window.addEventListener('click', function(e) {
        if (e.target === serviceModal) {
            closeServiceModal();
        }
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && serviceModal.style.display === 'flex') {
            closeServiceModal();
        }
    });

    const tipsData = {
        chihuahua: {
            title: "Chihuahua Care Tips",
            image: "image/Chihuahua.jpg",
            description: "Chihuahuas may be small, but they need big care! Keep them warm in cool weather, protect their fragile bones, and brush their teeth regularly to prevent dental issues. Provide short daily walks and mental stimulation to keep them active without overexertion. Feed high-quality small-breed food in proper portions to maintain a healthy weight. Early socialization helps curb their feisty temperament. Regular vet check-ups are essential to monitor for common health problems like hypoglycemia and heart conditions. With proper care, your tiny companion will thrive!"
        },
        pomeranian: {
            title: "Pomeranian Care Tips",
            image: "image/Pomeranian.jpg",
            description: "Poms need daily brushing for their fluffy coat and monthly grooming. Protect their tiny joints - no high jumps! Walk them daily but avoid overexertion. Brush teeth 3-4x weekly to prevent dental disease. Use a harness (not collar) to protect their delicate trachea. Feed small-breed formula to maintain energy. Socialize early to curb excessive barking. Watch for luxating patellas and schedule regular vet checks. Their big personality needs patient training and lots of love!"
        },
        "german shepherd": {
            title: "German Shepherd Care Tips",
            image: "image/GermanShepherd.jpg",
            description: "Active and intelligent, German Shepherds need daily exercise (1-2 hours) and mental challenges to stay happy. Their double coat requires weekly brushing (daily during shedding season). Avoid overexertion in puppies to protect developing joints and hips - ask your vet about hip dysplasia prevention. Train early with positive reinforcement to channel their protective instincts properly. Feed large-breed formula to support their size and energy. Watch for common issues like bloat (feed smaller meals) and degenerative myelopathy. Regular vet checks and proper socialization are key to raising a well-adjusted companion."
        },
        bulldog: {
            title: "Bulldog Care Tips",
            image: "image/Bulldog.jpg",
            description: "Bulldogs are lovable but need special care. Their short snouts make them prone to breathing problems – avoid overheating and strenuous exercise. Clean their face wrinkles daily to prevent infections. Their sensitive skin may need special shampoos. Keep them in air-conditioned spaces during hot weather. Feed weight-management food to avoid obesity, a common issue. Use a harness instead of a collar to protect their neck. Watch for hip dysplasia and eye problems. Regular vet visits are essential for this adorable but high-maintenance breed."
        },
        aspin: {
            title: "Aspin Care Tips",
            image: "image/Aspin.jpg",
            description: "ASPINs are tough, smart, and low-maintenance Philippine dogs. Their short coats need just weekly brushing. They thrive on moderate exercise (30-60 mins daily) and mental challenges. Feed quality local-brand food with proper portions to avoid obesity. Vaccinate regularly against common tropical diseases like parvo and distemper. Train with positive reinforcement – they're eager learners! Watch for skin allergies (common in humid climates) and tick-borne illnesses. Most ASPINs are naturally hardy, but annual vet checks keep them in top shape. Their loyalty and adaptability make them perfect Filipino companions!"
        },
        poodle: {
            title: "Poodle Care Tips",
            image: "image/Poodle.jpg",
            description: "Poodles (Toy, Miniature & Standard) need regular grooming every 4-6 weeks to maintain their curly, hypoallergenic coat. Brush daily to prevent mats. Their high intelligence requires mental stimulation (puzzle toys, training) to avoid boredom. Provide daily exercise (walks, playtime) adjusted to their size. Poodles are prone to ear infections, so clean ears weekly. Use dog-safe shampoo to protect their sensitive skin. Feed high-quality food matching their size/age. Watch for joint issues (especially in Toys/Minis) and eye problems. Regular vet visits help maintain their elegant looks and lively personality!"

        }
    };

    // Auth Dropdown Functionality
    const setupAuthDropdowns = () => {
        const loginBtn = document.getElementById('loginBtn');
        const signupBtn = document.getElementById('signupBtn');
        const loginDropdown = document.getElementById('loginDropdown');
        const signupDropdown = document.getElementById('signupDropdown');
        const loginForm = document.getElementById('loginForm');
        const signupForm = document.getElementById('signupForm');
        const switchToSignup = document.getElementById('switchToSignup');
        const switchToLogin = document.getElementById('switchToLogin');

        // Close buttons (dynamically selected in case they don't exist in HTML)
        const loginCloseBtn = loginDropdown?.querySelector('.close-btn');
        const signupCloseBtn = signupDropdown?.querySelector('.close-btn');

        // Toggle dropdown visibility
        const toggleDropdown = (dropdown, button, show, otherDropdown = null) => {
            if (!dropdown || !button) return;
            
            // Update ARIA attributes for accessibility
            dropdown.setAttribute('aria-hidden', String(!show));
            button.setAttribute('aria-expanded', String(show));
            
            if (show) {
                dropdown.classList.add('show');
                // Hide other dropdown if provided
                if (otherDropdown) {
                    otherDropdown.classList.remove('show');
                    otherDropdown.setAttribute('aria-hidden', 'true');
                    const otherButton = otherDropdown === loginDropdown ? signupBtn : loginBtn;
                    otherButton?.setAttribute('aria-expanded', 'false');
                }
            } else {
                dropdown.classList.remove('show');
            }
        };

        // Event Handlers
        const handleLoginClick = (e) => {
            e.stopPropagation();
            const isExpanded = loginBtn.getAttribute('aria-expanded') === 'true';
            toggleDropdown(loginDropdown, loginBtn, !isExpanded, signupDropdown);
        };

        const handleSignupClick = (e) => {
            e.stopPropagation();
            const isExpanded = signupBtn.getAttribute('aria-expanded') === 'true';
            toggleDropdown(signupDropdown, signupBtn, !isExpanded, loginDropdown);
        };

        const handleSwitchToSignup = (e) => {
            e.preventDefault();
            toggleDropdown(loginDropdown, loginBtn, false);
            toggleDropdown(signupDropdown, signupBtn, true);
        };

        const handleSwitchToLogin = (e) => {
            e.preventDefault();
            toggleDropdown(signupDropdown, signupBtn, false);
            toggleDropdown(loginDropdown, loginBtn, true);
        };

        const handleOutsideClick = (e) => {
            if (!loginDropdown.contains(e.target) && e.target !== loginBtn) {
                toggleDropdown(loginDropdown, loginBtn, false);
            }
            if (!signupDropdown.contains(e.target) && e.target !== signupBtn) {
                toggleDropdown(signupDropdown, signupBtn, false);
            }
        };

       

        const handleSignupSubmit = (e) => {
            e.preventDefault();
            // Add your signup logic here
            alert('Signup functionality would be implemented here');
            toggleDropdown(signupDropdown, signupBtn, false);
        };

        // Event Listeners
        if (loginBtn && loginDropdown) {
            loginBtn.addEventListener('click', handleLoginClick);
        }

        if (signupBtn && signupDropdown) {
            signupBtn.addEventListener('click', handleSignupClick);
        }

        if (loginCloseBtn) {
            loginCloseBtn.addEventListener('click', () => toggleDropdown(loginDropdown, loginBtn, false));
        }

        if (signupCloseBtn) {
            signupCloseBtn.addEventListener('click', () => toggleDropdown(signupDropdown, signupBtn, false));
        }

        if (switchToSignup) {
            switchToSignup.addEventListener('click', handleSwitchToSignup);
        }

        if (switchToLogin) {
            switchToLogin.addEventListener('click', handleSwitchToLogin);
        }

        if (loginForm) {
            loginForm.addEventListener('submit', handleLoginSubmit);
        }

        if (signupForm) {
            signupForm.addEventListener('submit', handleSignupSubmit);
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', handleOutsideClick);

        // Prevent dropdown from closing when clicking inside
        loginDropdown?.addEventListener('click', (e) => e.stopPropagation());
        signupDropdown?.addEventListener('click', (e) => e.stopPropagation());

        // Close with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                toggleDropdown(loginDropdown, loginBtn, false);
                toggleDropdown(signupDropdown, signupBtn, false);
            }
        });
    };

    // Slider Functionality
    const setupSlider = () => {
        const slider = document.querySelector('.slider');
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.slider-dot');
        const prevBtn = document.querySelector('.prev');
        const nextBtn = document.querySelector('.next');
        const sliderContainer = document.querySelector('.slider-container');

        if (!slider || slides.length === 0 || !dots.length || !prevBtn || !nextBtn) return;

        let currentSlide = 0;
        const slideCount = slides.length;
        let slideInterval;

        const goToSlide = (slideIndex) => {
            currentSlide = slideIndex;
            slider.style.transform = `translateX(-${currentSlide * 100}%)`;
            dots.forEach((dot, index) => dot.classList.toggle('active', index === currentSlide));
        };

        const nextSlide = () => goToSlide((currentSlide + 1) % slideCount);
        const prevSlide = () => goToSlide((currentSlide - 1 + slideCount) % slideCount);

        const startAutoSlide = () => {
            stopAutoSlide();
            slideInterval = setInterval(nextSlide, 5000);
        };

        const stopAutoSlide = () => {
            if (slideInterval) clearInterval(slideInterval);
        };

        // Initialize
        goToSlide(0);
        nextBtn.addEventListener('click', nextSlide);
        prevBtn.addEventListener('click', prevSlide);
        dots.forEach((dot, index) => dot.addEventListener('click', () => goToSlide(index)));
        startAutoSlide();

        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoSlide);
            sliderContainer.addEventListener('mouseleave', startAutoSlide);
        }
    };

    // Modal Functionality
    const setupModals = () => {
        const modal = document.getElementById('dogModal');
        const closeBtn = modal?.querySelector('.close-btn');

        if (!modal || !closeBtn) {
            console.log('Modal or close button not found - skipping modal setup');
            return;
        }

        const showModal = (content, isService = false) => {
            const modalImage = modal.querySelector('#modalImage');
            const modalTitle = modal.querySelector('#modalTitle');
            const modalDescription = modal.querySelector('#modalDescription');
            const modalFooter = modal.querySelector('.modal-footer') || document.createElement('div');

            // Clear existing footer if it exists
            if (modal.querySelector('.modal-footer')) {
                modal.querySelector('.modal-footer').remove();
            }

            modalFooter.className = 'modal-footer';
            modalFooter.innerHTML = '';

            if (modalImage && modalTitle && modalDescription) {
                modalImage.src = content.image;
                modalImage.alt = content.title;
                modalTitle.textContent = content.title;
                modalDescription.textContent = content.description;

                if (isService) {
                    // Add service details
                    if (content.price || content.duration) {
                        const details = document.createElement('div');
                        details.className = 'service-details';
                        details.innerHTML = `
                            ${content.price ? `<p><strong>Price:</strong> ${content.price}</p>` : ''}
                            ${content.duration ? `<p><strong>Duration:</strong> ${content.duration}</p>` : ''}
                        `;
                        modalDescription.after(details);
                    }

                    // Add booking options
                    if (content.bookable) {
                        const bookBtn = document.createElement('button');
                        bookBtn.className = 'book-btn';
                        bookBtn.textContent = 'Book Now';
                        bookBtn.addEventListener('click', () => {
                            alert(`Booking ${content.title} service`);
                        });
                        modalFooter.appendChild(bookBtn);
                    } else if (content.contactForBooking) {
                        const contactMsg = document.createElement('p');
                        contactMsg.className = 'contact-msg';
                        contactMsg.innerHTML = `Please <a href="#contact">contact us</a> to schedule ${content.title.toLowerCase()}`;
                        modalFooter.appendChild(contactMsg);
                    }
                }

                modal.querySelector('.modal-content').appendChild(modalFooter);
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        };

        const closeModal = () => {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        };

        // Service cards
        document.querySelectorAll('.service-card .view-btn').forEach(button => {
    button.addEventListener('click', (e) => {
        e.preventDefault();
        const serviceCard = button.closest('.service-card');
        if (serviceCard) {
            const serviceTitle = serviceCard.querySelector('h3').textContent;
            
            // Find the service by title (case-insensitive)
            const serviceKey = Object.keys(servicesData).find(key => 
                servicesData[key].title.toLowerCase() === serviceTitle.toLowerCase()
            );
            
            if (serviceKey) {
                // Use the existing serviceModal 
                const modal = document.getElementById('serviceModal');
                const modalImage = modal.querySelector('#modalImage');
                const modalTitle = modal.querySelector('#modalTitle');
                const modalDescription = modal.querySelector('#modalDescription');
                const modalDetails = modal.querySelector('#modalDetails');
                const modalFooter = modal.querySelector('.modal-footer');
                
                const service = servicesData[serviceKey];
                
                modalImage.src = service.image;
                modalImage.alt = service.title;
                modalTitle.textContent = service.title;
                modalDescription.textContent = service.description;
                
                modalDetails.innerHTML = '';
                modalFooter.innerHTML = '';
                
                if (service.price || service.duration) {
                    let detailsHTML = '';
                    if (service.price) detailsHTML += `<p><strong>Price:</strong> ${service.price}</p>`;
                    if (service.duration) detailsHTML += `<p><strong>Duration:</strong> ${service.duration}</p>`;
                    modalDetails.innerHTML = detailsHTML;
                }
                
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            } else {
                console.error('Service not found:', serviceTitle);
            }
        }
    });
});

        // Dog care tips
        document.querySelectorAll('.dog-card .view-btn').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const dogCard = button.closest('.dog-card');
                if (dogCard) {
                    const dogType = dogCard.querySelector('.dog-name')?.textContent.toLowerCase();
                    if (dogType && tipsData[dogType]) {
                        showModal(tipsData[dogType]);
                    } else {
                        showModal({
                            title: dogCard.querySelector('.dog-name').textContent + " Care Tips",
                            image: dogCard.querySelector('.dog-image').src,
                            description: "General care information for this breed."
                        });
                    }
                }
            });
        });

        // Close modal events
        closeBtn.addEventListener('click', closeModal);
        window.addEventListener('click', (e) => e.target === modal && closeModal());
        document.addEventListener('keydown', (e) => e.key === 'Escape' && modal.style.display === 'flex' && closeModal());
    };

     // Scroll-to-top
     const scrollToTopBtn = document.getElementById("scrollToTopBtn");
     window.addEventListener("scroll", () => {
         scrollToTopBtn.style.display = window.scrollY > 200 ? "block" : "none";
     });
 
     scrollToTopBtn?.addEventListener("click", () => {
         window.scrollTo({ top: 0, behavior: "smooth" });
     });


     // Initialize all functionality
    setupAuthDropdowns();
    setupSlider();
    setupModals();
 });


