<?php
require_once __DIR__ . '/../app/Core/Auth.php';

if (is_logged_in()) {
    header("Location: /ucm_mms/public/dashboard.php");
    exit;
}

$err = $_GET['err'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Login - UCM MMS</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #0d5fac, #0056b3); /* Azul degradê */
    }
    .card {
      background: rgba(255, 255, 255, 0.15); /* Transparente */
      backdrop-filter: blur(12px); /* efeito vidro fosco */
      padding: 40px;
      border-radius: 15px;
      width: 350px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.25);
      color: white;
      text-align: center;
    }
    .card h2 {
      margin-bottom: 25px;
      font-size: 1.8rem;
    }
    .field {
      margin-bottom: 20px;
    }
    input {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      outline: none;
      background: rgba(255,255,255,0.2);
      color: white;
      font-size: 1rem;
    }
    input::placeholder {
      color: #ddd;
    }
    button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      background: #07d2ff;
      color: #333;
      font-weight: bold;
      font-size: 1rem;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #000fe0ed;
      color: #fff;
    }
    .error {
      color: #ffb3b3;
      margin-bottom: 15px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2><i class="bi bi-person-circle"></i> Login</h2>
    
    <?php if ($err): ?>
      <div class="error"><i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($err) ?></div>
    <?php endif; ?>
    
    <form method="POST" action="process_login.php">
      <div class="field">
        <input type="email" name="email" placeholder="Email" required autofocus>
      </div>
      <div class="field">
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <button type="submit"><i class="bi bi-box-arrow-in-right"></i> LOGIN</button>
    </form>
  </div>
</body>
</html>
