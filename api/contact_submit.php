<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($full_name === '' || $email === '' || $subject === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../index.php?page=home&error=' . urlencode('Please complete all fields and provide a valid email.'));
    exit;
}

$saved = false;
$errorMsg = '';

// Try to store in database if available
try {
    require_once __DIR__ . '/../Database.php';

    if (isset($db) && $db) {
            // Ensure contacts table exists (MySQL compatible)
            $createSql = "CREATE TABLE IF NOT EXISTS contacts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                full_name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL,
                subject VARCHAR(255) NOT NULL,
                message TEXT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            try {
                $db->exec($createSql);
            } catch (Exception $e) {
                // ignore table creation errors here; fallback will save to file
            }

            $stmt = $db->prepare("INSERT INTO contacts (full_name, email, subject, message, created_at) VALUES (:full_name, :email, :subject, :message, NOW())");
            $stmt->execute([
                ':full_name' => $full_name,
                ':email' => $email,
                ':subject' => $subject,
                ':message' => $message,
            ]);
        $saved = true;
    }
} catch (Exception $e) {
    // DB insert failed or contacts table missing — fallback to file
    $errorMsg = $e->getMessage();
}

if (!$saved) {
    // Fallback: append to a log file in uploads
    $logDir = __DIR__ . '/../uploads';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . '/contacts.log';
    $entry = date('Y-m-d H:i:s') . " | " . json_encode([
        'name' => $full_name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
    ]) . PHP_EOL;
    $written = @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    if ($written === false) {
        header('Location: ../index.php?page=home&error=' . urlencode('Unable to save your message. Please try again later.'));
        exit;
    }
}

header('Location: ../index.php?page=home&success=' . urlencode('Thank you — your message has been received.'));
exit;
