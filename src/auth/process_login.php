<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username == '' || $password == '') {
    $_SESSION['flash'] = 'Username and password are required.';
    header('Location: /auth/login.php');
    exit;
}

$db = Database::getConnection();
$stmt = $db->prepare('SELECT user_id, username, password, role FROM users WHERE username = :username');
$stmt->execute(['username' => $username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['flash'] = 'Invalid username or password.';
    header('Location: /auth/login.php');
    exit;
}

$_SESSION['user'] = [
    'id' => $user['user_id'],
    'username' => $user['username'],
    'role' => $user['role'],
];

header('Location: /index.php');
exit;
