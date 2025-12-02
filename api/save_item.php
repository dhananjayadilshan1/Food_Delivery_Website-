<?php
// api/save_item.php - Handle item creation/update with image upload
session_start();
require_once '../Database.php';

header('Content-Type: application/json');

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$database = new Database();
$db = $database->getConnection();

try {
    $action = $_POST['action'] ?? 'add';
    $item_id = $_POST['item_id'] ?? '';
    $item_name = trim($_POST['item_name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $category_id = intval($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'active';
    
    // Validate required fields
    if (empty($item_name) || $price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Item name and valid price are required']);
        exit;
    }
    
    // Handle image upload
    $image_path = null;
    if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/items/';
        
        // Create directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_ext = strtolower(pathinfo($_FILES['item_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array($file_ext, $allowed_extensions)) {
            echo json_encode(['success' => false, 'message' => 'Invalid image format. Allowed: JPG, PNG, GIF, WEBP']);
            exit;
        }
        
        // Check file size (max 5MB)
        if ($_FILES['item_image']['size'] > 5 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'Image too large. Maximum size: 5MB']);
            exit;
        }
        
        // Generate unique filename
        $new_filename = 'item_' . time() . '_' . uniqid() . '.' . $file_ext;
        $target_file = $upload_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['item_image']['tmp_name'], $target_file)) {
            $image_path = 'uploads/items/' . $new_filename;
            
            // Delete old image if updating
            if ($action === 'edit' && !empty($item_id)) {
                $stmt = $db->prepare("SELECT item_image FROM items WHERE item_id = :id");
                $stmt->execute(['id' => $item_id]);
                $old_item = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($old_item && !empty($old_item['item_image']) && file_exists('../' . $old_item['item_image'])) {
                    unlink('../' . $old_item['item_image']);
                }
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
            exit;
        }
    }
    
    if ($action === 'add') {
        // Generate new item ID
        if (empty($item_id)) {
            $item_id = $database->generateID('ITM');
        }
        
        // Insert new item
        $sql = "INSERT INTO items (item_id, item_name, price, category_id, description, item_image, status, created_at) 
                VALUES (:item_id, :item_name, :price, :category_id, :description, :item_image, :status, NOW())";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            'item_id' => $item_id,
            'item_name' => $item_name,
            'price' => $price,
            'category_id' => $category_id > 0 ? $category_id : null,
            'description' => $description,
            'item_image' => $image_path,
            'status' => $status
        ]);
        
        header('Location: ../index.php?page=admin&section=items&success=Item added successfully');
        
    } elseif ($action === 'edit') {
        // Update existing item
        if ($image_path) {
            $sql = "UPDATE items 
                    SET item_name = :item_name, 
                        price = :price, 
                        category_id = :category_id, 
                        description = :description, 
                        item_image = :item_image,
                        status = :status 
                    WHERE item_id = :item_id";
            
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'item_id' => $item_id,
                'item_name' => $item_name,
                'price' => $price,
                'category_id' => $category_id > 0 ? $category_id : null,
                'description' => $description,
                'item_image' => $image_path,
                'status' => $status
            ]);
        } else {
            $sql = "UPDATE items 
                    SET item_name = :item_name, 
                        price = :price, 
                        category_id = :category_id, 
                        description = :description,
                        status = :status 
                    WHERE item_id = :item_id";
            
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'item_id' => $item_id,
                'item_name' => $item_name,
                'price' => $price,
                'category_id' => $category_id > 0 ? $category_id : null,
                'description' => $description,
                'status' => $status
            ]);
        }
        
        header('Location: ../index.php?page=admin&section=items&success=Item updated successfully');
    }
    
} catch (Exception $e) {
    error_log('Save Item Error: ' . $e->getMessage());
    header('Location: ../index.php?page=admin&section=items&error=' . urlencode($e->getMessage()));
}