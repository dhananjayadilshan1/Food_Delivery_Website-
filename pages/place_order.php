<?php

$database = new Database();
$db = $db ?? $database->getConnection();

$customer_id = $_SESSION['customer_id'] ?? null;
$current_order = null;
$cart_items = [];
$order_subtotal = 0;
$delivery_fee = 150;
$tax_rate = 0.05;

if (!$customer_id) {
    echo '<script>alert("Please login first!"); window.location.href="?page=auth";</script>';
    exit;
}

if ($customer_id && $db) {
    $stmt = $db->prepare("SELECT * FROM orders WHERE customer_id = :customer_id AND order_status = 'Pending' ORDER BY created_at DESC LIMIT 1");
    $stmt->execute(['customer_id' => $customer_id]);
    $current_order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($current_order) {
        $stmt = $db->prepare("SELECT oi.*, i.item_name, i.price as current_price, i.category_id FROM order_items oi JOIN items i ON oi.item_id = i.item_id WHERE oi.order_id = :order_id");
        $stmt->execute(['order_id' => $current_order['order_id']]);
        $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $order_subtotal = $current_order['total_amount'];
        $_SESSION['current_order_id'] = $current_order['order_id'];
    }
}

$tax_amount = $order_subtotal * $tax_rate;
$grand_total = $order_subtotal + $delivery_fee + $tax_amount;

