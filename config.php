<?php
// config.php - Yonif TP 859/RBK Auth System
session_start();
define('SITE_NAME', 'Yonif TP 859/RBK');
define('SITE_URL', 'http://localhost/LOGIN.PHP/');

// Database config (XAMPP default)
define('DB_HOST', 'localhost');
define('DB_NAME', 'yonif859');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    // Test connection
    $pdo->query('SELECT 1');
    
} catch (PDOException $e) {
    die("❌ Connection gagal: " . $e->getMessage() . "<br>
    🔧 <strong>SOLUSI:</strong><br>
    1. Jalankan: http://localhost/login.php/setup.php (auto-setup DB)<br>
    2. Atau phpMyAdmin → yonif859 → users<br>
    Pastikan XAMPP MySQL running!");
}

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
header('Location: login.php');
        exit;
    }
}

function redirect($url) {
    header('Location: ' . SITE_URL . $url);
    exit;
}

// ✅ NEW: Helper for Pusat Informasi - get user info by ID
function getUserById($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT id, username, nama, pangkat FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}





