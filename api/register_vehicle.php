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
    $vehicle_no = trim($_POST['vehicle_no'] ?? '');
    $vehicle_type = trim($_POST['vehicle_type'] ?? '');
    $assigned_rider = trim($_POST['assigned_rider'] ?? '');
    $status = $_POST['status'] ?? 'active';
    
    if (empty($vehicle_id) || empty($vehicle_no) || empty($vehicle_type)) {
        header('Location: ../index.php?page=admin&error=' . urlencode('Required fields missing'));
        exit;
    }
    
    $stmt = $db->prepare("
        INSERT INTO vehicles (vehicle_id, vehicle_no, vehicle_type, assigned_rider, status, created_at)
        VALUES (:vehicle_id, :vehicle_no, :vehicle_type, :assigned_rider, :status, NOW())
    ");
    
    $stmt->execute([
        'vehicle_id' => $vehicle_id,
        'vehicle_no' => $vehicle_no,
        'vehicle_type' => $vehicle_type,
        'assigned_rider' => $assigned_rider ?: null,
        'status' => $status
    ]);
    
    header('Location: ../index.php?page=admin&success=' . urlencode('Vehicle added successfully'));
    exit;
    
} catch (PDOException $e) {
    error_log('Register Vehicle Error: ' . $e->getMessage());
    header('Location: ../index.php?page=admin&error=' . urlencode('Failed to add vehicle'));
    exit;
}
?>