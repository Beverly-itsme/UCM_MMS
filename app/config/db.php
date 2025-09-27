<?php
function db() {
    static $pdo;
    if ($pdo) return $pdo;

    $host = 'localhost'; // e.g. db4free.net or IP
    $port = '3307';                     // usually 3306
    $db   = 'ucm_mms';                  // your database name
    $user = 'root';             // your DB username
    $pass = 'Beverly';             // your DB password
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    } catch (PDOException $e) {
        die("DB connection failed: " . $e->getMessage());
    }
}
