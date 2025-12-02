// Place Order / Checkout Page JavaScript
let currentStep = 1;
const totalSteps = 4;

// Initialize progress
updateProgress();

function updateProgress() {
    const progressFill = document.getElementById('progressFill');
    const progressPercentage = ((currentStep - 1) / (totalSteps - 1)) * 100;
    progressFill.style.width = progressPercentage + '%';
    
    // Update step states
    document.querySelectorAll('.progress-step').forEach((step, index) => {
        const stepNumber = index + 1;
        if (stepNumber < currentStep) {
            step.classList.add('completed');
            step.classList.remove('active');
        } else if (stepNumber === currentStep) {
            step.classList.add('active');
            step.classList.remove('completed');
        } else {
            step.classList.remove('active', 'completed');
        }
    });
}

function showStep(stepNumber) {
    // Hide all steps
    document.querySelectorAll('.step-content').forEach(step => {
        step.classList.remove('active');
    });
    
    // Show current step
    document.getElementById('step' + stepNumber).classList.add('active');
    
    currentStep = stepNumber;
    updateProgress();
}

function nextStep(nextStepNumber) {
    if (nextStepNumber <= totalSteps) {
        showStep(nextStepNumber);
    }
}

function prevStep(prevStepNumber) {
    if (prevStepNumber >= 1) {
        showStep(prevStepNumber);
    }
}

function validateStep2() {
    const requiredFields = document.querySelectorAll('#step2 input[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.style.borderColor = 'var(--danger)';
            isValid = false;
        } else {
            field.style.borderColor = 'var(--border)';
        }
    });
    
    if (isValid) {
        nextStep(3);
    } else {
        alert('Please fill in all required fields before continuing.');
    }
}

// Payment method selection
document.querySelectorAll('.payment-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.payment-option').forEach(opt => {
            opt.classList.remove('selected');
        });
        this.classList.add('selected');
        this.querySelector('input[type="radio"]').checked = true;
    });
});

// Form submission
document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('placeOrderBtn');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="loading-spinner"></span> Processing Order...';
    
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    
    if (paymentMethod === 'Online Payment') {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('api/prepare_payment.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '?page=payments';
            } else {
                alert('Error: ' + (data.message || 'Payment preparation failed'));
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    }
    // For Cash on Delivery, let the form submit normally
});

// Input validation for address fields
document.querySelectorAll('#step2 input[required]').forEach(input => {
    input.addEventListener('blur', function() {
        if (!this.value.trim()) {
            this.style.borderColor = 'var(--danger)';
        } else {
            this.style.borderColor = 'var(--border)';
        }
    });
    
    input.addEventListener('input', function() {
        if (this.value.trim()) {
            this.style.borderColor = 'var(--accent)';
        }
    });
});