<?php
// read.php
function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$file = __DIR__ . '/data/ship_reviews.csv';
$shipFilter = trim($_GET['ship'] ?? '');

$rows = [];
if (file_exists($file) && filesize($file) > 0) {
  $fp = fopen($file, 'r');
  if ($fp) {
    $header = fgetcsv($fp);
    while (($data = fgetcsv($fp)) !== false) {
      $row = array_combine($header, $data);
      if ($shipFilter !== '' && $row['ship'] !== $shipFilter) continue;
      $rows[] = $row;
    }
    fclose($fp);
  }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>ShipLog｜口コミ一覧</title>
</head>
<body>
  <h1>口コミ一覧<?= $shipFilter !== '' ? '（船宿：'.h($shipFilter).'）' : '' ?></h1>

  <p>
    <a href="post.php<?= $shipFilter !== '' ? '?ship='.urlencode($shipFilter) : '' ?>">＋ 新規入力</a>
    ｜ <a href="read.php">全件表示</a>
  </p>

  <?php if (count($rows) === 0): ?>
    <p>データがありません。</p>
  <?php else: ?>
    <table border="1" cellpadding="6">
      <tr>
        <th>日時</th>
        <th>船宿</th>
        <th>名前</th>
        <th>点数</th>
        <th>問い（複数）</th>
      </tr>

      <?php foreach ($rows as $r): ?>
        <?php $q = str_replace(' | ', "\n", $r['questions']); ?>
        <tr>
          <td><?= h($r['time']) ?></td>
          <td><?= h($r['ship']) ?></td>
          <td><?= h($r['name']) ?></td>

          <td><?= h($r['rating']) ?></td>
          <td><?= nl2br(h($q)) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</body>
</html>