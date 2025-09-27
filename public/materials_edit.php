<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_login();

$pdo = db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM materials WHERE id=?");
$stmt->execute([$id]);
$mat = $stmt->fetch();
if (!$mat) exit("❌ Material não encontrado");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code  = trim($_POST['code']);
    $name  = trim($_POST['name']);
    $stock = (int)$_POST['stock'];
    $min   = (int)$_POST['min_stock'];
    $cat   = $_POST['category'] ?: null;

    $stmt = $pdo->prepare("UPDATE materials 
                           SET code=?, name=?, current_stock=?, min_stock=?, category_id=? 
                           WHERE id=?");
    $stmt->execute([$code,$name,$stock,$min,$cat,$id]);

    header("Location: materials.php?msg=Material+atualizado");
    exit;
}

$categories = $pdo->query("SELECT id,name FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Editar Material</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    body {
      background: linear-gradient(135deg, #d1dae2ff, #8eb0d4ff);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .form-container {
      width: 100%;
      max-width: 600px;
      background: rgba(255,255,255,0.95);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      animation: fadeIn 0.6s ease-in-out;
    }
    h1 {
      text-align: center;
      margin-bottom: 25px;
      color:#007bff;
      font-weight: bold;
    }
    .btn-primary {
      width: 100%;
      font-weight: 600;
      background: linear-gradient(45deg, #007bff, #0056b3);
      border: none;
    }
    .btn-primary:hover {
      background: linear-gradient(45deg, #0056b3, #003d80);
    }
    .btn-outline-secondary {
      width: 100%;
      margin-top: 10px;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h1><i class="bi bi-pencil-square"></i> Editar Material</h1>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Código</label>
        <input type="text" name="code" class="form-control" value="<?= htmlspecialchars($mat['code']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($mat['name']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Stock Atual</label>
        <input type="number" name="stock" class="form-control" value="<?= $mat['current_stock'] ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Stock Mínimo</label>
        <input type="number" name="min_stock" class="form-control" value="<?= $mat['min_stock'] ?>" required>
      </div>
      <!--<div class="mb-3">
        <label class="form-label">Categoria</label>
        <select name="category" class="form-select">
          <option value="">-- Nenhuma --</option>
          <?php foreach($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $mat['category_id']==$c['id']?'selected':'' ?>>
              <?= htmlspecialchars($c['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>-->
      <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Atualizar</button>
    </form>
    <a href="materials.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
  </div>
</body>
</html>


