<?php

$order_id = $_SESSION['payment_order_id'] ?? ($_GET['order_id'] ?? null);
$amount = $_SESSION['payment_amount'] ?? 0;
$customer_id = $_SESSION['customer_id'] ?? null;

if ($order_id && $db) {
    $stmt = $db->prepare("SELECT * FROM orders WHERE order_id = :order_id");
    $stmt->execute(['order_id' => $order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($order) {
        $amount = $order['total_amount'];
        $customer_id = $order['customer_id'];
    }
}
?>

<div class="payment-container">
    <div class="payment-header">
        <h1 class="payment-title">💳 Secure Payment</h1>
        <p class="payment-subtitle">Complete your payment securely</p>
    </div>
    
    <div class="payment-grid">
        <div class="order-summary-column">
            <h2 class="summary-title">📋 Order Summary</h2>
            
            <div class="order-info-box">
                <div class="order-info-row">
                    <span class="order-info-label">Order ID:</span>
                    <span class="order-info-value"><?php echo htmlspecialchars($order_id ?? 'N/A'); ?></span>
                </div>
                <div class="order-info-row">
                    <span class="order-info-label">Customer ID:</span>
                    <span class="order-info-value"><?php echo htmlspecialchars($customer_id ?? 'N/A'); ?></span>
                </div>
                <div class="order-info-row">
                    <span class="order-info-label">Date:</span>
                    <span class="order-info-value"><?php echo date('F d, Y'); ?></span>
                </div>
                <div class="order-info-row">
                    <span class="order-info-label">Time:</span>
                    <span class="order-info-value"><?php echo date('h:i A'); ?></span>
                </div>
            </div>
            
            <div class="amount-display">
                <div class="amount-label">Total Amount to Pay</div>
                <div class="amount-value">Rs. <?php echo number_format($amount, 2); ?></div>
            </div>
            
            <div class="security-info">
                🔒 <strong>Secure Payment:</strong> Your payment information is encrypted and secure. We never store your full card details.
            </div>
        </div>
        
        <div class="payment-form-column">
            <h2 class="form-section-title">💳 Payment Information</h2>
            
            <form action="api/process_payment.php" method="POST" id="paymentForm">
                <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id ?? ''); ?>">
                <input type="hidden" name="customer_id" value="<?php echo htmlspecialchars($customer_id ?? ''); ?>">
                <input type="hidden" name="amount" value="<?php echo htmlspecialchars($amount ?? 0); ?>">
                
                <label class="card-selection-label">Select Card Type *</label>
                <div class="card-options">
                    <label class="card-option">
                        <input type="radio" name="card_type" value="amex" id="amex">
                        <div class="card-visual card-amex">AMERICAN<br>EXPRESS</div>
                    </label>
                    
                    <label class="card-option">
                        <input type="radio" name="card_type" value="mastercard" id="mastercard">
                        <div class="card-visual card-mastercard">
                            <div style="width: 18px; height: 18px; background: #eb001b; border-radius: 50%; position: absolute; left: 18px;"></div>
                            <div style="width: 18px; height: 18px; background: #ff5f00; border-radius: 50%; position: absolute; left: 25px; opacity: 0.8;"></div>
                            <div style="width: 18px; height: 18px; background: #f79e1b; border-radius: 50%; position: absolute; left: 32px;"></div>
                        </div>
                    </label>
                    
                    <label class="card-option">
                        <input type="radio" name="card_type" value="visa" id="visa" checked>
                        <div class="card-visual card-visa"><span>VISA</span></div>
                    </label>
                    
                    <label class="card-option">
                        <input type="radio" name="card_type" value="discover" id="discover">
                        <div class="card-visual card-discover" style="background: linear-gradient(135deg, white 0%, white 50%, #ff6000 50%, #ff6000 100%); position: relative;">
                            <span style="color: #000; font-weight: bold; font-size: 8px; position: absolute; top: 5px; left: 5px;">DISCOVER</span>
                        </div>
                    </label>
                </div>
                
                <div class="payment-form">
                    <div class="form-row">
                        <div class="form-group form-group-full">
                            <label>Card Number *</label>
                            <input type="text" name="card_number" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Cardholder Name *</label>
                            <input type="text" name="cardholder_name" placeholder="Name on Card" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Expiry Date *</label>
                            <input type="text" name="expiry_date" id="expiryDate" placeholder="MM/YY" maxlength="5" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>CVV / Security Code *</label>
                            <input type="password" name="cvv" id="cvv" placeholder="123" maxlength="4" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Billing ZIP Code</label>
                            <input type="text" name="zip_code" placeholder="Optional" maxlength="10">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit-payment">
                        💳 Pay Rs. <?php echo number_format($amount, 2); ?>
                    </button>
                    
                    <button type="button" class="btn-cancel" onclick="window.location.href='?page=place_order'">
                        Cancel Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>