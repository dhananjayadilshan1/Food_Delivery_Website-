<?php
// reset_admin.php - Run this ONCE to fix admin login
require_once 'Database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // First, check if table exists
    $stmt = $db->query("SHOW TABLES LIKE 'admin_users'");
    if ($stmt->rowCount() == 0) {
        die("❌ Error: admin_users table does not exist. Run index.php first to create tables.");
    }
    
    // Delete ALL existing admins
    $db->exec("DELETE FROM admin_users");
    echo "✅ Cleared old admin accounts<br>";
    
    // Create new admin with VERIFIED password hash
    $username = 'admin';
    $password = 'admin123';
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("
        INSERT INTO admin_users (username, password, full_name, email, role) 
        VALUES (:username, :password, :full_name, :email, :role)
    ");
    
    $result = $stmt->execute([
        'username' => $username,
        'password' => $password_hash,
        'full_name' => 'System Administrator',
        'email' => 'admin@foodhub.com',
        'role' => 'admin'
    ]);
    
    if ($result) {
        echo "✅ Admin account created successfully!<br><br>";
        echo "<strong>Login Credentials:</strong><br>";
        echo "Username: <strong>admin</strong><br>";
        echo "Password: <strong>admin123</strong><br>";
        echo "Role: <strong>Administrator</strong><br><br>";
        
        // Verify the password works
        $stmt = $db->prepare("SELECT * FROM admin_users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin && password_verify($password, $admin['password'])) {
            echo "✅ Password verification: <strong style='color: green;'>SUCCESS</strong><br><br>";
        } else {
            echo "❌ Password verification: <strong style='color: red;'>FAILED</strong><br><br>";
        }
        
        echo "<a href='index.php?page=auth' style='background: #FF9F0A; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px;'>Go to Login Page</a><br><br>";
        echo "<p style='color: red; font-weight: bold;'>⚠️ IMPORTANT: Delete this file (reset_admin.php) after use!</p>";
    } else {
        echo "❌ Failed to create admin account";
    }
    
} catch (PDOException $e) {
    echo "❌ Database Error: " . $e->getMessage();
}
?>