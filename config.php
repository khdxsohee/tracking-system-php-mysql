<?php
session_start();

$DB_HOST = 'localhost';
$DB_NAME = 'tracking_db';
$DB_USER = 'root';        // cPanel pe apna user
$DB_PASS = '';            // cPanel pe apna password

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER, $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('DB Connection failed: ' . $e->getMessage());
}

// Helper: current admin logged in?
function isAdmin() {
    return isset($_SESSION['admin_id']);
}