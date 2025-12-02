// Contact Page JavaScript - Hero Style
document.addEventListener('DOMContentLoaded', function() {
    
    // ====================================
    // FORM VALIDATION
    // ====================================
    
    const contactForm = document.querySelector('.contact-form');
    
    if (contactForm) {
        
        // Real-time validation for inputs
        const formInputs = contactForm.querySelectorAll('input, textarea');
        
        formInputs.forEach(input => {
            // Validate on blur
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            // Remove error state on input
            input.addEventListener('input', function() {
                if (this.classList.contains('error')) {
                    this.classList.remove('error');
                    const errorMsg = this.nextElementSibling;
                    if (errorMsg && errorMsg.classList.contains('error-message')) {
                        errorMsg.classList.remove('show');
                    }
                }
            });
        });
        
        // Form submission
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;
            
            // Validate all fields
            formInputs.forEach(input => {
                if (!validateField(input)) {
                    isValid = false;
                }
            });
            
            if (isValid) {
                submitForm();
            }
        });
    }
    
    // ====================================
    // FIELD VALIDATION FUNCTION
    // ====================================
    
    function validateField(field) {
        const value = field.value.trim();
        let isValid = true;
        let errorMessage = '';
        
        // Required field check
        if (field.hasAttribute('required') && value === '') {
            isValid = false;
            errorMessage = 'This field is required';
        }
        
        // Email validation
        if (field.type === 'email' && value !== '') {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                errorMessage = 'Please enter a valid email address';
            }
        }
        
        // Name validation
        if (field.name === 'full_name' && value !== '' && value.length < 2) {
            isValid = false;
            errorMessage = 'Name must be at least 2 characters';
        }
        
        // Subject validation
        if (field.name === 'subject' && value !== '' && value.length < 3) {
            isValid = false;
            errorMessage = 'Subject must be at least 3 characters';
        }
        
        // Message validation
        if (field.name === 'message' && value !== '' && value.length < 10) {
            isValid = false;
            errorMessage = 'Message must be at least 10 characters';
        }
        
        // Apply validation state
        if (isValid) {
            field.classList.remove('error');
            field.classList.add('success');
            removeErrorMessage(field);
        } else {
            field.classList.remove('success');
            field.classList.add('error');
            showErrorMessage(field, errorMessage);
        }
        
        return isValid;
    }
    
    // ====================================
    // ERROR MESSAGE FUNCTIONS
    // ====================================
    
    function showErrorMessage(field, message) {
        removeErrorMessage(field);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message show';
        errorDiv.textContent = message;
        
        field.parentNode.insertBefore(errorDiv, field.nextSibling);
    }
    
    function removeErrorMessage(field) {
        const errorMsg = field.nextElementSibling;
        if (errorMsg && errorMsg.classList.contains('error-message')) {
            errorMsg.remove();
        }
    }
    
    // ====================================
    // FORM SUBMISSION
    // ====================================
    
    function submitForm() {
        const submitBtn = contactForm.querySelector('.btn-primary-hero');
        const formData = new FormData(contactForm);
        
        // Add loading state
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span>Sending...</span>';
        
        // Submit via AJAX
        fetch(contactForm.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            // Remove loading state
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            
            if (data.success) {
                showSuccessMessage('Message sent successfully! We\'ll get back to you soon.');
                contactForm.reset();
                
                // Remove success classes
                const formInputs = contactForm.querySelectorAll('input, textarea');
                formInputs.forEach(input => {
                    input.classList.remove('success', 'error');
                });
            } else {
                showErrorNotification(data.message || 'Something went wrong. Please try again.');
            }
        })
        .catch(error => {
            // Remove loading state
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            
            console.error('Error:', error);
            showErrorNotification('Failed to send message. Please check your connection.');
        });
    }
    
    // ====================================
    // SUCCESS/ERROR NOTIFICATIONS
    // ====================================
    
    function showSuccessMessage(message) {
        const existingMsg = document.querySelector('.success-message');
        if (existingMsg) {
            existingMsg.remove();
        }
        
        const successDiv = document.createElement('div');
        successDiv.className = 'success-message show';
        successDiv.textContent = message;
        
        const contactLeft = document.querySelector('.contact-left');
        contactLeft.insertBefore(successDiv, contactForm);
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            successDiv.classList.remove('show');
            setTimeout(() => successDiv.remove(), 300);
        }, 5000);
    }
    
    function showErrorNotification(message) {
        alert(message);
    }
    
    // ====================================
    // PARALLAX EFFECT FOR CIRCLES
    // ====================================
    
    const contactCircles = document.querySelectorAll('.contact-circle');
    if (contactCircles.length > 0 && window.innerWidth > 768) {
        window.addEventListener('mousemove', function(e) {
            const mouseX = e.clientX / window.innerWidth;
            const mouseY = e.clientY / window.innerHeight;
            
            contactCircles.forEach((circle, index) => {
                const speed = (index + 1) * 10;
                const x = (mouseX - 0.5) * speed;
                const y = (mouseY - 0.5) * speed;
                
                circle.style.transform = `translate(calc(-50% + ${x}px), calc(-50% + ${y}px)) rotate(${index * 45}deg)`;
            });
        });
    }
    
    // ====================================
    // ANIMATE SPARKLES
    // ====================================
    
    const sparkles = document.querySelectorAll('.contact-sparkle');
    sparkles.forEach((sparkle, index) => {
        sparkle.style.animationDelay = `${Math.random() * 3}s`;
    });
    
    // ====================================
    // INPUT ANIMATIONS
    // ====================================
    
    const inputs = document.querySelectorAll('.contact-form input, .contact-form textarea');
    
    inputs.forEach(input => {
        // Add focus effect
        input.addEventListener('focus', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        input.addEventListener('blur', function() {
            if (this.value === '') {
                this.style.transform = 'translateY(0)';
            }
        });
    });
    
    // ====================================
    // CHARACTER COUNTER FOR TEXTAREA
    // ====================================
    
    const messageTextarea = document.querySelector('textarea[name="message"]');
    
    if (messageTextarea) {
        const maxLength = 500;
        
        // Create character counter
        const counter = document.createElement('div');
        counter.className = 'char-counter';
        counter.style.cssText = 'text-align: right; font-size: 13px; color: #999; margin-top: -10px;';
        
        messageTextarea.parentNode.insertBefore(counter, messageTextarea.nextSibling);
        
        function updateCounter() {
            const length = messageTextarea.value.length;
            counter.textContent = `${length} / ${maxLength} characters`;
            
            if (length > maxLength) {
                counter.style.color = '#FF4444';
                messageTextarea.value = messageTextarea.value.substring(0, maxLength);
            } else if (length > maxLength * 0.9) {
                counter.style.color = '#FF9F0A';
            } else {
                counter.style.color = '#999';
            }
        }
        
        messageTextarea.addEventListener('input', updateCounter);
        updateCounter();
    }
    
    // ====================================
    // SMOOTH SCROLL
    // ====================================
    
    const smoothScrollLinks = document.querySelectorAll('a[href^="#"]');
    smoothScrollLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // ====================================
    // PREVENT MULTIPLE SUBMISSIONS
    // ====================================
    
    if (contactForm) {
        let isSubmitting = false;
        
        contactForm.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }
            isSubmitting = true;
            
            setTimeout(() => {
                isSubmitting = false;
            }, 3000);
        });
    }
    
    // ====================================
    // AUTO-SAVE FORM DATA
    // ====================================
    
    const autoSaveInputs = document.querySelectorAll('.contact-form input, .contact-form textarea');
    
    // Load saved data
    autoSaveInputs.forEach(input => {
        const savedValue = localStorage.getItem(`contact_${input.name}`);
        if (savedValue) {
            input.value = savedValue;
        }
        
        // Save on input
        input.addEventListener('input', function() {
            localStorage.setItem(`contact_${this.name}`, this.value);
        });
    });
    
    // Clear on successful submission
    if (contactForm) {
        contactForm.addEventListener('submit', function() {
            setTimeout(() => {
                autoSaveInputs.forEach(input => {
                    localStorage.removeItem(`contact_${input.name}`);
                });
            }, 1000);
        });
    }
    
    // ====================================
    // KEYBOARD SHORTCUTS
    // ====================================
    
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + Enter to submit
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            const activeElement = document.activeElement;
            if (activeElement && activeElement.closest('.contact-form')) {
                contactForm.dispatchEvent(new Event('submit', { cancelable: true }));
            }
        }
    });
    
    // ====================================
    // LOADING ANIMATION FOR IMAGES
    // ====================================
    
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.5s ease-in-out';
        
        if (img.complete) {
            img.style.opacity = '1';
        } else {
            img.addEventListener('load', function() {
                this.style.opacity = '1';
            });
        }
    });
    
    // ====================================
    // ACCESSIBILITY IMPROVEMENTS
    // ====================================
    
    const formFields = document.querySelectorAll('.contact-form input, .contact-form textarea');
    formFields.forEach(field => {
        if (!field.hasAttribute('aria-label')) {
            const placeholder = field.getAttribute('placeholder');
            if (placeholder) {
                field.setAttribute('aria-label', placeholder);
            }
        }
    });
    
    // ====================================
    // PERFORMANCE MONITORING
    // ====================================
    
    if (window.performance) {
        const perfData = window.performance.timing;
        const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
        console.log(`Contact page loaded in ${pageLoadTime}ms`);
    }
    
    console.log('Contact page JavaScript initialized successfully');
    
});