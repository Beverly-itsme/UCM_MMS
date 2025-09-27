<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_login();
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role  = $_POST['role'];

    $pdo = db();
    $stmt = $pdo->prepare("INSERT INTO users (name,email,password_hash,role_id,status)
                           VALUES (?,?,?,(SELECT id FROM roles WHERE name=?),'active')");
    $stmt->execute([$name, $email, $pass, $role]);

    header("Location: users.php?msg=Utilizador+criado");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Adicionar Utilizador</title>
  <!-- Bootstrap 5 + Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background:linear-gradient(135deg, #d1dae2ff, #8eb0d4ff);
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
    <h1><i class="bi bi-person-plus-fill"></i> Adicionar Utilizador</h1>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Nome:</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email:</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password:</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Função:</label>
        <select name="role" class="form-select">
          <option value="admin">Administrador</option>
          <option value="funcionario">Funcionário</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Criar Utilizador</button>
    </form>
    <a href="users.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
  </div>
</body>
</html>

