<?php
// api/login.php - FIXED Login Handler
session_start();
require_once '../Database.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $user_role = $_POST['user_role'] ?? 'customer';
    
    // Validation
    if (empty($username) || empty($password)) {
        header('Location: ../index.php?page=auth&error=' . urlencode('Please fill in all fields'));
        exit;
    }
    
    try {
        if ($user_role === 'admin') {
            // ========== ADMIN LOGIN ==========
            $stmt = $db->prepare("SELECT * FROM admin_users WHERE username = :username");
            $stmt->execute(['username' => $username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$admin) {
                header('Location: ../index.php?page=auth&error=' . urlencode('Admin account not found. Run reset_admin.php'));
                exit;
            }
            
            // Verify password
            if (password_verify($password, $admin['password'])) {
                // SUCCESS - Clear all sessions and start fresh
                session_unset();
                session_destroy();
                session_start();
                
                // Set admin session variables
                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['username'] = $admin['username'];
                $_SESSION['role'] = 'admin';
                
                header('Location: ../index.php?page=admin&success=' . urlencode('Welcome ' . $admin['full_name']));
                exit;
            } else {
                header('Location: ../index.php?page=auth&error=' . urlencode('Invalid admin password'));
                exit;
            }
            
        } else {
            // ========== CUSTOMER LOGIN ==========
            $stmt = $db->prepare("SELECT * FROM customers WHERE username = :username");
            $stmt->execute(['username' => $username]);
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$customer) {
                header('Location: ../index.php?page=auth&error=' . urlencode('Customer account not found'));
                exit;
            }
            
            if (password_verify($password, $customer['password'])) {
                // SUCCESS - Clear all sessions and start fresh
                session_unset();
                session_destroy();
                session_start();
                
                // Set customer session variables
                $_SESSION['customer_id'] = $customer['customer_id'];
                $_SESSION['full_name'] = $customer['full_name'];
                $_SESSION['username'] = $customer['username'];
                $_SESSION['role'] = 'customer';
                
                header('Location: ../index.php?page=items&success=' . urlencode('Welcome ' . $customer['full_name']));
                exit;
            } else {
                header('Location: ../index.php?page=auth&error=' . urlencode('Invalid customer password'));
                exit;
            }
        }
        
    } catch (PDOException $e) {
        error_log('Login Error: ' . $e->getMessage());
        header('Location: ../index.php?page=auth&error=' . urlencode('Database error. Check logs.'));
        exit;
    }
} else {
    header('Location: ../index.php?page=auth');
    exit;
}
?>