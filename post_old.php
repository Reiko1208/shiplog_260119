<?php
// post.php
$ship = isset($_GET['ship']) ? trim($_GET['ship']) : '';
$ship = htmlspecialchars($ship, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>ShipLog｜口コミアンケート入力</title>
</head>
<body>
  <h1>口コミアンケート入力</h1>

  <form action="write.php" method="post">
    <p>
      船宿名：<br>
      <input type="text" name="ship" value="<?= $ship ?>" required>
    </p>

    <p>
      名前：<br>
      <input type="text" name="name" required>
    </p>

    <p>
      Email：<br>
      <input type="email" name="email" required>
    </p>

    <p>
      点数評価：<br>
      <select name="rating" required>
        <option value="" disabled selected>選択してください</option>
        <option value="5">5（最高）</option>
        <option value="4">4</option>
        <option value="3">3</option>
        <option value="2">2</option>
        <option value="1">1（最低）</option>
      </select>
    </p>

    <p>
      聞きたい問い（複数OK：1行=1つ）：<br>
      <textarea name="questions" rows="6" required
        placeholder="例：
初心者でも釣れますか？
レンタルは何がありますか？
トイレは綺麗ですか？"></textarea>
    </p>

    <button type="submit">送信</button>
  </form>

  <p><a href="read.php">一覧を見る</a></p>
</body>
</html>