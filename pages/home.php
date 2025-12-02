<?php



$featured_categories = [];
if ($db) {
    $stmt = $db->query("
        SELECT c.*, COUNT(i.item_id) as item_count
        FROM categories c
        LEFT JOIN items i ON c.category_id = i.category_id AND i.status = 'active'
        GROUP BY c.category_id
        ORDER BY item_count DESC
        LIMIT 6
    ");
    $featured_categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fetch featured items
$featured_items = [];
if ($db) {
    $stmt = $db->query("
        SELECT i.*, c.category_name
        FROM items i
        LEFT JOIN categories c ON i.category_id = c.category_id
        WHERE i.status = 'active'
        ORDER BY i.created_at DESC
        LIMIT 6
    ");
    $featured_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get statistics
$stats = ['total_items' => 0, 'total_orders' => 0];
if ($db) {
    $stmt = $db->query("SELECT COUNT(*) as count FROM items WHERE status = 'active'");
    $stats['total_items'] = $stmt->fetch()['count'];

    $stmt = $db->query("SELECT COUNT(*) as count FROM orders");
    $stats['total_orders'] = $stmt->fetch()['count'];
}
?>

<div class="modern-home">
    <div class="hero-wrapper">
        <div class="hero-content">
            <div class="hero-left">
                <h1 class="hero-title">
                    Order Your<br>
                    <span class="highlight">Favourite Food</span><br>
                    Easily
                </h1>
                <p class="hero-subtitle">
                    We deliver 100% organic and fresh food. You can order right now and get it delivered to your doorstep in minutes!
                </p>
                <div class="hero-cta-group">
                    <a href="?page=items" class="btn-primary-hero">
                        <span>Explore Menu</span>
                        <span>→</span>
                    </a>
                    <?php if (!isset($_SESSION['customer_id'])): ?>
                    <a href="?page=auth" class="btn-secondary-hero">
                        <span>Get Started</span>
                    </a>
                    <?php endif; ?>
                </div>
                <div class="hero-features">
                    <div class="feature-item">
                        <div class="feature-icon">📋</div>
                        <div class="feature-text">
                            <div class="feature-title">Easy Selection</div>
                            <div class="feature-subtitle">Browse & order</div>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">🚚</div>
                        <div class="feature-text">
                            <div class="feature-title">Fast Delivery</div>
                            <div class="feature-subtitle">Within 1-2 hours</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-right">
                <div class="hero-image-container">
                    <div class="hero-circle hero-circle-1"></div>
                    <div class="hero-circle hero-circle-2"></div>
                    <div class="hero-circle hero-circle-3"></div>

                    <div class="hero-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&h=600&fit=crop" alt="Delicious Food" class="hero-image">
                    </div>

                    <div class="floating-card floating-card-1">
                        <div class="card-icon">⚡</div>
                        <div class="card-content">
                            <h4>Fast Delivery</h4>
                            <p>In 30-60 minutes</p>
                        </div>
                    </div>

                    <div class="floating-card floating-card-2">
                        <div class="card-icon">⭐</div>
                        <div class="card-content">
                            <h4><?php echo number_format($stats['total_orders']); ?>+ Orders</h4>
                            <p>Happy Customers</p>
                        </div>
                    </div>

                    <div class="sparkle sparkle-1"></div>
                    <div class="sparkle sparkle-2"></div>
                    <div class="sparkle sparkle-3"></div>
                    <div class="sparkle sparkle-4"></div>
                    <div class="sparkle sparkle-5"></div>
                </div>
            </div>
        </div>
    </div>
</div>