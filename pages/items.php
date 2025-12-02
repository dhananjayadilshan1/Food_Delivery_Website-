<?php



$items = [];
if ($db) {
    $stmt = $db->query("
        SELECT i.*, c.category_name 
        FROM items i 
        LEFT JOIN categories c ON i.category_id = c.category_id 
        WHERE i.status = 'active' 
        ORDER BY i.item_name
    ");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


$categories = [];
if ($db) {
    $stmt = $db->query("SELECT * FROM categories ORDER BY category_name");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


$current_order = null;
$cart_items = [];
$cart_total = 0;

if (isset($_SESSION['customer_id']) && $db) {
    $stmt = $db->prepare("
        SELECT * FROM orders 
        WHERE customer_id = :customer_id 
        AND order_status = 'Pending' 
        ORDER BY created_at DESC 
        LIMIT 1
    ");
    $stmt->execute(['customer_id' => $_SESSION['customer_id']]);
    $current_order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($current_order) {
        $stmt = $db->prepare("
            SELECT oi.*, i.item_name, i.price as current_price 
            FROM order_items oi
            JOIN items i ON oi.item_id = i.item_id
            WHERE oi.order_id = :order_id
        ");
        $stmt->execute(['order_id' => $current_order['order_id']]);
        $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $cart_total = $current_order['total_amount'];
    }
}

$cart_count = count($cart_items);
?>

<div class="items-page">
    <div class="items-layout">
        <div class="items-container">
            
            <div class="filter-section">
                <div class="filter-row">
                    <div class="filter-group">
                        <label class="filter-label" for="categoryFilter">Category</label>
                        <select id="categoryFilter" class="filter-select" onchange="filterItems()">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['category_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label class="filter-label" for="priceFilter">Price Range</label>
                        <select id="priceFilter" class="filter-select" onchange="filterItems()">
                            <option value="">All Prices</option>
                            <option value="0-500">Under Rs. 500</option>
                            <option value="500-1000">Rs. 500 - 1000</option>
                            <option value="1000-2000">Rs. 1000 - 2000</option>
                            <option value="2000+">Over Rs. 2000</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label class="filter-label" for="sortSelect">Sort By</label>
                        <select id="sortSelect" class="filter-select" onchange="sortItems()">
                            <option value="">Default</option>
                            <option value="price-low">Price: Low to High</option>
                            <option value="price-high">Price: High to Low</option>
                            <option value="name">Name: A to Z</option>
                        </select>
                    </div>
                    <button class="filter-btn" onclick="clearFilters()">
                        <span>🔄</span> Clear Filters
                    </button>
                </div>
            </div>
         
            
            <div class="food-grid-container">
                <div class="food-grid" id="foodGrid">
                    <?php if (empty($items)): ?>
                        <div style="grid-column: 1/-1; text-align: center; padding: 80px; color: var(--text-light);">
                            <div style="font-size: 64px; margin-bottom: 20px;">🍽️</div>
                            <h3 style="color: var(--text-primary); margin-bottom: 10px;">No items available</h3>
                            <p>Check back later for delicious food!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($items as $item): ?>
                            <div class="food-card" data-id="<?php echo $item['item_id']; ?>" data-price="<?php echo $item['price']; ?>" data-category="<?php echo $item['category_id'] ?? ''; ?>" data-name="<?php echo htmlspecialchars($item['item_name']); ?>">
                                <div class="food-card-header">
                                    <?php if (!empty($item['item_image']) && file_exists($item['item_image'])): ?>
                                        <img src="<?php echo htmlspecialchars($item['item_image']); ?>" alt="<?php echo htmlspecialchars($item['item_name']); ?>" class="food-image">
                                    <?php else: ?>
                                        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&h=300&fit=crop" alt="<?php echo htmlspecialchars($item['item_name']); ?>" class="food-image">
                                    <?php endif; ?>
                                    <div class="card-badges">
                                        <?php if ($item['price'] > 800): ?>
                                            <span class="badge badge-popular">Popular</span>
                                        <?php endif; ?>
                                        <?php if (strtotime($item['created_at']) > strtotime('-7 days')): ?>
                                            <span class="badge badge-new">New</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="food-content">
                                    <h3 class="food-name"><?php echo htmlspecialchars($item['item_name']); ?></h3>
                                    <div class="food-category">🏷️ <?php echo htmlspecialchars($item['category_name'] ?? 'General'); ?></div>
                                    <p class="food-description"><?php echo htmlspecialchars($item['description'] ?? 'Delicious food!'); ?></p>
                                    <div class="food-footer">
                                        <span class="current-price">Rs. <?php echo number_format($item['price'], 2); ?></span>
                                        <button class="add-to-cart-btn" onclick="addToCart('<?php echo $item['item_id']; ?>', '<?php echo htmlspecialchars($item['item_name']); ?>', <?php echo $item['price']; ?>)">
                                            <span>🛒</span> Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="cart-sidebar" id="cartSidebar">
            <div class="cart-header">
                <span>🛒 My Cart</span>
                <span class="cart-count" id="cartCount"><?php echo $cart_count; ?></span>
            </div>
            
            <div id="cartContent">
                <?php if ($cart_count == 0): ?>
                    <div class="cart-empty" id="emptyCartMessage">
                        <div class="cart-empty-icon">🛒</div>
                        <p>Your cart is empty</p>
                        <p style="font-size: 13px; margin-top: 10px;">Add some delicious items to get started!</p>
                    </div>
                <?php else: ?>
                    <div class="cart-items" id="cartItems">
                        <?php foreach ($cart_items as $cart_item): ?>
                            <div class="cart-item" data-order-item-id="<?php echo $cart_item['order_item_id']; ?>">
                                <div class="cart-item-header">
                                    <div class="cart-item-name"><?php echo htmlspecialchars($cart_item['item_name']); ?></div>
                                    <button class="remove-item-btn" onclick="removeFromCart(<?php echo $cart_item['order_item_id']; ?>)">×</button>
                                </div>
                                <div class="cart-item-details">
                                    <div class="quantity-controls">
                                        <button class="qty-btn" onclick="updateQuantity(<?php echo $cart_item['order_item_id']; ?>, -1)">-</button>
                                        <span class="qty-display" data-item-id="<?php echo $cart_item['order_item_id']; ?>"><?php echo $cart_item['quantity']; ?></span>
                                        <button class="qty-btn" onclick="updateQuantity(<?php echo $cart_item['order_item_id']; ?>, 1)">+</button>
                                    </div>
                                    <span class="item-price" data-price="<?php echo $cart_item['price']; ?>" data-item-id="<?php echo $cart_item['order_item_id']; ?>">Rs. <?php echo number_format($cart_item['price'] * $cart_item['quantity'], 2); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="cart-summary">
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span id="subtotal">Rs. <?php echo number_format($cart_total, 2); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Delivery Fee:</span>
                            <span id="deliveryFee">Rs. 150.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Tax (5%):</span>
                            <span id="tax">Rs. <?php echo number_format($cart_total * 0.05, 2); ?></span>
                        </div>
                        <div class="summary-total">
                            <span>Total:</span>
                            <span id="total">Rs. <?php echo number_format($cart_total + 150 + ($cart_total * 0.05), 2); ?></span>
                        </div>
                    </div>
                    
                    <button class="checkout-btn" onclick="proceedToCheckout()">
                        <span>💳</span> Proceed to Checkout
                    </button>
                    <button class="clear-cart-btn" onclick="clearCart()">
                        <span>🗑️</span> Clear Cart
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>