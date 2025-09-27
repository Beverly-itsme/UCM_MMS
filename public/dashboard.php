<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_login();

$pdo = db();

// KPIs
$total_materials = $pdo->query("SELECT COUNT(*) FROM materials")->fetchColumn();
$low_stock = $pdo->query("SELECT COUNT(*) FROM materials WHERE current_stock < min_stock")->fetchColumn();
$today_movements = $pdo->query("SELECT COUNT(*) FROM stock_movements WHERE DATE(movement_date) = CURDATE()")->fetchColumn();

// Materials in alert
$low_stock_items = $pdo->query("SELECT name, current_stock, min_stock 
                                FROM materials 
                                WHERE current_stock < min_stock 
                                ORDER BY current_stock ASC 
                                LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Dashboard — UCM MMS</title>
  <!-- Bootstrap & Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background:linear-gradient(135deg, #d1dae2ff, #8eb0d4ff); /* Azul degradê */
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar-brand {
      font-weight: bold;
      font-size: 1.2rem;
    }
    .kpi-card {
      text-align: center;
      padding: 25px;
      border-radius: 15px;
      color: #fff;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .kpi-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .kpi-blue { background: linear-gradient(135deg, #007bff, #004085); }
    .kpi-red { background: linear-gradient(135deg, #dc3545, #8b1e2c); }
    .kpi-green { background: linear-gradient(135deg, #28a745, #1c5f2c); }
    .kpi-card p {
      margin: 0;
      font-size: 1.1rem;
      font-weight: 500;
    }
    .kpi-card h2 {
      font-size: 2.8rem;
      margin: 5px 0 0 0;
    }
    .table thead {
      background: #212529;
      color: #fff;
    }
    .alert-table tr:hover {
      background-color: rgba(220,53,69,0.1);
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"><i class="bi bi-box-seam"></i> UCM MMS</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="materials.php"><i class="bi bi-clipboard"></i> Materiais</a></li>
          <li class="nav-item"><a class="nav-link" href="movements.php"><i class="bi bi-arrow-left-right"></i> Movimentos</a></li>
          <li class="nav-item"><a class="nav-link" href="reports.php"><i class="bi bi-graph-up"></i> Relatórios</a></li>
          <?php if ($_SESSION['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="users.php"><i class="bi bi-people"></i> Utilizadores</a></li>
          <?php endif; ?>
        </ul>
        <span class="navbar-text me-3">
           Bem-vindo, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong>
        </span>
        <a class="btn btn-outline-light btn-sm" href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a>
      </div>
    </div>
  </nav>

  <div class="container my-5">
    <!-- KPIs -->
    <div class="row g-4">
      <div class="col-md-4 col-sm-12">
        <div class="kpi-card kpi-blue">
          <p><i class="bi bi-box"></i> Total de Materiais</p>
          <h2><?= $total_materials ?></h2>
        </div>
      </div>
      <div class="col-md-4 col-sm-12">
        <div class="kpi-card kpi-red">
          <p><i class="bi bi-exclamation-triangle"></i> Alertas de Stock</p>
          <h2><?= $low_stock ?></h2>
        </div>
      </div>
      <div class="col-md-4 col-sm-12">
        <div class="kpi-card kpi-green">
          <p><i class="bi bi-arrow-left-right"></i> Movimentos Hoje</p>
          <h2><?= $today_movements ?></h2>
        </div>
      </div>
    </div>

    <!-- Alerts -->
    <?php if ($low_stock > 0): ?>
      <div class="card mt-5 shadow">
        <div class="card-header bg-warning fw-bold">
          <i class="bi bi-exclamation-circle"></i> Materiais com Stock Baixo
        </div>
        <div class="card-body">
          <table class="table table-hover alert-table">
            <thead>
              <tr>
                <th>Material</th>
                <th>Stock Atual</th>
                <th>Stock Mínimo</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($low_stock_items as $item): ?>
                <tr>
                  <td><?= htmlspecialchars($item['name']) ?></td>
                  <td class="text-danger fw-bold"><?= $item['current_stock'] ?></td>
                  <td><?= $item['min_stock'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Efeito: realce automático dos cartões quando aparecem
    document.addEventListener("DOMContentLoaded", () => {
      const cards = document.querySelectorAll(".kpi-card");
      cards.forEach((card, i) => {
        setTimeout(() => {
          card.style.transform = "scale(1.05)";
          setTimeout(() => card.style.transform = "scale(1)", 300);
        }, i * 200);
      });
    });
  </script>
</body>
</html>
