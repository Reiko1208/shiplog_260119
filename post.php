<?php
declare(strict_types=1);

$shipName = trim((string)($_GET['ship_name'] ?? ''));
if ($shipName === '') {
  exit('ship_name is required. 例: post.php?ship_name=平井丸');
}

function h(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>口コミを書く | ShipLog</title>
  <style>
    body{
      margin:0;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Noto Sans JP", sans-serif;
      color:#fff;
      background:#0b1b2a;
      min-height:100vh;
      padding: 28px 16px 40px;
      box-sizing: border-box;
    }
    .container{ max-width: 720px; margin: 0 auto; }

    .glass{
      background: rgba(255,255,255,0.14);
      border: 1px solid rgba(255,255,255,0.22);
      border-radius: 18px;
      padding: 18px;
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    }

    h1{
      font-size: 20px;
      margin:0 0 10px 0;
      letter-spacing: 0.02em;
    }
    .ship{
      margin:0 0 16px 0;
      opacity: 0.95;
    }

    .form{
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-top: 6px;
    }

    label{
      font-weight: 700;
      display:block;
      margin-bottom: 8px;
    }

    .field{
      background: rgba(255,255,255,0.10);
      border: 1px solid rgba(255,255,255,0.18);
      border-radius: 14px;
      padding: 12px;
    }

    select, textarea{
      width: 100%;
      box-sizing: border-box;
      border: 0;
      outline: none;
      border-radius: 12px;
      padding: 12px;
      font-size: 14px;
      color: #fff;
      background: rgba(255,255,255,0.10);
    }

    textarea{
      min-height: 140px;
      resize: vertical;
      line-height: 1.6;
    }

    /* selectの矢印がOSで見えにくい場合の保険 */
    select{
      appearance: none;
      -webkit-appearance: none;
      background-image:
        linear-gradient(45deg, transparent 50%, rgba(255,255,255,0.85) 50%),
        linear-gradient(135deg, rgba(255,255,255,0.85) 50%, transparent 50%);
      background-position:
        calc(100% - 18px) calc(50% - 3px),
        calc(100% - 12px) calc(50% - 3px);
      background-size: 6px 6px, 6px 6px;
      background-repeat: no-repeat;
      padding-right: 34px;
    }

    .hint{
      margin-top: 8px;
      font-size: 12px;
      opacity: 0.9;
    }

    .actions{
      display:flex;
      gap:10px;
      flex-wrap: wrap;
      margin-top: 8px;
    }

    .btn{
      display:inline-block;
      padding: 12px 14px;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 800;
      color:#fff;
      border: 1px solid rgba(255,255,255,0.25);
      background: rgba(255,255,255,0.14);
      cursor: pointer;
    }
    .btn:hover{ background: rgba(255,255,255,0.22); }

    .btn-primary{
      border-color: rgba(255,255,255,0.35);
      background: rgba(255,255,255,0.18);
    }

    .footer-links{
      margin-top: 12px;
      display:flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .link{
      color:#fff;
      opacity: 0.95;
      text-decoration: underline;
      text-underline-offset: 3px;
    }
    .link:hover{ opacity: 1; }

  </style>
</head>
<body>
  <div class="container">
    <div class="glass">
      <h1>口コミを書く</h1>
      <p class="ship">船宿：<?= h($shipName) ?></p>

      <form class="form" action="write.php" method="POST">
        <input type="hidden" name="ship_name" value="<?= h($shipName) ?>">

        <div class="field">
          <label for="score">点数（1〜5）</label>
          <select id="score" name="score" required>
            <option value="" selected disabled>選択してください</option>
            <?php for ($i=1; $i<=5; $i++): ?>
              <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
          </select>
          <div class="hint">迷ったら：3=ふつう / 4=また行きたい / 5=神</div>
        </div>

        <div class="field">
          <label for="comment">口コミ</label>
          <textarea id="comment" name="comment" required placeholder="例：船長が丁寧で初心者でも安心。トイレ綺麗。帰港後に港で捌きサービスがあって助かった！"></textarea>
          <div class="hint">具体例（魚種・時期・混雑・快適さ）があると伝わりやすい</div>
        </div>

        <div class="actions">
          <button class="btn btn-primary" type="submit">送信</button>
          <a class="btn" href="read.php?ship_name=<?= urlencode($shipName) ?>">口コミを見る</a>
          <a class="btn" href="index.php">船宿一覧へ戻る</a>
        </div>
      </form>

      <div class="footer-links">
        <a class="link" href="read.php?ship_name=<?= urlencode($shipName) ?>">この船宿の口コミ一覧へ</a>
      </div>
    </div>
  </div>
</body>
</html>