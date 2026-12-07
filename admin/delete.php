<?php require 'auth.php';
$id = (int)($_GET['id'] ?? 0);
$pdo->prepare("DELETE FROM orders WHERE id = ?")->execute([$id]);
header('Location: orders.php');