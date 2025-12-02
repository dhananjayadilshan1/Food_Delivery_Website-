<?php
// api/add_to_cart.php - Add items to cart dynamically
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
    $item_id = $_POST['item_id'] ?? '';
    $quantity = intval($_POST['quantity'] ?? 1);
    
    if (empty($item_id) || $quantity < 1) {
        echo json_encode(['success' => false, 'message' => 'Invalid item or quantity']);
        exit;
    }
    
    // Get item details
    $stmt = $db->prepare("SELECT * FROM items WHERE item_id = :item_id AND status = 'active'");
    $stmt->execute(['item_id' => $item_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$item) {
        echo json_encode(['success' => false, 'message' => 'Item not found or unavailable']);
        exit;
    }
    
    // Check if customer has a pending order
    $stmt = $db->prepare("
        SELECT * FROM orders 
        WHERE customer_id = :customer_id 
        AND order_status = 'Pending' 
        ORDER BY created_at DESC 
        LIMIT 1
    ");
    $stmt->execute(['customer_id' => $customer_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Create new order if doesn't exist
    if (!$order) {
        $order_id = $database->generateID('ORD');
        $stmt = $db->prepare("
            INSERT INTO orders (order_id, customer_id, total_amount, order_status, created_at)
            VALUES (:order_id, :customer_id, 0, 'Pending', NOW())
        ");
        $stmt->execute([
            'order_id' => $order_id,
            'customer_id' => $customer_id
        ]);
    } else {
        $order_id = $order['order_id'];
    }
    
    // Check if item already in cart
    $stmt = $db->prepare("
        SELECT * FROM order_items 
        WHERE order_id = :order_id AND item_id = :item_id
    ");
    $stmt->execute([
        'order_id' => $order_id,
        'item_id' => $item_id
    ]);
    $existing_item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($existing_item) {
        // Update quantity
        $new_quantity = $existing_item['quantity'] + $quantity;
        $stmt = $db->prepare("
            UPDATE order_items 
            SET quantity = :quantity 
            WHERE order_item_id = :id
        ");
        $stmt->execute([
            'quantity' => $new_quantity,
            'id' => $existing_item['order_item_id']
        ]);
    } else {
        // Add new item
        $stmt = $db->prepare("
            INSERT INTO order_items (order_id, item_id, quantity, price, created_at)
            VALUES (:order_id, :item_id, :quantity, :price, NOW())
        ");
        $stmt->execute([
            'order_id' => $order_id,
            'item_id' => $item_id,
            'quantity' => $quantity,
            'price' => $item['price']
        ]);
    }
    
    // Update order total
    $stmt = $db->prepare("
        SELECT SUM(quantity * price) as total 
        FROM order_items 
        WHERE order_id = :order_id
    ");
    $stmt->execute(['order_id' => $order_id]);
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $db->prepare("
        UPDATE orders 
        SET total_amount = :total 
        WHERE order_id = :order_id
    ");
    $stmt->execute([
        'total' => $total,
        'order_id' => $order_id
    ]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Item added to cart',
        'order_id' => $order_id
    ]);
    
} catch (PDOException $e) {
    error_log('Add to Cart Error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to add item to cart']);
}