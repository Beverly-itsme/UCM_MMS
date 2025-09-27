<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Relatórios — UCM MMS</title>
  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    body {
      background: linear-gradient(135deg, #d1dae2, #8eb0d4);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .container { margin-top: 60px; flex: 1; }
    h1 {
      text-align: center;
      margin-bottom: 40px;
      color:#007bff;
      font-weight: bold;
    }
    .card {
      border-radius: 14px;
      transition: all 0.3s ease-in-out;
      background: #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .card-icon {
      font-size: 50px;
      margin-bottom: 15px;
    }
    .btn {
      font-weight: 600;
    }
 
  </style>
</head>
<body>
  <div class="container">
    <h1><i class="bi bi-graph-up"></i> Relatórios</h1>
    <div class="row g-4">
      <!-- Relatório de Inventário -->
      <div class="col-md-4">
        <div class="card text-center p-4">
          <div class="card-icon text-primary"><i class="bi bi-box-seam"></i></div>
          <h5 class="card-title">Relatório de Inventário</h5>
          <p class="card-text">Mostra todos os materiais, stock atual e níveis.</p>
          <a href="reports_inventory.php" class="btn btn-primary">
            <i class="bi bi-eye"></i> Ver Relatório
          </a>
        </div>
      </div>
      <!-- Relatório de Movimentos -->
      <div class="col-md-4">
        <div class="card text-center p-4">
          <div class="card-icon text-success"><i class="bi bi-arrow-left-right"></i></div>
          <h5 class="card-title">Relatório de Movimentos</h5>
          <p class="card-text">Registos de entradas e saídas de materiais por data.</p>
          <a href="reports_movements.php" class="btn btn-success">
            <i class="bi bi-eye"></i> Ver Relatório
          </a>
        </div>
      </div>
      <!-- Relatório de Utilizadores (apenas Admin) -->
      <?php if ($_SESSION['role'] === 'admin'): ?>
      <div class="col-md-4">
        <div class="card text-center p-4">
          <div class="card-icon text-dark"><i class="bi bi-people-fill"></i></div>
          <h5 class="card-title">Relatório de Utilizadores</h5>
          <p class="card-text">Lista de contas e permissões dos utilizadores.</p>
          <a href="users.php" class="btn btn-dark">
            <i class="bi bi-eye"></i> Ver Utilizadores
          </a>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <div class="text-center mt-5">
      <a href="dashboard.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Voltar
      </a>
    </div>
  </div>

 

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