$customer_info = null;
if ($customer_id && $db) {
    $stmt = $db->prepare("SELECT * FROM customers WHERE customer_id = :id");
    $stmt->execute(['id' => $customer_id]);
    $customer_info = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="checkout-container">
    <div class="checkout-header">
        <h1 class="checkout-title">🛒 Checkout</h1>
        <p class="checkout-subtitle">Complete your order in a few simple steps</p>
    </div>
    
    <?php if (empty($cart_items)): ?>
        <div class="step-content active">
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h2>Your Cart is Empty</h2>
                <p>Add some delicious items to your cart to continue</p>
                <a href="?page=items" class="btn-back-shopping">
                    <span>🍽️</span> Browse Menu
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="checkout-wrapper">
            <div class="checkout-form-section">
                <!-- Progress Steps -->
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    <div class="progress-steps">
                        <div class="progress-step active" data-step="1">
                            <div class="step-number">1</div>
                            <div class="step-label">Your Order</div>
                        </div>
                        <div class="progress-step" data-step="2">
                            <div class="step-number">2</div>
                            <div class="step-label">Delivery Address</div>
                        </div>
                        <div class="progress-step" data-step="3">
                            <div class="step-number">3</div>
                            <div class="step-label">Order Summary</div>
                        </div>
                        <div class="progress-step" data-step="4">
                            <div class="step-number">4</div>
                            <div class="step-label">Payment</div>
                        </div>
                    </div>
                </div>

                <form action="api/confirm_order.php" method="POST" id="checkoutForm">
                    <input type="hidden" name="order_id" value="<?php echo $current_order['order_id']; ?>">
                    <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                    <input type="hidden" name="total_amount" value="<?php echo $grand_total; ?>">

                    <!-- Step 1: Your Order -->
                    <div class="step-content active" id="step1">
                        <h2 class="step-title">
                            <span>🍽️</span> 
                            Your Order 
                            <span style="background: var(--accent); color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px; margin-left: 10px;">
                                <?php echo count($cart_items); ?> items
                            </span>
                        </h2>
                        
                        <div class="cart-items-list">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="cart-item-row">
                                    <div class="item-info">
                                        <div class="item-name"><?php echo htmlspecialchars($item['item_name']); ?></div>
                                        <div class="item-details">
                                            Quantity: <?php echo $item['quantity']; ?> × Rs. <?php echo number_format($item['price'], 2); ?>
                                        </div>
                                    </div>
                                    <div class="item-price">
                                        Rs. <?php echo number_format($item['quantity'] * $item['price'], 2); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="step-navigation">
                            <div></div>
                            <button type="button" class="btn-next" onclick="nextStep(2)">
                                <span>Continue to Address</span>
                                <span>→</span>
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Delivery Address -->
                    <div class="step-content" id="step2">
                        <h2 class="step-title">
                            <span>📍</span> Delivery Address
                        </h2>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Location No *</label>
                                <input type="text" name="location_no" 
                                       value="<?php echo htmlspecialchars($customer_info['location_no'] ?? ''); ?>" 
                                       placeholder="Enter location number" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Lane *</label>
                                <input type="text" name="lane" 
                                       value="<?php echo htmlspecialchars($customer_info['lane'] ?? ''); ?>" 
                                       placeholder="Enter lane" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Street *</label>
                                <input type="text" name="street" 
                                       value="<?php echo htmlspecialchars($customer_info['street'] ?? ''); ?>" 
                                       placeholder="Enter street" required>
                            </div>
                            
                            <div class="form-group">
                                <label>City *</label>
                                <input type="text" name="city" 
                                       value="<?php echo htmlspecialchars($customer_info['city'] ?? ''); ?>" 
                                       placeholder="Enter city" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Contact Number *</label>
                                <input type="tel" name="contact_no" 
                                       value="<?php echo htmlspecialchars($customer_info['contact_no'] ?? ''); ?>" 
                                       placeholder="Enter your contact number" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Delivery Instructions (Optional)</label>
                                <textarea name="delivery_notes" rows="3" 
                                          placeholder="E.g., Ring the doorbell, Leave at door, Call before delivery, etc."></textarea>
                            </div>
                        </div>
                        
                        <div class="step-navigation">
                            <button type="button" class="btn-prev" onclick="prevStep(1)">
                                <span>←</span>
                                <span>Back to Order</span>
                            </button>
                            <button type="button" class="btn-next" onclick="validateStep2()">
                                <span>Continue to Summary</span>
                                <span>→</span>
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Order Summary -->
                    <div class="step-content" id="step3">
                        <h2 class="step-title">
                            <span>💰</span> Order Summary
                        </h2>
                        
                        <div class="order-summary">
                            <div class="summary-row">
                                <span>Subtotal (<?php echo count($cart_items); ?> items)</span>
                                <span>Rs. <?php echo number_format($order_subtotal, 2); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Delivery Fee</span>
                                <span>Rs. <?php echo number_format($delivery_fee, 2); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Tax (5%)</span>
                                <span>Rs. <?php echo number_format($tax_amount, 2); ?></span>
                            </div>
                            <div class="summary-total">
                                <span>Total Amount</span>
                                <span style="color: var(--accent);">Rs. <?php echo number_format($grand_total, 2); ?></span>
                            </div>
                        </div>
                        
                        <div class="step-navigation">
                            <button type="button" class="btn-prev" onclick="prevStep(2)">
                                <span>←</span>
                                <span>Back to Address</span>
                            </button>
                            <button type="button" class="btn-next" onclick="nextStep(4)">
                                <span>Continue to Payment</span>
                                <span>→</span>
                            </button>
                        </div>
                    </div>

                    <!-- Step 4: Payment Method -->
                    <div class="step-content" id="step4">
                        <h2 class="step-title">
                            <span>💳</span> Payment Method
                        </h2>
                        
                        <div class="payment-methods">
                            <label class="payment-option selected">
                                <input type="radio" name="payment_method" value="Cash on Delivery" checked>
                                <div class="payment-icon">💵</div>
                                <div class="payment-label">Cash on Delivery</div>
                            </label>
                            
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="Online Payment">
                                <div class="payment-icon">💳</div>
                                <div class="payment-label">Card Payment</div>
                            </label>
                        </div>
                        
                        <div class="step-navigation">
                            <button type="button" class="btn-prev" onclick="prevStep(3)">
                                <span>←</span>
                                <span>Back to Summary</span>
                            </button>
                            <button type="submit" class="btn-place-order" id="placeOrderBtn">
                                <span>🛍️</span> 
                                Place Order - Rs. <?php echo number_format($grand_total, 2); ?>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="checkout-sidebar">
                <div class="sidebar-title">
                    <span>📦</span> Order Summary
                </div>
                
                <div class="sidebar-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="sidebar-item">
                            <div class="sidebar-item-name"><?php echo htmlspecialchars(substr($item['item_name'], 0, 15)); ?></div>
                            <div class="sidebar-item-qty">×<?php echo $item['quantity']; ?></div>
                            <div class="sidebar-item-price">Rs. <?php echo number_format($item['quantity'] * $item['price'], 2); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="sidebar-divider"></div>

                <div class="sidebar-summary-row">
                    <span>Subtotal</span>
                    <span>Rs. <?php echo number_format($order_subtotal, 2); ?></span>
                </div>
                
                <div class="sidebar-summary-row">
                    <span>Delivery</span>
                    <span>Rs. <?php echo number_format($delivery_fee, 2); ?></span>
                </div>
                
                <div class="sidebar-summary-row">
                    <span>Tax (5%)</span>
                    <span>Rs. <?php echo number_format($tax_amount, 2); ?></span>
                </div>

                <div class="sidebar-total">
                    <span>Total</span>
                    <span>Rs. <?php echo number_format($grand_total, 2); ?></span>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>