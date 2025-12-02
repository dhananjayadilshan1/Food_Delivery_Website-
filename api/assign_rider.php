<?php
// api/assign_rider.php - Updated with status management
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
    $rider_id = $_POST['rider_id'] ?? '';
    $order_status = $_POST['order_status'] ?? '';
    
    if (empty($order_id)) {
        echo json_encode(['success' => false, 'message' => 'Order ID required']);
        exit;
    }
    
    // Update order with rider and status
    if (!empty($rider_id) && !empty($order_status)) {
        $stmt = $db->prepare("
            UPDATE orders 
            SET employee_id = :rider_id, order_status = :order_status 
            WHERE order_id = :order_id
        ");
        $stmt->execute([
            'rider_id' => $rider_id,
            'order_status' => $order_status,
            'order_id' => $order_id
        ]);
    } elseif (!empty($rider_id)) {
        // Only update rider
        $stmt = $db->prepare("UPDATE orders SET employee_id = :rider_id WHERE order_id = :order_id");
        $stmt->execute([
            'rider_id' => $rider_id,
            'order_id' => $order_id
        ]);
    } elseif (!empty($order_status)) {
        // Only update status
        $stmt = $db->prepare("UPDATE orders SET order_status = :order_status WHERE order_id = :order_id");
        $stmt->execute([
            'order_status' => $order_status,
            'order_id' => $order_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Either rider or status must be provided']);
        exit;
    }
    
    echo json_encode(['success' => true, 'message' => 'Order updated successfully']);
    
} catch (PDOException $e) {
    error_log('Assign Rider Error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to update order: ' . $e->getMessage()]);
}
?>