<?php
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_login();

$pdo = db();

// ✅ Garante que user_id existe na sessão
if (!isset($_SESSION['user_id'])) {
    exit("❌ Erro: Utilizador não autenticado. <a href='login.php'>Fazer login</a>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $material = (int)$_POST['material'];
    $type     = $_POST['movement_type']; 
    $qty      = (int)$_POST['quantity'];
    $user_id  = (int)$_SESSION['user_id']; 

    // 🚫 Validação de quantidade
    if ($qty <= 0) {
        $error = "A quantidade deve ser maior que 0.";
    } else {
        // 🔎 Buscar stock atual
        $stmt = $pdo->prepare("SELECT current_stock FROM materials WHERE id=?");
        $stmt->execute([$material]);
        $mat = $stmt->fetch();

        if (!$mat) {
            $error = "Material não encontrado.";
        } elseif ($type == 'exit' && $mat['current_stock'] == 0) {
            // ⚠️ EXCEÇÃO → Stock = 0 e movimento = saída
            $error = "Não é possível realizar saída. O stock atual é 0!";
        } elseif ($type == 'exit' && $qty > $mat['current_stock']) {
            // ❌ Stock insuficiente
            $error = "Stock insuficiente! Disponível: {$mat['current_stock']}";
        } else {
            try {
                $pdo->beginTransaction();

                // Inserir movimento
                $stmt = $pdo->prepare("INSERT INTO stock_movements (material_id,movement_type,quantity,movement_date,user_id)
                                       VALUES (?,?,?,?,?)");
                $stmt->execute([$material,$type,$qty,date('Y-m-d H:i:s'),$user_id]);

                // Atualizar stock
                if ($type == 'entry') {
                    $pdo->prepare("UPDATE materials SET current_stock = current_stock + ? WHERE id=?")
                        ->execute([$qty,$material]);
                } else {
                    $pdo->prepare("UPDATE materials SET current_stock = current_stock - ? WHERE id=?")
                        ->execute([$qty,$material]);
                }

                $pdo->commit();
                header("Location: movements.php?msg=Movimento+registado");
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Erro: ".$e->getMessage();
            }
        }
    }
}

$materials = $pdo->query("SELECT id,name FROM materials ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Registar Movimento</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      background: linear-gradient(135deg, #d1dae2ff, #8eb0d4ff);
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
    <h1><i class="bi bi-plus-circle"></i> Registar Movimento</h1>

    <?php if (!empty($error)): ?>
      <script>
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          text: '<?= addslashes($error) ?>',
          confirmButtonText: 'OK',
          confirmButtonColor: '#007bff'
        }).then(() => {
          window.location.href = 'movements_add.php';
        });
      </script>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label"> Material:</label>
        <select name="material" class="form-select" required>
          <?php foreach($materials as $m): ?>
            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label"> Tipo de Movimento:</label>
        <select name="movement_type" class="form-select">
          <option value="entry">Entrada</option>
          <option value="exit">Saída</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label"> Quantidade:</label>
        <input type="number" name="quantity" class="form-control" min="1" required>
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
    </form>
    <a href="movements.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
  </div>
</body>
</html>
