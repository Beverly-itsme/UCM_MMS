<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_login();

$pdo = db();

$sql = "SELECT m.id, m.code, m.name, m.current_stock, m.min_stock, c.name AS category
        FROM materials m
        LEFT JOIN categories c ON c.id = m.category_id
        ORDER BY m.name";

$materials = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Relatório de Inventário</title>
  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>
    body {
      background: linear-gradient(135deg, #d1dae2, #8eb0d4);
      min-height: 100vh;
      padding: 30px;
    }
    h1 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: bold;
      color: #0f1010ff;
    }
    .table-container {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      animation: fadeIn 0.6s ease-in-out;
    }
    .low {
      background-color: #f8d7da !important;
    }
    .status-ok {
      color: green;
      font-weight: bold;
    }
    .status-low {
      color: red;
      font-weight: bold;
    }
    .btn-back {
      margin-top: 20px;
      display: inline-block;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="container">
    <h1><i class="bi bi-box-seam"></i> Relatório de Inventário</h1>
    <div class="table-container">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>Código</th>
              <th>Nome</th>
             <!-- <th>Categoria</th>-->
              <th>Stock Atual</th>
              <th>Stock Mínimo</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($materials as $m): ?>
              <?php $isLow = $m['current_stock'] < $m['min_stock']; ?>
              <tr class="<?= $isLow ? 'low' : '' ?>">
                <td><?= htmlspecialchars($m['code']) ?></td>
                <td><?= htmlspecialchars($m['name']) ?></td>
                <!--<td><?= htmlspecialchars($m['category'] ?? '-') ?></td>-->
                <td><?= $m['current_stock'] ?></td>
                <td><?= $m['min_stock'] ?></td>
                <td>
                  <?php if ($isLow): ?>
                    <span class="status-low"><i class="bi bi-exclamation-triangle-fill"></i> Baixo</span>
                  <?php else: ?>
                    <span class="status-ok"><i class="bi bi-check-circle-fill"></i> OK</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="text-center">
      <a href="reports.php" class="btn btn-outline-secondary btn-back">
        <i class="bi bi-arrow-left"></i> Voltar
      </a>
    </div>
  </div>
</body>
</html>
