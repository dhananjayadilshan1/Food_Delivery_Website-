<?php
// api/confirm_order.php - Confirm and place order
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
    $payment_method = $_POST['payment_method'] ?? 'Cash on Delivery';
    
    // Update customer address if provided
    if (!empty($_POST['location_no']) || !empty($_POST['street'])) {
        $stmt = $db->prepare("
            UPDATE customers 
            SET location_no = :location_no, 
                lane = :lane, 
                street = :street, 
                city = :city,
                contact_no = :contact_no
            WHERE customer_id = :customer_id
        ");
        $stmt->execute([
            'location_no' => $_POST['location_no'] ?? null,
            'lane' => $_POST['lane'] ?? null,
            'street' => $_POST['street'] ?? null,
            'city' => $_POST['city'] ?? null,
            'contact_no' => $_POST['contact_no'] ?? null,
            'customer_id' => $customer_id
        ]);
    }
    
    // Update order with payment method and status
    $stmt = $db->prepare("
        UPDATE orders 
        SET payment_method = :payment_method, 
            order_status = 'Confirmed'
        WHERE order_id = :order_id AND customer_id = :customer_id
    ");
    $stmt->execute([
        'payment_method' => $payment_method,
        'order_id' => $order_id,
        'customer_id' => $customer_id
    ]);
    
    // If payment method is online, redirect to payment page
    if ($payment_method === 'Online Payment') {
        $_SESSION['payment_order_id'] = $order_id;
        $_SESSION['payment_amount'] = $_POST['total_amount'] ?? 0;
        header('Location: ../index.php?page=payments');
        exit;
    }
    
    // For Cash on Delivery, go to order confirmation
    header('Location: ../index.php?page=order_details&success=' . urlencode('Order placed successfully! Order ID: ' . $order_id));
    exit;
    
} catch (PDOException $e) {
    error_log('Confirm Order Error: ' . $e->getMessage());
    header('Location: ../index.php?page=place_order&error=' . urlencode('Failed to place order'));
    exit;
}