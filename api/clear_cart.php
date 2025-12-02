<?php
// api/clear_cart.php - Clear entire cart
session_start();
require_once '../Database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$database = new Database();
$db = $database->getConnection();

try {
    $customer_id = $_SESSION['customer_id'];
    
    // Get pending order
    $stmt = $db->prepare("SELECT order_id FROM orders WHERE customer_id = :customer_id AND order_status = 'Pending' LIMIT 1");
    $stmt->execute(['customer_id' => $customer_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($order) {
        // Delete all order items
        $stmt = $db->prepare("DELETE FROM order_items WHERE order_id = :order_id");
        $stmt->execute(['order_id' => $order['order_id']]);
        
        // Delete the order
        $stmt = $db->prepare("DELETE FROM orders WHERE order_id = :order_id");
        $stmt->execute(['order_id' => $order['order_id']]);
    }
    
    echo json_encode(['success' => true, 'message' => 'Cart cleared successfully']);
    
} catch (PDOException $e) {
    error_log('Clear Cart Error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to clear cart']);
}