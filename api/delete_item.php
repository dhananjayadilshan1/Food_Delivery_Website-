<?php
// api/delete_item.php - Delete menu item
session_start();
require_once '../Database.php';

// Check admin authentication
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php?page=auth&error=' . urlencode('Unauthorized access'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $item_id = $_POST['item_id'] ?? '';
        
        if (empty($item_id)) {
            header('Location: ../index.php?page=admin&error=' . urlencode('Invalid item ID'));
            exit;
        }
        
        // Get item to delete image file
        $stmt = $db->prepare("SELECT item_image FROM items WHERE item_id = :id");
        $stmt->execute(['id' => $item_id]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Delete image file if exists
        if ($item && !empty($item['item_image']) && file_exists('../' . $item['item_image'])) {
            unlink('../' . $item['item_image']);
        }
        
        // Delete item from database
        $stmt = $db->prepare("DELETE FROM items WHERE item_id = :id");
        $stmt->execute(['id' => $item_id]);
        
        header('Location: ../index.php?page=admin&success=' . urlencode('Item deleted successfully'));
        exit;
        
    } catch (PDOException $e) {
        error_log('Delete Item Error: ' . $e->getMessage());
        header('Location: ../index.php?page=admin&error=' . urlencode('Failed to delete item'));
        exit;
    }
} else {
    header('Location: ../index.php?page=admin');
    exit;
}