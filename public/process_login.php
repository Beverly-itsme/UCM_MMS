<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';

session_start(); // ✅ garantir que a sessão está ativa

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php?err=Invalid request");
    exit;
}

$email = trim($_POST['email']);
$password = $_POST['password'];

$pdo = db();
$stmt = $pdo->prepare("SELECT u.id, u.name, u.password_hash, u.status, r.name AS role
                       FROM users u
                       JOIN roles r ON r.id = u.role_id
                       WHERE u.email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: login.php?err=User not found");
    exit;
}

if (!password_verify($password, $user['password_hash'])) {
    header("Location: login.php?err=Wrong password");
    exit;
}

if ($user['status'] !== 'active') {
    header("Location: login.php?err=Account inactive");
    exit;
}

// ✅ success → guardar sessão consistente
$_SESSION['user_id'] = $user['id'];   // 🔑 agora fica igual ao movements_add.php
$_SESSION['name']    = $user['name'];
$_SESSION['role']    = $user['role'];

header("Location: dashboard.php");
exit;

