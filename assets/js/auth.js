// Auth Page JavaScript
function toggleAuthForm(formType) {
    const signinPanel = document.getElementById('signin-panel');
    const signupPanel = document.getElementById('signup-panel');
    const welcomeTitle = document.getElementById('welcome-title');
    const welcomeText = document.getElementById('welcome-text');
    const authImage = document.getElementById('auth-food-image');
    
    if (formType === 'signup') {
        signinPanel.classList.add('hidden');
        signupPanel.classList.remove('hidden');
        welcomeTitle.textContent = 'Join Us Today!';
        welcomeText.textContent = 'Create your account and start your culinary journey with us';
        authImage.src = 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=600&h=600&fit=crop&crop=center';
    } else {
        signupPanel.classList.add('hidden');
        signinPanel.classList.remove('hidden');
        welcomeTitle.textContent = 'Welcome Back!';
        welcomeText.textContent = 'Sign in to access your account and manage your orders';
        authImage.src = 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&h=600&fit=crop&crop=center';
    }
}

// Add form validation and loading states
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '⏳ Processing...';
        
        // Re-enable after 5 seconds if still on page
        setTimeout(() => {
            if (submitBtn.disabled) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        }, 5000);
    });
});

// Add input focus effects
document.querySelectorAll('.form-group input, .form-group select').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'translateY(-2px)';
    });
    
    input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'translateY(0)';
    });
});