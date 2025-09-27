<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_login();

$pdo = db();
$materials = $pdo->query("SELECT m.id, m.code, m.name, m.current_stock, m.min_stock, c.name AS category
                          FROM materials m
                          LEFT JOIN categories c ON c.id = m.category_id
                          ORDER BY m.name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Materiais — UCM MMS</title>
  <!-- Bootstrap & Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { background:linear-gradient(135deg, #d1dae2ff, #8eb0d4ff); font-family: 'Segoe UI', sans-serif; }
    h1 { margin: 20px 0; font-weight: 600; }
    .table-hover tbody tr:hover { background-color: rgba(0, 123, 255, 0.1); }
    .btn-custom { border-radius: 8px; font-size: 0.9rem; }
    .btn-add { background: linear-gradient(45deg, #626362ff, #000000ff); color: #fff; }
    .btn-edit { background: linear-gradient(45deg, #626262, #080807ff); color: #ffffffff; }
    .btn-del { background: linear-gradient(45deg, #7c7c7cff, #181717ff); color: #fff; }
    footer { margin-top: 40px; text-align: center; color: #666; }
  </style>
</head>
<body>
  <div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center">
      <h1><i class="bi bi-clipboard2-fill"></i> Gestão de Materiais</h1>
      <a class="btn btn-custom btn-add" href="materials_add.php">
        <i class="bi bi-clipboard2-plus-fill"></i> Adicionar Material
      </a>
    </div>

    <div class="card mt-3 shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>Código</th>
                <th>Nome</th>
                <!--<th>Categoria</th>-->
                <th>Stock Atual</th>
                <th>Stock Mínimo</th>
                <th class="text-center">Ações</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($materials as $m): ?>
                <tr>
                  <td><?= htmlspecialchars($m['code']) ?></td>
                  <td><?= htmlspecialchars($m['name']) ?></td>
                 <!-- <td><?= htmlspecialchars($m['category'] ?? '-') ?></td>-->
                  <td class="<?= $m['current_stock'] < $m['min_stock'] ? 'text-danger fw-bold' : '' ?>">
                    <?= $m['current_stock'] ?>
                  </td>
                  <td><?= $m['min_stock'] ?></td>
                  <td class="text-center">
                    <a class="btn btn-sm btn-custom btn-edit" href="materials_edit.php?id=<?= $m['id'] ?>">
                      <i class="bi bi-pen"></i> Editar
                    </a>
                    <a class="btn btn-sm btn-custom btn-del" 
                       href="materials_delete.php?id=<?= $m['id'] ?>" 
                       onclick="return confirm('Tem certeza que deseja eliminar este material?')">
                      <i class="bi bi-trash2-fill"></i> Eliminar
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (count($materials) === 0): ?>
                <tr>
                  <td colspan="6" class="text-center text-muted">Nenhum material cadastrado.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <p class="mt-3">
      <a href="dashboard.php" class="btn btn-outline-dark"><i class="bi bi-arrow-left"></i> Voltar</a>
    </p>
  </div>



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



