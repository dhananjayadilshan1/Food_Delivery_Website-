<?php
// api/register.php - Handle customer registration
session_start();
require_once '../Database.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $nic = trim($_POST['nic'] ?? '');
    $contact_no = trim($_POST['contact_no'] ?? '');
    $dob = $_POST['dob'] ?? null;
    $location_no = trim($_POST['location_no'] ?? '');
    $lane = trim($_POST['lane'] ?? '');
    $street = trim($_POST['street'] ?? '');
    $city = trim($_POST['city'] ?? '');
    
    // Validate required fields
    if (empty($username) || empty($password) || empty($full_name)) {
        header('Location: ../index.php?page=auth&error=' . urlencode('Username, password, and full name are required'));
        exit;
    }
    
    try {
        // Check if username already exists
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM customers WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] > 0) {
            header('Location: ../index.php?page=auth&error=' . urlencode('Username already exists'));
            exit;
        }
        
        // Generate customer ID
        $customer_id = $database->generateID('FH');
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new customer
        $stmt = $db->prepare("
            INSERT INTO customers (
                customer_id, username, password, full_name, nic, 
                contact_no, dob, location_no, lane, street, city, created_at
            ) VALUES (
                :customer_id, :username, :password, :full_name, :nic,
                :contact_no, :dob, :location_no, :lane, :street, :city, NOW()
            )
        ");
        
        $stmt->execute([
            'customer_id' => $customer_id,
            'username' => $username,
            'password' => $hashed_password,
            'full_name' => $full_name,
            'nic' => $nic ?: null,
            'contact_no' => $contact_no ?: null,
            'dob' => $dob ?: null,
            'location_no' => $location_no ?: null,
            'lane' => $lane ?: null,
            'street' => $street ?: null,
            'city' => $city ?: null
        ]);
        
        // Auto-login after registration
        $_SESSION['customer_id'] = $customer_id;
        $_SESSION['full_name'] = $full_name;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'customer';
        
        header('Location: ../index.php?page=items&success=' . urlencode('Registration successful! Welcome ' . $full_name));
        exit;
        
    } catch (PDOException $e) {
        error_log('Registration Error: ' . $e->getMessage());
        header('Location: ../index.php?page=auth&error=' . urlencode('Registration failed. Please try again.'));
        exit;
    }
} else {
    header('Location: ../index.php?page=auth');
    exit;
}