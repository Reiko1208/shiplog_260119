<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

$id = (int)($_POST['id'] ?? 0);
$shipName = trim((string)($_POST['ship_name'] ?? ''));

if ($id <= 0) exit('id is required');

$stmt = $pdo->prepare("DELETE FROM reviews WHERE id = :id");
$stmt->execute([':id' => $id]);

if ($shipName !== '') {
  header('Location: read.php?ship_name=' . urlencode($shipName));
} else {
  header('Location: index.php');
}
exit;