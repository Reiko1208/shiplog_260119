<?php
declare(strict_types=1);

header('Content-Type: text/plain; charset=UTF-8');

$dbPath = __DIR__ . '/db.php';

echo "host_check.php OK\n";
echo "current dir: " . __DIR__ . "\n";
echo "db.php exists: " . (file_exists($dbPath) ? "YES" : "NO") . "\n";

if (!file_exists($dbPath)) {
  exit("db.php が同じフォルダにありません。/shiplog/ に db.php を置いてください。\n");
}

echo "db.php modified: " . date('Y-m-d H:i:s', filemtime($dbPath)) . "\n";

// db.phpの中から HOST/DB/USER を読み取る（パスワードは絶対出さない）
$src = file_get_contents($dbPath);

function pick($src, $varName) {
  // 例: $DB_HOST = '...'; を抜く（シングル/ダブル両対応）
  $pattern = '/\\$' . preg_quote($varName, '/') . '\\s*=\\s*[\'"]([^\'"]+)[\'"]\\s*;/';
  if (preg_match($pattern, $src, $m)) return $m[1];
  return "(not found)";
}

echo "DB_HOST in db.php: " . pick($src, "DB_HOST") . "\n";
echo "DB_NAME in db.php: " . pick($src, "DB_NAME") . "\n";
echo "DB_USER in db.php: " . pick($src, "DB_USER") . "\n";