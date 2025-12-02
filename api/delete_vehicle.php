<?php
session_start();
require_once '../Database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php?page=auth');
    exit;
}

$database = new Database();
$db = $database->getConnection();

try {
    $vehicle_id = $_POST['vehicle_id'] ?? '';
    
    if (empty($vehicle_id)) {
        header('Location: ../index.php?page=admin&error=' . urlencode('Invalid vehicle ID'));
        exit;
    }
    
    $stmt = $db->prepare("DELETE FROM vehicles WHERE vehicle_id = :id");
    $stmt->execute(['id' => $vehicle_id]);
    
    header('Location: ../index.php?page=admin&success=' . urlencode('Vehicle deleted successfully'));
    exit;
    
} catch (PDOException $e) {
    error_log('Delete Vehicle Error: ' . $e->getMessage());
    header('Location: ../index.php?page=admin&error=' . urlencode('Failed to delete vehicle'));
    exit;
}
?>