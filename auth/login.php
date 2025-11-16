<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $message = "Please enter username and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password_hash, name FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['name'] ?? $user['username'];
            header("Location: ../admin/index.php");
            exit;
        } else {
            $message = "Invalid credentials.";
        }
    }
}
?>