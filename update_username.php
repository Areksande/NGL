<?php
require_once __DIR__ . '/inc/db.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = trim($_POST['new_username']);
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
    $stmt->execute([$new_username, $user_id]);

    $_SESSION['username'] = $new_username;

    header("Location: settings.php?success=1");
    exit;
}
