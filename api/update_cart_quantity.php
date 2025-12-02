<?php
// api/update_cart_quantity.php - Update cart item quantity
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
    $change = intval($_POST['change'] ?? 0);
    
    if ($order_item_id <= 0 || $change == 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
        exit;
    }
    
    // Get current quantity and order ID
    $stmt = $db->prepare("SELECT quantity, order_id FROM order_items WHERE order_item_id = :id");
    $stmt->execute(['id' => $order_item_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$item) {
        echo json_encode(['success' => false, 'message' => 'Item not found']);
        exit;
    }
    
    $new_quantity = $item['quantity'] + $change;
    
    if ($new_quantity < 1) {
        echo json_encode(['success' => false, 'message' => 'Quantity cannot be less than 1']);
        exit;
    }
    
    // Update quantity
    $stmt = $db->prepare("UPDATE order_items SET quantity = :quantity WHERE order_item_id = :id");
    $stmt->execute(['quantity' => $new_quantity, 'id' => $order_item_id]);
    
    // Update order total
    $stmt = $db->prepare("SELECT COALESCE(SUM(quantity * price), 0) as total FROM order_items WHERE order_id = :order_id");
    $stmt->execute(['order_id' => $item['order_id']]);
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $db->prepare("UPDATE orders SET total_amount = :total WHERE order_id = :order_id");
    $stmt->execute(['total' => $total, 'order_id' => $item['order_id']]);
    
    echo json_encode(['success' => true, 'message' => 'Quantity updated', 'new_quantity' => $new_quantity]);
    
} catch (PDOException $e) {
    error_log('Update Quantity Error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to update quantity']);
}