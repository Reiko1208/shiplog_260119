<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

$shipName = trim((string)($_POST['ship_name'] ?? ''));
$scoreRaw = $_POST['score'] ?? '';
$comment  = trim((string)($_POST['comment'] ?? ''));

// validate
$errors = [];

if ($shipName === '') $errors[] = 'ship_name is required.';
if ($comment === '') $errors[] = 'comment is required.';

if ($scoreRaw === '' || !ctype_digit((string)$scoreRaw)) {
  $errors[] = 'score must be an integer.';
} else {
  $score = (int)$scoreRaw;
  if ($score < 1 || $score > 5) $errors[] = 'score must be between 1 and 5.';
}

if ($errors) {
  http_response_code(400);
  echo "入力エラー：<br>";
  foreach ($errors as $e) echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8') . "<br>";
  exit;
}

// insert
$sql = "INSERT INTO reviews (ship_name, score, comment) VALUES (:ship_name, :score, :comment)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
  ':ship_name' => $shipName,
  ':score'     => $score,
  ':comment'   => $comment,
]);

header('Location: read.php?ship_name=' . urlencode($shipName));
exit;