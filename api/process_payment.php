<?php
// api/process_payment.php - Process card payment
session_start();
require_once '../Database.php';

if (!isset($_SESSION['customer_id'])) {
    header('Location: ../index.php?page=auth&error=' . urlencode('Please login first'));
    exit;
}

$database = new Database();
$db = $database->getConnection();

try {
    $order_id = $_POST['order_id'] ?? '';
    $customer_id = $_POST['customer_id'] ?? '';
    $amount = floatval($_POST['amount'] ?? 0);
    $card_type = $_POST['card_type'] ?? 'visa';
    
    // Validate payment details
    $card_number = $_POST['card_number'] ?? '';
    $cardholder_name = $_POST['cardholder_name'] ?? '';
    $expiry_date = $_POST['expiry_date'] ?? '';
    $cvv = $_POST['cvv'] ?? '';
    
    if (empty($card_number) || empty($cardholder_name) || empty($expiry_date) || empty($cvv)) {
        header('Location: ../index.php?page=payments&error=' . urlencode('Please fill in all payment details'));
        exit;
    }
    
    // Insert payment record
    $stmt = $db->prepare("
        INSERT INTO payments (order_id, customer_id, amount, card_type, payment_status, created_at)
        VALUES (:order_id, :customer_id, :amount, :card_type, 'completed', NOW())
    ");
    $stmt->execute([
        'order_id' => $order_id,
        'customer_id' => $customer_id,
        'amount' => $amount,
        'card_type' => $card_type
    ]);
    
    // Update order status
    $stmt = $db->prepare("UPDATE orders SET order_status = 'Confirmed', payment_method = 'Online Payment' WHERE order_id = :order_id");
    $stmt->execute(['order_id' => $order_id]);
    
    // Clear payment session
    unset($_SESSION['payment_order_id']);
    unset($_SESSION['payment_amount']);
    
    header('Location: ../index.php?page=order_details&success=' . urlencode('Payment successful! Order ID: ' . $order_id));
    exit;
    
} catch (PDOException $e) {
    error_log('Process Payment Error: ' . $e->getMessage());
    header('Location: ../index.php?page=payments&error=' . urlencode('Payment processing failed'));
    exit;
}