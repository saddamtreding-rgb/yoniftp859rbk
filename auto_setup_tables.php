<?php
// Auto create missing tables for dashboard
require_once 'config.php';

echo "<h1>🔧 AUTO CREATE TABLES for Dashboard</h1>";

try {
    // Create informasi table if missing
    $pdo->exec("CREATE TABLE IF NOT EXISTS `informasi` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `message` TEXT NOT NULL,
        `created_by` INT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `is_active` TINYINT(1) DEFAULT 1,
        INDEX `created_by` (`created_by`),
        INDEX `is_active_created` (`is_active`, `created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Create drh table for DRH data
    $pdo->exec("CREATE TABLE IF NOT EXISTS `drh` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `foto_path` VARCHAR(255),
        `data` JSON NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX `user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");



// Add is_admin and plain_password to users
    $pdo->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `is_admin` TINYINT(1) DEFAULT 0");
    $pdo->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `plain_password` VARCHAR(255) AFTER `password`");

    // Create admin user
    $test_pass = password_hash('admin123', PASSWORD_DEFAULT);
    $plain_admin_pass = 'admin123';
    $pdo->prepare("INSERT IGNORE INTO users (username, email, nama, password, plain_password, is_admin) VALUES ('admin', 'admin@yonif859.rbk', 'Admin Satuan', ?, ?, 1)")
        ->execute([$test_pass, $plain_admin_pass]);

echo "<div style='color:green;font-size:24px;padding:20px;background:#d4edda;border:2px solid #28a745;border-radius:10px;text-align:center;'>✅ ALL TABLES CREATED!<br>Admin: admin / admin123<br><a href='dashboard.php' style='background:#28a745;color:white;padding:12px 24px;text-decoration:none;border-radius:8px;font-weight:bold;'>TEST DASHBOARD →</a></div>";

    
} catch (PDOException $e) {
    echo "<div style='color:red;font-size:20px;padding:20px;background:#f8d7da;border:2px solid #dc3545;border-radius:10px;'>❌ ERROR: " . $e->getMessage() . "</div>";
    echo "<p>Check XAMPP MySQL running & database 'yonif859' exists.</p>";
}
?>
<style>body{font-family:Arial;max-width:800px;margin:50px auto;padding:20px;background:#f8f9fa;}</style>

