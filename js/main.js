// Redline Demolition - Main JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Menu Toggle
    const menuToggle = document.getElementById('menu-toggle');
    const menuOverlay = document.getElementById('menu-overlay');
    const body = document.body;
    
    if (menuToggle && menuOverlay) {
        menuToggle.addEventListener('click', function() {
            menuOverlay.classList.toggle('active');
            body.style.overflow = menuOverlay.classList.contains('active') ? 'hidden' : '';
        });
        
        // Handle services dropdown
        const servicesLink = menuOverlay.querySelector('.menu-item-with-submenu .menu-link');
        const submenu = menuOverlay.querySelector('.menu-submenu');
        
        if (servicesLink && submenu) {
            servicesLink.addEventListener('click', function(e) {
                e.preventDefault();
                submenu.classList.toggle('active');
                this.classList.toggle('active');
            });
        }
        
        // Close menu when clicking a link (except services)
        const menuLinks = menuOverlay.querySelectorAll('.menu-link');
        menuLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                // Don't close if it's the services link
                if (!this.parentElement.classList.contains('menu-item-with-submenu')) {
                    menuOverlay.classList.remove('active');
                    body.style.overflow = '';
                }
            });
        });
        
        // Close menu when clicking submenu links
        const submenuLinks = menuOverlay.querySelectorAll('.submenu-link');
        submenuLinks.forEach(link => {
            link.addEventListener('click', function() {
                menuOverlay.classList.remove('active');
                submenu.classList.remove('active');
                body.style.overflow = '';
            });
        });
    }
    
    // Scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                
                // Start number counter if it's a metric
                if (entry.target.classList.contains('metric')) {
                    const numberElement = entry.target.querySelector('.metric-number');
                    if (numberElement && !numberElement.classList.contains('counted')) {
                        animateNumber(numberElement);
                        numberElement.classList.add('counted');
                    }
                }
            }
        });
    }, observerOptions);
    
    // Observe elements
    const animateElements = document.querySelectorAll('.section-title, .service-card, .project-item, .metric, .service-detail, .service-area, .animate-fade-up');
    animateElements.forEach(el => {
        observer.observe(el);
    });
    
    // Number counter animation
    function animateNumber(element) {
        const target = parseInt(element.getAttribute('data-count'));
        const duration = 2000; // 2 seconds
        const increment = target / (duration / 16); // 60fps
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current);
        }, 16);
    }
    
    // Smooth scroll for anchor links with offset
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const target = document.querySelector(targetId);
            if (target) {
                // Let CSS handle the offset with scroll-margin-top
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Sticky navigation on scroll
    const navigation = document.querySelector('.navigation-wrapper');
    
    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 100) {
            navigation.style.background = 'linear-gradient(to bottom, rgba(255,255,255,0.98) 0%, rgba(245,245,245,0.98) 100%)';
            navigation.style.backdropFilter = 'blur(10px)';
        } else {
            navigation.style.background = 'linear-gradient(to bottom, #FFFFFF 0%, #F5F5F5 100%)';
            navigation.style.backdropFilter = 'none';
        }
        
        // Always keep navigation visible
        navigation.style.transform = 'translateY(0)';
    });
    
    // Form submission
    const contactForm = document.getElementById('quick-contact');
    if (contactForm) {
        contactForm.addEventListener('submit', handleFormSubmit);
    }
    
    // Add animation classes to CSS
    const style = document.createElement('style');
    style.textContent = `
        .animate-in {
            animation: fadeInUp 0.8s ease forwards;
        }
        
        .section-title,
        .service-card,
        .project-item,
        .metric,
        .service-detail,
        .service-area {
            opacity: 0;
            transform: translateY(30px);
        }
        
        .animate-in {
            opacity: 1;
            transform: translateY(0);
        }
        
        .animate-fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }
        
        .animate-fade-up.animate-in {
            opacity: 1;
            transform: translateY(0);
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(style);
});

// Preloader (optional)
window.addEventListener('load', function() {
    // Add any preloader logic here
    document.body.classList.add('loaded');
});

// Form submission handler
function handleFormSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    const submitButton = form.querySelector('button[type="submit"]');
    const originalButtonText = submitButton.textContent;
    
    // Show loading state
    submitButton.disabled = true;
    submitButton.textContent = 'Sending...';
    
    // Get form data
    const formData = new FormData(form);
    
    // Send AJAX request
    fetch('send-email.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            showMessage(data.success, 'success');
            form.reset();
        } else {
            // Show error message
            showMessage(data.error || 'An error occurred. Please try again.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('An error occurred. Please try again or call us directly at (239) 337-3366.', 'error');
    })
    .finally(() => {
        // Reset button state
        submitButton.disabled = false;
        submitButton.textContent = originalButtonText;
    });
}

// Show message helper
function showMessage(message, type) {
    // Remove any existing messages
    const existingMessage = document.querySelector('.form-message');
    if (existingMessage) {
        existingMessage.remove();
    }
    
    // Create message element
    const messageDiv = document.createElement('div');
    messageDiv.className = `form-message form-message-${type}`;
    messageDiv.textContent = message;
    
    // Style the message
    messageDiv.style.cssText = `
        padding: 15px 20px;
        margin: 20px 0;
        border-radius: 4px;
        font-weight: 500;
        animation: slideInUp 0.3s ease;
        ${type === 'success' ? 
            'background: #4CAF50; color: white;' : 
            'background: #f44336; color: white;'}
    `;
    
    // Insert message after form
    const form = document.getElementById('quick-contact');
    form.parentNode.insertBefore(messageDiv, form.nextSibling);
    
    // Remove message after 5 seconds
    setTimeout(() => {
        messageDiv.remove();
    }, 5000);
}