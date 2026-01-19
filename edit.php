<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

function h(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) exit('id is required. 例: edit.php?id=1');

// 対象レビュー取得
$stmt = $pdo->prepare("SELECT id, ship_name, score, comment, created_at FROM reviews WHERE id = :id");
$stmt->execute([':id' => $id]);
$r = $stmt->fetch();
if (!$r) exit('データが見つかりません');

$shipName = (string)$r['ship_name'];
$score = (int)$r['score'];
$comment = (string)$r['comment'];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>口コミ編集 | ShipLog</title>
  <style>
    body{
      margin:0;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Noto Sans JP", sans-serif;
      color:#fff;
      background: #0b1b2a;
      min-height:100vh;
      padding: 28px 16px 40px;
      box-sizing: border-box;
    }
    .container{ max-width: 720px; margin:0 auto; }
    .glass{
      background: rgba(255,255,255,0.14);
      border: 1px solid rgba(255,255,255,0.22);
      border-radius: 18px;
      padding: 18px 18px;
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    }
    h1{ font-size:20px; margin:0 0 10px 0; }
    .ship-name{ opacity:.95; margin:0 0 16px 0; }
    label{ display:block; margin: 12px 0 6px; font-weight:700; }
    select, textarea{
      width: 100%;
      border-radius: 12px;
      border: 1px solid rgba(255,255,255,0.22);
      background: rgba(255,255,255,0.10);
      color:#fff;
      padding: 10px 12px;
      box-sizing: border-box;
      outline: none;
    }
    textarea{ min-height: 140px; resize: vertical; }
    .actions{ margin-top: 14px; display:flex; gap:10px; flex-wrap:wrap; }
    .btn{
      display:inline-block;
      padding: 10px 14px;
      border-radius: 12px;
      text-decoration:none;
      font-weight: 800;
      color:#fff;
      border: 1px solid rgba(255,255,255,0.25);
      background: rgba(255,255,255,0.14);
      cursor:pointer;
    }
    .btn:hover{ background: rgba(255,255,255,0.22); }
  </style>
</head>
<body>
  <div class="container">
    <div class="glass">
      <h1>口コミ編集</h1>
      <p class="ship-name">船宿：<?= h($shipName) ?></p>

      <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?= (int)$id ?>">
        <input type="hidden" name="ship_name" value="<?= h($shipName) ?>">

        <label>点数（1〜5）</label>
        <select name="score" required>
          <?php for ($i=1; $i<=5; $i++): ?>
            <option value="<?= $i ?>" <?= ($i === $score) ? 'selected' : '' ?>><?= $i ?></option>
          <?php endfor; ?>
        </select>

        <label>口コミ</label>
        <textarea name="comment" required><?= h($comment) ?></textarea>

        <div class="actions">
          <button class="btn" type="submit">更新する</button>
          <a class="btn" href="read.php?ship_name=<?= urlencode($shipName) ?>">一覧へ戻る</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>