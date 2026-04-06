<?php
// Auto-setup database untuk Yonif TP 859/RBK Dashboard - FIXED SYNTAX
require_once 'config.php';

echo "<h1>🔧 Setup Database Dashboard - FIXED</h1>";

try {
// Add missing columns safely (users)
    $pdo->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `nama` VARCHAR(100) DEFAULT NULL AFTER `email`");
    $pdo->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `pangkat` VARCHAR(50) DEFAULT NULL AFTER `nama`");
    $pdo->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `jabatan` VARCHAR(100) DEFAULT NULL AFTER `pangkat`");
    $pdo->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `foto_profil` VARCHAR(255) DEFAULT NULL AFTER `jabatan`");
    // ✅ NEW: Add is_admin for Pusat Informasi feature
    $pdo->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `is_admin` TINYINT(1) DEFAULT 0 AFTER `foto_profil`");
    $pdo->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `plain_password` VARCHAR(255) AFTER `password`");

    
// ✅ NEW: Create informasi table for Pusat Informasi Satuan
    $pdo->exec("CREATE TABLE IF NOT EXISTS `informasi` (
        `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `message` TEXT NOT NULL,
        `created_by` INT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `is_active` TINYINT(1) DEFAULT 1,
        FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE CASCADE,
        INDEX `idx_active_created` (`is_active`, `created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    // Full table create (safe IF NOT EXISTS)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `email` VARCHAR(100) NOT NULL UNIQUE,
        `nama` VARCHAR(100) NULL,
        `pangkat` VARCHAR(50) NULL,
        `jabatan` VARCHAR(100) NULL,
        `foto_profil` VARCHAR(255) NULL,
        `is_admin` TINYINT(1) DEFAULT 0,
        `password` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    


// Test/set admin user with is_admin=1
    $test_pass = password_hash('admin123', PASSWORD_DEFAULT);
    $plain_admin_pass = 'admin123';
    $pdo->prepare("INSERT IGNORE INTO users (username, email, nama, password, plain_password, is_admin) VALUES ('admin', 'admin@yonif859.rbk', 'Admin Satuan', ?, ?, 1)")
        ->execute([$test_pass, $plain_admin_pass]);
    // Ensure existing admin has flag
    $pdo->prepare("UPDATE users SET is_admin=1 WHERE username='admin'")
        ->execute();

    echo "<div style='color:green;font-size:20px;'>✅ SETUP LENGKAP! Dokumen table + nama/pangkat/jabatan/is_admin added.</div>";

    echo "<p><strong>Pusat Informasi:</strong> Admin (admin/admin123) bisa post announcements → visible all members!</p>";

    echo "<p><strong>Test:</strong> admin / admin123</p>";
    echo "<p><a href='login.php' style='background:#4CAF50;color:white;padding:12px 24px;text-decoration:none;border-radius:8px;font-weight:bold;'>→ LOGIN DASHBOARD</a></p>";
    
} catch (PDOException $e) {
    echo "<div style='color:red;font-size:18px;'>❌ ERROR: " . $e->getMessage() . "</div>";
    echo "<p>Jalankan XAMPP MySQL dulu.</p>";
}
?>
<style>body{font-family:Arial;max-width:800px;margin:50px auto;padding:20px;background:#f0f0f0;}</style>
