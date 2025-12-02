<?php

?>

<div class="modern-home contact-page">
    <div class="hero-wrapper">
        <div class="hero-content contact-grid">
            <!-- Left Section - Contact Form -->
            <div class="contact-left">
                <h1 class="contact-title">
                    Get in <span class="highlight">Touch</span>
                </h1>
                <p class="contact-sub">
                    Have questions, feedback or need help with an order? Send us a message and we'll respond as soon as possible.
                </p>

                <form class="contact-form" method="post" action="api/contact_submit.php">
                    <div class="form-row">
                        <input type="text" name="full_name" placeholder="Your full name" required>
                        <input type="email" name="email" placeholder="Your email address" required>
                    </div>

                    <input type="text" name="subject" placeholder="Subject" required>

                    <textarea name="message" placeholder="Write your message" rows="6" required></textarea>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary-hero">
                            <span>Send Message</span>
                            <span>→</span>
                        </button>
                        <a href="?page=items" class="btn-secondary-hero">
                            <span>Browse Menu</span>
                        </a>
                    </div>
                </form>
            </div>

            <div class="contact-right">
                <div class="contact-image-container">
                    <!-- Animated Circles -->
                    <div class="contact-circle contact-circle-1"></div>
                    <div class="contact-circle contact-circle-2"></div>
                    <div class="contact-circle contact-circle-3"></div>

                    <!-- Main Image Wrapper -->
                    <div class="contact-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600&h=600&fit=crop" alt="Contact Us" class="contact-image">
                    </div>

                    <!-- Floating Info Cards -->
                    <div class="contact-info-card contact-info-card-1">
                        <div class="info-card-icon">📞</div>
                        <div class="info-card-content">
                            <h4>Call Us</h4>
                            <p>+1 234-567-8900</p>
                        </div>
                    </div>

                    <div class="contact-info-card contact-info-card-2">
                        <div class="info-card-icon">⏰</div>
                        <div class="info-card-content">
                            <h4>24/7 Support</h4>
                            <p>Always available</p>
                        </div>
                    </div>

                    <div class="contact-info-card contact-info-card-3">
                        <div class="info-card-icon">📍</div>
                        <div class="info-card-content">
                            <h4>Location</h4>
                            <p>New York, USA</p>
                        </div>
                    </div>

                    <!-- Sparkles -->
                    <div class="contact-sparkle contact-sparkle-1"></div>
                    <div class="contact-sparkle contact-sparkle-2"></div>
                    <div class="contact-sparkle contact-sparkle-3"></div>
                    <div class="contact-sparkle contact-sparkle-4"></div>
                    <div class="contact-sparkle contact-sparkle-5"></div>
                </div>
            </div>
        </div>
    </div>
</div>