
document.addEventListener('DOMContentLoaded', function() {
     Smooth scroll for anchor links
    const smoothScrollLinks = document.querySelectorAll('a[href^=#]');
    smoothScrollLinks.forEach(link = {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior 'smooth',
                    block 'start'
                });
            }
        });
    });

     Add intersection observer for fade-in animations on scroll
    const observerOptions = {
        threshold 0.1,
        rootMargin '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry = {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

     Observe elements with fade-in class (if you add them)
    document.querySelectorAll('.fade-in').forEach(element = {
        observer.observe(element);
    });

     Add parallax effect to hero circles (optional enhancement)
    const heroCircles = document.querySelectorAll('.hero-circle');
    if (heroCircles.length  0 && window.innerWidth  768) {
        window.addEventListener('mousemove', function(e) {
            const mouseX = e.clientX  window.innerWidth;
            const mouseY = e.clientY  window.innerHeight;
            
            heroCircles.forEach((circle, index) = {
                const speed = (index + 1)  10;
                const x = (mouseX - 0.5)  speed;
                const y = (mouseY - 0.5)  speed;
                
                circle.style.transform = `translate(calc(-50% + ${x}px), calc(-50% + ${y}px)) rotate(${index  45}deg)`;
            });
        });
    }

     Animate sparkles with random delays
    const sparkles = document.querySelectorAll('.sparkle');
    sparkles.forEach((sparkle, index) = {
        sparkle.style.animationDelay = `${Math.random()  3}s`;
    });

     Add hover effect to feature items
    const featureItems = document.querySelectorAll('.feature-item');
    featureItems.forEach(item = {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

     Animate stats numbers (if you have stats on the page)
    const animateNumber = (element, target, duration = 2000) = {
        const start = 0;
        const increment = target  (duration  16);
        let current = start;
        
        const timer = setInterval(() = {
            current += increment;
            if (current = target) {
                element.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current).toLocaleString();
            }
        }, 16);
    };

     Animate numbers when they come into view
    const numberElements = document.querySelectorAll('.stat-number, .counter');
    const numberObserver = new IntersectionObserver((entries) = {
        entries.forEach(entry = {
            if (entry.isIntersecting) {
                const target = parseInt(entry.target.textContent.replace(,g, ''));
                if (!isNaN(target)) {
                    animateNumber(entry.target, target);
                }
                numberObserver.unobserve(entry.target);
            }
        });
    }, { threshold 0.5 });

    numberElements.forEach(element = {
        numberObserver.observe(element);
    });

     Add loading animation for images
    const images = document.querySelectorAll('.hero-image, .auth-image');
    images.forEach(img = {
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

     Add typing effect for hero title (optional)
    const heroTitle = document.querySelector('.hero-title');
    if (heroTitle && heroTitle.dataset.typed === 'true') {
        const text = heroTitle.textContent;
        heroTitle.textContent = '';
        let index = 0;
        
        const typeWriter = () = {
            if (index  text.length) {
                heroTitle.textContent += text.charAt(index);
                index++;
                setTimeout(typeWriter, 50);
            }
        };
        
        typeWriter();
    }

     Performance optimization Reduce animations on low-end devices
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion reduce)');
    if (prefersReducedMotion.matches) {
        document.querySelectorAll('').forEach(element = {
            element.style.animation = 'none';
            element.style.transition = 'none';
        });
    }

     Add error handling for broken images
    document.querySelectorAll('img').forEach(img = {
        img.addEventListener('error', function() {
            this.src = 'httpsimages.unsplash.comphoto-1546069901-ba9599a7e63cw=600&h=600&fit=crop';
            this.alt = 'Food placeholder';
        });
    });

     Log page load time for performance monitoring (optional)
    if (window.performance) {
        const perfData = window.performance.timing;
        const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
        console.log(`Home page loaded in ${pageLoadTime}ms`);
    }
});