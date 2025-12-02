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
    $employee_id = $_POST['employee_id'] ?? '';
    
    if (empty($employee_id)) {
        header('Location: ../index.php?page=admin&error=' . urlencode('Invalid rider ID'));
        exit;
    }
    
    $stmt = $db->prepare("DELETE FROM riders WHERE employee_id = :id");
    $stmt->execute(['id' => $employee_id]);
    
    header('Location: ../index.php?page=admin&success=' . urlencode('Rider deleted successfully'));
    exit;
    
} catch (PDOException $e) {
    error_log('Delete Rider Error: ' . $e->getMessage());
    header('Location: ../index.php?page=admin&error=' . urlencode('Failed to delete rider'));
    exit;
}
?>