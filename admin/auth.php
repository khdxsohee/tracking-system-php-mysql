<?php
require_once __DIR__ . '/../config.php';
if (!isAdmin()) {
    header('Location: login.php');
    exit;
}