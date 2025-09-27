<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_login();

$pdo = db();

$sql = "SELECT sm.id, sm.movement_date, sm.movement_type, sm.quantity,
               m.name AS material, u.name AS user
        FROM stock_movements sm
        JOIN materials m ON m.id = sm.material_id
        JOIN users u ON u.id = sm.user_id
        ORDER BY sm.movement_date DESC";
$movements = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Movimentos de Stock</title>
  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>
    body { background:  linear-gradient(135deg, #d1dae2ff, #8eb0d4ff); }
    h1 { color: #030303ff; margin: 20px 0; }
    .btn-add {
      background: linear-gradient(45deg, #5c5c5cff, #040605ff);
      color: #fff;
      border: none;
    }
    .btn-add:hover {
      background: linear-gradient(45deg, #f3f3f3ff, #3c3f3cff);
      color: #fff;
    }
    .entry { color: #0b0c0bff; font-weight: bold; }
    .exit { color: #0c0b0cff; font-weight: bold; }
  </style>
</head>
<body>
  <div class="container mt-4">
    <h1><i class="bi bi-box-seam-fill"></i> Movimentos de Stock</h1>
    <p>
      <a class="btn btn-add" href="movements_add.php">
        <i class="bi bi-plus-circle"></i> Registar Movimento
      </a>
    </p>

    <div class="card shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>Data</th>
                <th>Tipo</th>
                <th>Material</th>
                <th>Quantidade</th>
                <th>Utilizador</th>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                  <th>Ações</th>
                <?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach($movements as $mv): ?>
                <tr>
                  <td><?= date("d/m/Y H:i", strtotime($mv['movement_date'])) ?></td>
                  <td class="<?= $mv['movement_type']=='entry'?'entry':'exit' ?>">
                    <?= $mv['movement_type']=='entry' ? 'Entrada' : 'Saída' ?>
                  </td>
                  <td><?= htmlspecialchars($mv['material']) ?></td>
                  <td><?= $mv['quantity'] ?></td>
                  <td><?= htmlspecialchars($mv['user']) ?></td>
                  <?php if ($_SESSION['role'] === 'admin'): ?>
                    <td>
                      <a class="btn btn-sm btn-dark" 
                         href="movements_delete.php?id=<?= $mv['id'] ?>" 
                         onclick="return confirm(' Tem certeza que deseja apagar este movimento? O stock NÃO será revertido!')">
                        <i class="bi bi-trash2-fill"></i> Apagar
                      </a>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="mt-3">
      <a href="dashboard.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Voltar
      </a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


