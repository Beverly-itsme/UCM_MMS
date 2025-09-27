<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_login();
require_role('admin');

$pdo = db();
$id = (int)($_GET['id'] ?? 0);

# Buscar dados atuais
$stmt = $pdo->prepare("SELECT u.id,u.name,u.email,u.status,r.name AS role
                       FROM users u JOIN roles r ON r.id=u.role_id WHERE u.id=?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) { exit("❌ Utilizador não encontrado."); }

# Atualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $role   = $_POST['role'];
    $status = $_POST['status'];

    if (!empty($_POST['password'])) {
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users 
                               SET name=?,email=?,password_hash=?,role_id=(SELECT id FROM roles WHERE name=?),status=? 
                               WHERE id=?");
        $stmt->execute([$name,$email,$pass,$role,$status,$id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users 
                               SET name=?,email=?,role_id=(SELECT id FROM roles WHERE name=?),status=? 
                               WHERE id=?");
        $stmt->execute([$name,$email,$role,$status,$id]);
    }

    header("Location: users.php?msg=Utilizador+atualizado");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Editar Utilizador</title>
  <!-- Bootstrap 5 + Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background:  linear-gradient(135deg, #d1dae2ff, #8eb0d4ff);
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
    <h1><i class="bi bi-pencil-square"></i> Editar Utilizador</h1>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Nome:</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email:</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password (deixe em branco para manter a atual):</label>
        <input type="password" name="password" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Função:</label>
        <select name="role" class="form-select">
          <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Administrador</option>
          <option value="funcionario" <?= $user['role']=='funcionario'?'selected':'' ?>>Funcionário</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Estado:</label>
        <select name="status" class="form-select">
          <option value="active" <?= $user['status']=='active'?'selected':'' ?>>Ativo</option>
          <option value="blocked" <?= $user['status']=='blocked'?'selected':'' ?>>Bloqueado</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Atualizar Utilizador</button>
    </form>
    <a href="users.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
  </div>
</body>
</html>


