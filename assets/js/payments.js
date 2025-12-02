// Format card number with spaces (4 digits each)
document.getElementById('cardNumber')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '');
    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
    e.target.value = formattedValue;
});

// Format expiry date as MM/YY
document.getElementById('expiryDate')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    e.target.value = value;
});

// CVV: Allow only numbers
document.getElementById('cvv')?.addEventListener('input', function(e) {
    e.target.value = e.target.value.replace(/\D/g, '');
});

// Payment form validation and submission
document.getElementById('paymentForm')?.addEventListener('submit', function(e) {
    const cardNumber = document.getElementById('cardNumber').value.replace(/\s/g, '');
    const expiryDate = document.getElementById('expiryDate').value;
    const cvv = document.getElementById('cvv').value;
    
    // Validate card number length
    if (cardNumber.length < 13 || cardNumber.length > 19) {
        e.preventDefault();
        alert('Please enter a valid card number');
        return false;
    }
    
    // Validate expiry date format
    if (!expiryDate.match(/^\d{2}\/\d{2}$/)) {
        e.preventDefault();
        alert('Please enter a valid expiry date (MM/YY)');
        return false;
    }
    
    // Validate CVV length
    if (cvv.length < 3 || cvv.length > 4) {
        e.preventDefault();
        alert('Please enter a valid CVV');
        return false;
    }
    
    // Disable submit button and show loading state
    const submitBtn = this.querySelector('.btn-submit-payment');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="loading-spinner"></span> Processing Payment...';
});