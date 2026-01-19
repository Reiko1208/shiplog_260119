

<?php
// db.php（さくらサーバ用）
declare(strict_types=1);

$DB_HOST = 'mysql80.knc1212.sakura.ne.jp';
$DB_NAME = 'knc1212_shiplog';
$DB_USER = 'knc1212_shiplog';
$DB_PASS = 'r29912991';

$dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";

try {
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);
} catch (PDOException $e) {
  exit('DB connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

