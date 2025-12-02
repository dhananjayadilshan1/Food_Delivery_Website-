<?php
session_start();
require_once '../Database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$database = new Database();
$db = $database->getConnection();

try {
    $order_id = $_POST['order_id'] ?? '';
    $order_status = $_POST['order_status'] ?? '';
    
    if (empty($order_id) || empty($order_status)) {
        echo json_encode(['success' => false, 'message' => 'Order ID and status required']);
        exit;
    }
    
    $stmt = $db->prepare("UPDATE orders SET order_status = :status WHERE order_id = :order_id");
    $stmt->execute([
        'status' => $order_status,
        'order_id' => $order_id
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Order status updated successfully']);
    
} catch (PDOException $e) {
    error_log('Update Order Status Error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to update status']);
}
?>