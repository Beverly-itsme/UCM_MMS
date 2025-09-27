<?php
$host = "localhost";          // se for no mesmo PC
$port = 3307; 
$dbname = "ucm_mms";
$user = "root";  // substitui pelo utilizador que usas no MySQL externo
$pass = "Beverly";    // substitui pela senha que definiste
//$charset = 'utf8mb4';
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Ligação OK!";
} catch (PDOException $e) {
    die("Erro de ligação: " . $e->getMessage());
}