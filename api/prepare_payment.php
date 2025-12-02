<?php
// api/prepare_payment.php - Prepare payment session
session_start();
require_once '../Database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

try {
    $order_id = $_POST['order_id'] ?? '';
    $total_amount = floatval($_POST['total_amount'] ?? 0);
    
    if (empty($order_id) || $total_amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid order details']);
        exit;
    }
    
    // Store in session for payment page
    $_SESSION['payment_order_id'] = $order_id;
    $_SESSION['payment_amount'] = $total_amount;
    
    echo json_encode(['success' => true, 'message' => 'Payment session prepared']);
    
} catch (Exception $e) {
    error_log('Prepare Payment Error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to prepare payment']);
}