<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_login();

$pdo = db();
$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    // 🔎 Verificar se o material existe
    $stmt = $pdo->prepare("SELECT name FROM materials WHERE id=?");
    $stmt->execute([$id]);
    $material = $stmt->fetch();

    if (!$material) {
        header("Location: materials.php?err=Material+não+existe");
        exit;
    }

    // 🔎 Verificar se há movimentos associados
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM stock_movements WHERE material_id=?");
    $stmt->execute([$id]);
    $movimentos = $stmt->fetchColumn();

    if ($movimentos > 0) {
        // ❌ Não apagar se houver movimentos
        header("Location: materials.php?err=Não+é+possível+apagar+um+material+com+movimentos+associados");
        exit;
    }

    // ✅ Se passou nas verificações → apagar
    $stmt = $pdo->prepare("DELETE FROM materials WHERE id=?");
    $stmt->execute([$id]);

    header("Location: materials.php?msg=Material+removido+com+sucesso");
    exit;
} else {
    header("Location: materials.php?err=ID+inválido");
    exit;
}
