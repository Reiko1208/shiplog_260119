<?php
declare(strict_types=1);
header('Content-Type: text/plain; charset=UTF-8');

echo "db_test.php dir: " . __DIR__ . "\n";
echo "db.php exists: " . (file_exists(__DIR__ . '/db.php') ? 'YES' : 'NO') . "\n";
if (file_exists(__DIR__ . '/db.php')) {
  echo "db.php modified: " . date('Y-m-d H:i:s', filemtime(__DIR__ . '/db.php')) . "\n";
}
echo "---- include db.php ----\n";

require_once __DIR__ . '/db.php';

echo "---- included db.php OK ----\n";
echo "DB OK\n";