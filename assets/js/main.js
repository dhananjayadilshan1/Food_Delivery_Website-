// Toggle mobile menu
function toggleMobileMenu() {
    const navMenu = document.getElementById('navMenu');
    navMenu.classList.toggle('active');
}

// Close mobile menu when clicking outside
document.addEventListener('click', function(event) {
    const navMenu = document.getElementById('navMenu');
    const toggle = document.querySelector('.mobile-menu-toggle');

    if (!navMenu.contains(event.target) && !toggle.contains(event.target)) {
        navMenu.classList.remove('active');
    }
});

// Auto-hide alerts after 5 seconds
setTimeout(() => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    });
}, 5000);

// Initialize navbar scroll effect and nav link animations
document.addEventListener('DOMContentLoaded', function() {
    const navbar = document.querySelector('.navbar');
    const hero = document.querySelector('.hero-wrapper');
    const navLinks = document.querySelectorAll('.nav-link');

    // Navbar scroll effect
    function checkScroll() {
        const threshold = hero ? (hero.offsetHeight - 100) : 120;
        if (window.scrollY > threshold) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    checkScroll();
    window.addEventListener('scroll', checkScroll, { passive: true });

    // Nav link 3D tilt effect on hover
    navLinks.forEach(link => {
        link.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const tiltX = (y - centerY) * 0.1;
            const tiltY = (centerX - x) * 0.1;
            this.style.transform = `translateY(-3px) scale(1.05) rotateX(${tiltX}deg) rotateY(${tiltY}deg)`;
        });

        link.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    });
});