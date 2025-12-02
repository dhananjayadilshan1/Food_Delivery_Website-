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
    $order_id = $_GET['order_id'] ?? '';
    
    if (empty($order_id)) {
        echo json_encode(['success' => false, 'message' => 'Order ID required']);
        exit;
    }
    
    // Get order details
    $stmt = $db->prepare("
        SELECT o.*, 
               c.full_name as customer_name, c.contact_no as customer_contact,
               c.location_no, c.lane, c.street, c.city,
               CONCAT(r.first_name, ' ', r.last_name) as rider_name,
               r.contact_no as rider_contact,
               v.vehicle_no, v.vehicle_type
        FROM orders o
        LEFT JOIN customers c ON o.customer_id = c.customer_id
        LEFT JOIN riders r ON o.employee_id = r.employee_id
        LEFT JOIN vehicles v ON r.employee_id = v.assigned_rider
        WHERE o.order_id = :order_id
    ");
    $stmt->execute(['order_id' => $order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }
    
    // Get order items
    $stmt = $db->prepare("
        SELECT oi.*, i.item_name, c.category_name
        FROM order_items oi
        JOIN items i ON oi.item_id = i.item_id
        LEFT JOIN categories c ON i.category_id = c.category_id
        WHERE oi.order_id = :order_id
    ");
    $stmt->execute(['order_id' => $order_id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get available riders for assignment
    $stmt = $db->query("
        SELECT r.employee_id, r.first_name, r.last_name, r.contact_no,
               v.vehicle_no, v.vehicle_type
        FROM riders r
        LEFT JOIN vehicles v ON r.employee_id = v.assigned_rider
        WHERE r.status = 'active'
        ORDER BY r.first_name
    ");
    $availableRiders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'order' => $order,
        'items' => $items,
        'availableRiders' => $availableRiders
    ]);
    
} catch (PDOException $e) {
    error_log('Get Order Details Error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to get order details']);
}
?>