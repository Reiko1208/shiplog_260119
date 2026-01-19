<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>船宿メモアプリ</title>

  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="app">

    <!-- ヘッダー -->
 <header class="app-header">
  <div class="header-left">
    <img class="shiplog" src="image.img/shiplog.png" alt="">
  </div>
</header>

    <!-- メインコンテンツ -->
    <main>

      <!-- 入力フォームエリア（①：一覧画面から一旦外す） -->
      <!--
      <section class="form-section">
        <h2>船宿を登録する</h2>

        <form id="ship-form">

          <fieldset class="form-block">
            <legend>基本情報</legend>

            <div class="form-row two-col">
              <div>
                <label for="name">船宿名</label>
                <input type="text" id="name" name="name" required>
              </div>

              <div>
                <label for="area">エリア</label>
                <select id="area" name="area" required>
                  <option value="" disabled selected>選択してください</option>
                </select>
              </div>
            </div>

            <div class="form-row two-col">
              <div>
                <label for="access">アクセス</label>
                <input type="text" id="access" name="access">
              </div>

              <div>
                <label for="target">魚種</label>
                <input type="text" id="target" name="target" required>
              </div>
            </div>

            <div class="form-row">
              <label for="season">シーズン</label>
              <input type="text" id="season" name="season">
            </div>

            <div class="form-row">
              <label for="url">URL</label>
              <input type="url" id="url" name="url">
            </div>
          </fieldset>

          <fieldset class="form-block">
            <legend>メモ</legend>

            <div class="form-row">
              <label for="memo"></label>
              <textarea id="memo" name="memo" rows="3"></textarea>
            </div>
          </fieldset>

          <div class="form-actions">
            <button type="submit">保存</button>
          </div>

        </form>
      </section>
      -->

      <!-- 船宿リストエリア -->
      <section class="list-section">
        
        <div id="ship-list"></div>
      </section>

    </main>

  </div>

  <!-- ✅ 船宿カードのテンプレ（JSでcloneして使う） -->
  <template id="ship-card-template">
    <article class="ship-card">
      <h3 class="ship-card-name">船宿名</h3>
      <p class="ship-card-meta">エリア： / 魚種：</p>

      <div class="ship-card-actions">
        <button class="ship-card-toggle" type="button">▼ 詳細</button>

        <button class="btn-weather" type="button" data-area="">
          天気を見る
        </button>
      </div>

      <div class="weather-box"></div>

      <div class="ship-card-detail">
        アクセス：<span class="ship-card-access"></span><br>
        URL：<a class="ship-card-url" href="#" target="_blank" rel="noopener noreferrer">リンク</a><br>
        シーズン：<span class="ship-card-season"></span><br>
        メモ：<span class="ship-card-memo"></span><br>
        <div class="ship-card-edit-actions">
          <button class="ship-card-edit" type="button">編集</button>
          <button class="ship-card-delete" type="button">削除</button>
        </div>
      </div>
    </article>
  </template>

  <script type="module" src="main.js"></script>
</body>
</html>