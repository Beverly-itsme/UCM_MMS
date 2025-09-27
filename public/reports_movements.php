<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_login();

$pdo = db();

# Filtros
$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');

$stmt = $pdo->prepare("SELECT sm.id, sm.movement_date, sm.movement_type, sm.quantity,
                              m.name AS material, u.name AS user
                       FROM stock_movements sm
                       JOIN materials m ON m.id = sm.material_id
                       JOIN users u ON u.id = sm.user_id
                       WHERE sm.movement_date BETWEEN ? AND ?
                       ORDER BY sm.movement_date DESC");
$stmt->execute([$from." 00:00:00", $to." 23:59:59"]);
$movements = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Relatório de Movimentos</title>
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
      color: #0e0e0eff;
    }
    .filter-form {
      max-width: 600px;
      margin: 0 auto 20px auto;
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      animation: fadeIn 0.6s ease-in-out;
    }
    .table-container {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .entry {
      color: green;
      font-weight: bold;
    }
    .exit {
      color: red;
      font-weight: bold;
    }
    .btn-back {
      margin-top: 20px;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="container">
    <h1><i class="bi bi-graph-up"></i> Relatório de Movimentos</h1>

    <!-- Formulário de filtros -->
    <form method="GET" class="filter-form row g-3">
      <div class="col-md-5">
        <label class="form-label">De:</label>
        <input type="date" name="from" value="<?= htmlspecialchars($from) ?>" class="form-control">
      </div>
      <div class="col-md-5">
        <label class="form-label">Até:</label>
        <input type="date" name="to" value="<?= htmlspecialchars($to) ?>" class="form-control">
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">
          <i class="bi bi-funnel"></i> Filtrar
        </button>
      </div>
    </form>

    <!-- Tabela -->
    <div class="table-container mt-4">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>Data</th>
              <th>Tipo</th>
              <th>Material</th>
              <th>Quantidade</th>
              <th>Utilizador</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($movements) > 0): ?>
              <?php foreach($movements as $mv): ?>
                <tr>
                  <td><?= date("d/m/Y H:i", strtotime($mv['movement_date'])) ?></td>
                  <td class="<?= $mv['movement_type']=='entry'?'entry':'exit' ?>">
                    <?= $mv['movement_type']=='entry' ? 'Entrada' : 'Saída' ?>
                  </td>
                  <td><?= htmlspecialchars($mv['material']) ?></td>
                  <td><?= $mv['quantity'] ?></td>
                  <td><?= htmlspecialchars($mv['user']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center text-muted">Nenhum movimento encontrado neste período.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Botão voltar -->
    <div class="text-center">
      <a href="reports.php" class="btn btn-outline-secondary btn-back">
        <i class="bi bi-arrow-left"></i> Voltar
      </a>
    </div>
  </div>
</body>
</html>

