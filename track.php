<?php
require 'config.php';
header('Content-Type: application/json');

$num = trim($_GET['num'] ?? '');
if ($num === '') {
    echo json_encode(['success' => false, 'message' => 'Tracking number daalein.']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE tracking_number = ? LIMIT 1");
$stmt->execute([$num]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo json_encode(['success' => false, 'message' => 'Tracking number nahi mila.']);
} else {
    // Sensitive columns chhupa do
    unset($order['id'], $order['notes'], $order['email']);
    echo json_encode(['success' => true, 'order' => $order]);
}