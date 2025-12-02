<?php
// api/remove_from_cart.php - Remove item from cart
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
    $order_item_id = intval($_POST['order_item_id'] ?? 0);
    
    if ($order_item_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid item']);
        exit;
    }
    
    // Get order ID before deleting
    $stmt = $db->prepare("SELECT order_id FROM order_items WHERE order_item_id = :id");
    $stmt->execute(['id' => $order_item_id]);
    $order_item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order_item) {
        echo json_encode(['success' => false, 'message' => 'Item not found']);
        exit;
    }
    
    $order_id = $order_item['order_id'];
    
    // Delete item
    $stmt = $db->prepare("DELETE FROM order_items WHERE order_item_id = :id");
    $stmt->execute(['id' => $order_item_id]);
    
    // Update order total
    $stmt = $db->prepare("SELECT COALESCE(SUM(quantity * price), 0) as total FROM order_items WHERE order_id = :order_id");
    $stmt->execute(['order_id' => $order_id]);
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $db->prepare("UPDATE orders SET total_amount = :total WHERE order_id = :order_id");
    $stmt->execute(['total' => $total, 'order_id' => $order_id]);
    
    // If no items left, delete the order
    if ($total == 0) {
        $stmt = $db->prepare("DELETE FROM orders WHERE order_id = :order_id");
        $stmt->execute(['order_id' => $order_id]);
    }
    
    echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
    
} catch (PDOException $e) {
    error_log('Remove from Cart Error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to remove item']);