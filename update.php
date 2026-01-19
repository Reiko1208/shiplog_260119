<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

$id = (int)($_POST['id'] ?? 0);
$shipName = trim((string)($_POST['ship_name'] ?? ''));
$score = (int)($_POST['score'] ?? 0);
$comment = trim((string)($_POST['comment'] ?? ''));

if ($id <= 0) exit('id is required');
if ($shipName === '') exit('ship_name is required');
if ($score < 1 || $score > 5) exit('score must be 1..5');
if ($comment === '') exit('comment is required');

$stmt = $pdo->prepare("UPDATE reviews SET score = :score, comment = :comment WHERE id = :id");
$stmt->execute([
  ':score' => $score,
  ':comment' => $comment,
  ':id' => $id,
]);

header('Location: read.php?ship_name=' . urlencode($shipName));
exit;
