<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_login();
require_role('admin');

$pdo = db();
$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM stock_movements WHERE id=?");
    $stmt->execute([$id]);
}



header("Location: movements.php?msg=Movement+deleted");
exit;
