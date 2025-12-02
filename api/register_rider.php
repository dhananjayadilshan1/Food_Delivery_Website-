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
    $first_name = trim($_POST['first_name'] ?? '');
    $middle_name = trim($_POST['middle_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $dob = $_POST['dob'] ?? null;
    $contact_no = trim($_POST['contact_no'] ?? '');
    $license_no = trim($_POST['license_no'] ?? '');
    $status = $_POST['status'] ?? 'active';
    
    if (empty($employee_id) || empty($first_name) || empty($last_name)) {
        header('Location: ../index.php?page=admin&error=' . urlencode('Required fields missing'));
        exit;
    }
    
    // Calculate age if DOB provided
    $age = null;
    if ($dob) {
        $birthDate = new DateTime($dob);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
    }
    
    $stmt = $db->prepare("
        INSERT INTO riders (employee_id, first_name, middle_name, last_name, dob, age, contact_no, license_no, status, created_at)
        VALUES (:employee_id, :first_name, :middle_name, :last_name, :dob, :age, :contact_no, :license_no, :status, NOW())
    ");
    
    $stmt->execute([
        'employee_id' => $employee_id,
        'first_name' => $first_name,
        'middle_name' => $middle_name ?: null,
        'last_name' => $last_name,
        'dob' => $dob ?: null,
        'age' => $age,
        'contact_no' => $contact_no ?: null,
        'license_no' => $license_no ?: null,
        'status' => $status
    ]);
    
    header('Location: ../index.php?page=admin&success=' . urlencode('Rider added successfully'));
    exit;
    
} catch (PDOException $e) {
    error_log('Register Rider Error: ' . $e->getMessage());
    header('Location: ../index.php?page=admin&error=' . urlencode('Failed to add rider'));
    exit;
}
?>