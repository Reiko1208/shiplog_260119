<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

$shipName = trim((string)($_GET['ship_name'] ?? ''));
if ($shipName === '') {
  exit('ship_name is required. 例: read.php?ship_name=平井丸');
}

// 一覧
$sqlList = "SELECT id, score, comment, created_at
            FROM reviews
            WHERE ship_name = :ship_name
            ORDER BY created_at DESC, id DESC";
$stmt = $pdo->prepare($sqlList);
$stmt->execute([':ship_name' => $shipName]);
$rows = $stmt->fetchAll();

// 集計（平均点＆件数）
$sqlAgg = "SELECT COUNT(*) AS cnt, AVG(score) AS avg_score
           FROM reviews
           WHERE ship_name = :ship_name";
$stmt2 = $pdo->prepare($sqlAgg);
$stmt2->execute([':ship_name' => $shipName]);
$agg = $stmt2->fetch();

$cnt = (int)($agg['cnt'] ?? 0);
$avgScore = $agg['avg_score'] !== null ? (float)$agg['avg_score'] : null;

function h(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function stars(int $score): string {
  $score = max(1, min(5, $score));
  return str_repeat('★', $score) . str_repeat('☆', 5 - $score);
}

function formatAvg(?float $avg): string {
  if ($avg === null) return '-';
  return number_format($avg, 1);
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>口コミ一覧 | ShipLog</title>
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
    .container{ max-width: 880px; margin: 0 auto; }

    .glass{
      background: rgba(255,255,255,0.14);
      border: 1px solid rgba(255,255,255,0.22);
      border-radius: 18px;
      padding: 18px;
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    }

    .header{
      display:flex;
      gap:12px;
      align-items: flex-start;
      justify-content: space-between;
      flex-wrap: wrap;
      margin-bottom: 14px;
    }
    h1{ font-size: 20px; margin:0 0 6px 0; letter-spacing: 0.02em; }
    .ship-name{ font-size: 16px; opacity: 0.95; margin:0; }

    .summary{
      display:flex;
      gap:12px;
      align-items:center;
      flex-wrap: wrap;
      justify-content: flex-end;
    }
    .pill{
      display:inline-flex;
      gap:10px;
      align-items:center;
      padding: 10px 12px;
      border-radius: 14px;
      border: 1px solid rgba(255,255,255,0.22);
      background: rgba(255,255,255,0.10);
      font-weight: 600;
    }
    .pill small{ opacity:0.9; font-weight: 500; }
    .avg{ font-size: 18px; }
    .stars{ font-size: 18px; letter-spacing: 0.06em; white-space: nowrap; }

    .actions{
      display:flex;
      gap:10px;
      margin: 14px 0 0;
      flex-wrap: wrap;
    }
    .btn{
      display:inline-block;
      padding: 10px 14px;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 700;
      color:#fff;
      border: 1px solid rgba(255,255,255,0.25);
      background: rgba(255,255,255,0.14);
    }
    .btn:hover{ background: rgba(255,255,255,0.22); }

    .list{
      margin-top: 14px;
      display:flex;
      flex-direction: column;
      gap: 12px;
    }
    .review-card{
      border-radius: 16px;
      padding: 14px;
      border: 1px solid rgba(255,255,255,0.18);
      background: rgba(255,255,255,0.10);
    }
    .review-top{
      display:flex;
      align-items:center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
      margin-bottom: 8px;
    }
    .score{
      display:flex;
      gap: 10px;
      align-items: center;
      font-weight: 800;
    }
    .score .num{ opacity: 0.95; }
    .review-date{ opacity: 0.85; font-size: 12px; }
    .comment{
      white-space: pre-wrap;
      line-height: 1.6;
      opacity: 0.95;
    }

    .review-actions{
      margin-top: 10px;
      display:flex;
      gap: 10px;
      justify-content: flex-end;
      flex-wrap: wrap;
    }
    .btn-mini{
      padding: 8px 12px;
      border-radius: 12px;
      border: 1px solid rgba(255,255,255,0.22);
      background: rgba(255,255,255,0.12);
      color:#fff;
      font-weight: 700;
      text-decoration:none;
      cursor:pointer;
    }
    .btn-mini:hover{ background: rgba(255,255,255,0.20); }
    .btn-danger{
      border-color: rgba(255,80,80,0.45);
      background: rgba(255,80,80,0.14);
    }
    .btn-danger:hover{ background: rgba(255,80,80,0.22); }

    .empty{ opacity: 0.9; padding: 18px 0 6px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="glass">
      <div class="header">
        <div>
          <h1>口コミ一覧</h1>
          <p class="ship-name">船宿：<?= h($shipName) ?></p>
        </div>

        <div class="summary">
          <div class="pill">
            <small>平均</small>
            <span class="avg"><?= h(formatAvg($avgScore)) ?></span>
            <small>/ 5</small>
          </div>
          <div class="pill">
            <small>件数</small>
            <span class="avg"><?= $cnt ?></span>
          </div>
        </div>
      </div>

      <div class="actions">
        <a class="btn" href="post.php?ship_name=<?= urlencode($shipName) ?>">口コミを書く</a>
        <a class="btn" href="index.php">船宿一覧へ戻る</a>
      </div>

      <?php if (!$rows): ?>
        <div class="empty">まだ口コミがありません。</div>
      <?php else: ?>
        <div class="list">
          <?php foreach ($rows as $r): ?>
            <?php $s = (int)$r['score']; ?>
            <div class="review-card">
              <div class="review-top">
                <div class="score">
                  <span class="stars"><?= h(stars($s)) ?></span>
                  <span class="num"><?= $s ?>/5</span>
                </div>
                <div class="review-date"><?= h((string)$r['created_at']) ?></div>
              </div>

              <div class="comment"><?= h((string)$r['comment']) ?></div>

              <div class="review-actions">
                <a class="btn-mini" href="edit.php?id=<?= (int)$r['id'] ?>">編集</a>
                <form action="delete.php" method="POST" style="margin:0;">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <input type="hidden" name="ship_name" value="<?= h($shipName) ?>">
                  <button class="btn-mini btn-danger" type="submit"
                    onclick="return confirm('この口コミを削除しますか？');">削除</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
