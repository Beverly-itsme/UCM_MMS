<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_login();
require_role('admin');

$pdo = db();
$users = $pdo->query("SELECT u.id, u.name, u.email, u.status, r.name AS role
                      FROM users u
                      JOIN roles r ON r.id = u.role_id
                      ORDER BY u.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Gestão de Utilizadores</title>
  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    body {
      background: linear-gradient(135deg, #d1dae2ff, #8eb0d4ff);
      min-height: 100vh;
      padding: 30px;
    }
    h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #141415ff;
      font-weight: bold;
    }
    .btn-add {
      background: linear-gradient(45deg, #4f504fff, #141514ff);
      border: none;
      color: #fff;
      font-weight: 600;
    }
    .btn-add:hover {
      background: linear-gradient(45deg, #747474ff, #000000ff);
      color: #fff;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 20px;
    }
    .table {
      margin-top: 15px;
    }
    .btn-edit {
      background: #0a0a0aff;
      border: none;
      color: #f6f0f0ff;
    }
    .btn-edit:hover {
      background: #5e5d5bff;
      color: #000;
    }
    .btn-del {
      background: #050505ff;
      border: none;
      color: #fff;
    }
    .btn-del:hover {
      background: #494949ff;
      color: #fff;
    }
    .btn-back {
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1><i class="bi bi-people-fill"></i> Gestão de Utilizadores</h1>

    <div class="mb-3 text-center">
      <a class="btn btn-add" href="users_add.php">
        <i class="bi bi-person-plus-fill"></i> Adicionar Utilizador
      </a>
    </div>

    <div class="card">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Nome</th>
              <th>Email</th>
              <th>Papel</th>
              <th>Estado</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($users as $u): ?>
              <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['role']) ?></td>
                <td>
                  <?php if ($u['status'] === 'active'): ?>
                    <span class="badge bg-success">Ativo</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">Inativo</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a class="btn btn-sm btn-edit" href="users_edit.php?id=<?= $u['id'] ?>">
                    <i class="bi bi-pen"></i> Editar
                  </a>
                  <a class="btn btn-sm btn-del" href="users_delete.php?id=<?= $u['id'] ?>" 
                     onclick="return confirm('Tem certeza que deseja apagar este utilizador?')">
                    <i class="bi bi-trash2-fill"></i> Apagar
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="text-center">
      <a href="dashboard.php" class="btn btn-outline-secondary btn-back">
        <i class="bi bi-arrow-left"></i> Voltar
      </a>
    </div>
  </div>
</body>
</html>
