<?php
// write.php

$ship = trim($_POST['ship'] ?? '');
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$rating = trim($_POST['rating'] ?? '');
$questionsRaw = trim($_POST['questions'] ?? '');

if ($ship === '' || $name === '' || $email === '' || $rating === '' || $questionsRaw === '') {
  exit('未入力項目があります。post.php からやり直してください。');
}

$ratingNum = (int)$rating;
if ($ratingNum < 1 || $ratingNum > 5) {
  exit('点数が不正です。');
}

// 1行=1問として整形（空行除去）
$lines = preg_split("/\r\n|\n|\r/", $questionsRaw);
$qs = [];
foreach ($lines as $ln) {
  $ln = trim($ln);
  if ($ln !== '') $qs[] = $ln;
}
// CSV内で扱いやすいように " | " で結合
$questionsJoined = implode(' | ', $qs);

$time = date('Y-m-d H:i:s');

$dir = __DIR__ . '/data';
$file = $dir . '/ship_reviews.csv';

if (!is_dir($dir)) {
  mkdir($dir, 0777, true);
}

$needsHeader = !file_exists($file) || filesize($file) === 0;

$fp = fopen($file, 'a');
if (!$fp) exit('保存ファイルを開けませんでした（権限/パス確認）');

flock($fp, LOCK_EX);

if ($needsHeader) {
  fputcsv($fp, ['time', 'ship', 'name', 'email', 'rating', 'questions']);
}

fputcsv($fp, [$time, $ship, $name, $email, $ratingNum, $questionsJoined]);

flock($fp, LOCK_UN);
fclose($fp);

// 船宿で絞った一覧へ
header('Location: read.php?ship=' . urlencode($ship));
exit;