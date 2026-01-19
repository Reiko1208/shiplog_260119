// ==============================
// エリア → 座標の対応表
// ==============================
const AREA_TO_COORD = {
  "東京湾": { lat: 35.62, lon: 139.78 },
  "相模湾": { lat: 35.15, lon: 139.52 },
  "外房": { lat: 35.10, lon: 140.15 },
  "金沢八景": { lat: 35.3376, lon: 139.6169 },
  "木更津": { lat: 35.3743, lon: 139.9224 },
  "横須賀": { lat: 35.2815, lon: 139.6721 },
  "走水": { lat: 35.2734, lon: 139.7006 },
};

// ==============================
// エリアプルダウンを自動生成（AREA_TO_COORDのキーのみ）
// ==============================
function initAreaSelect() {
  const select = document.getElementById("area");
  if (!select) return;

  // 先頭のプレースホルダー（value=""）があれば残す
  const placeholder = select.querySelector('option[value=""]');

  // 一旦全部消してから、プレースホルダー → エリア一覧の順で再構築
  select.innerHTML = "";
  if (placeholder) {
    select.appendChild(placeholder);
  } else {
    const opt = document.createElement("option");
    opt.value = "";
    opt.disabled = true;
    opt.selected = true;
    opt.textContent = "選択してください";
    select.appendChild(opt);
  }

  // エリア候補を追加（表示順はキーの順）
  Object.keys(AREA_TO_COORD).forEach((areaName) => {
    const opt = document.createElement("option");
    opt.value = areaName;
    opt.textContent = areaName;
    select.appendChild(opt);
  });
}

// ==============================
// 外部API（天気）取得：Open-Meteo（先日付対応）
// ==============================
async function fetchWeatherByArea(area, dayOffset = 0) {
  const coord = AREA_TO_COORD[area];
  if (!coord) throw new Error(`座標未設定のエリアです: ${area}`);

  const url =
    "https://api.open-meteo.com/v1/forecast" +
    `?latitude=${coord.lat}&longitude=${coord.lon}` +
    "&daily=temperature_2m_max,temperature_2m_min,precipitation_probability_max,wind_speed_10m_max" +
    "&timezone=Asia%2FTokyo";

  const res = await fetch(url);
  if (!res.ok) throw new Error(`天気API失敗: ${res.status}`);

  const d = await res.json();

  return {
    date: d?.daily?.time?.[dayOffset],
    tmax: d?.daily?.temperature_2m_max?.[dayOffset],
    tmin: d?.daily?.temperature_2m_min?.[dayOffset],
    pop: d?.daily?.precipitation_probability_max?.[dayOffset],
    windMax: d?.daily?.wind_speed_10m_max?.[dayOffset],
  };
}

// ==============================
// Firebase 読み込み & 初期化
// ==============================
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.13.2/firebase-app.js";
import {
  getFirestore,
  collection,
  addDoc,
  getDocs,
  getDoc, // ✅ 追加（編集ページで1件取得）
  doc,
  updateDoc,
  deleteDoc,
  serverTimestamp,
  query,
  orderBy
} from "https://www.gstatic.com/firebasejs/10.13.2/firebase-firestore.js";

// Firebase 設定
const firebaseConfig = {
  apiKey: "",
  authDomain: "boat-memo-app.firebaseapp.com",
  projectId: "boat-memo-app",
  storageBucket: "boat-memo-app.firebasestorage.app",
  messagingSenderId: "107774366852",
  appId: "1:107774366852:web:a3fa14cb69a5455bbc5ed1"
};

// Firebase 初期化
const app = initializeApp(firebaseConfig);
const db = getFirestore(app);

// 仮ユーザーID（あとで認証の uid に差し替え予定）
const USER_ID = "demo-user";

// Firestore から取ってきた船宿データを保持する配列
let ships = [];
let editingId = null; // 編集中の Firestore ドキュメントID

// ==============================
// URLクエリ取得（add.html?id=... 用）
// ==============================
function getQueryParam(key) {
  const params = new URLSearchParams(location.search);
  return params.get(key);
}

// ==============================
// 編集ページ：Firestoreから1件読み込んでフォームへ反映
// ==============================
async function loadShipToFormById(id) {
  const form = document.getElementById("ship-form");
  if (!form) return;

  try {
    const boatDocRef = doc(db, "users", USER_ID, "boats", id);
    const snap = await getDoc(boatDocRef);

    if (!snap.exists()) {
      alert("編集対象のデータが見つかりませんでした。");
      return;
    }

    const ship = snap.data();

    // エリアselectは先に候補生成されている前提
    document.getElementById("name").value = ship.name || "";
    document.getElementById("area").value = ship.area || "";
    document.getElementById("access").value = ship.access || "";
    document.getElementById("target").value = ship.target || "";
    document.getElementById("season").value = ship.season || "";
    document.getElementById("url").value = ship.url || "";
    document.getElementById("memo").value = ship.memo || "";

    editingId = id;

    const submitBtn = document.querySelector(".form-actions button");
    if (submitBtn) submitBtn.textContent = "更新";
  } catch (e) {
    console.error("編集データの読み込みに失敗しました", e);
    alert("編集データの読み込みに失敗しました。Consoleを確認してください。");
  }
}

// ==============================
// 画面に状態を出す（診断用）
// ==============================
function setListStatus(message) {
  const listEl = document.getElementById("ship-list");
  if (listEl) listEl.textContent = message;
}

// ==============================
// Firestore から一覧を読み込む（強化版：orderBy失敗時はフォールバック）
// ==============================
async function loadShipsFromFirestore() {
  setListStatus("読み込み中...");

  const boatsRef = collection(db, "users", USER_ID, "boats");

  try {
    // まずは createdAt 降順で取得を試す
    const q = query(boatsRef, orderBy("createdAt", "desc"));
    const snapshot = await getDocs(q);

    ships = [];
    snapshot.forEach((docSnap) => {
      ships.push({ id: docSnap.id, ...docSnap.data() });
    });

    console.log("Firestore取得件数(orderByあり):", ships.length, ships);
    renderList();
    return;
  } catch (e) {
    console.warn("orderByで失敗。orderBy無しで再取得します。", e);
  }

  // orderByが原因の可能性があるので、無しで取り直し
  try {
    const snapshot2 = await getDocs(boatsRef);

    ships = [];
    snapshot2.forEach((docSnap) => {
      ships.push({ id: docSnap.id, ...docSnap.data() });
    });

    console.log("Firestore取得件数(orderByなし):", ships.length, ships);
    renderList();
  } catch (e2) {
    console.error("Firestore からの読み込みに失敗しました", e2);
    setListStatus("データの読み込みに失敗しました（Consoleを確認）");
  }
}

// ==============================
// 画面に一覧を描画（編集/削除は常に表示）
// ==============================
function renderList() {
  console.log("renderList呼ばれた。ships.length=", ships.length);

  const listEl = document.getElementById("ship-list");
  if (!listEl) return; // 一覧がないページでは何もしない
  listEl.innerHTML = "";

  if (!ships || ships.length === 0) {
    listEl.textContent = "登録されている船宿はまだありません。";
    return;
  }

  ships.forEach((ship) => {
    const card = document.createElement("article");
    card.className = "ship-card";

    // ===== ヘッダー行（船宿名 + 編集/削除）=====
    const headerRow = document.createElement("div");
    headerRow.className = "ship-card-header";

    const nameEl = document.createElement("h3");
    nameEl.className = "ship-card-name";
    nameEl.textContent = ship.name || "(船宿名なし)";

    const headerActions = document.createElement("div");
    headerActions.className = "ship-card-header-actions";

    // 編集 → add.htmlへ（idを渡す）
    const editBtn = document.createElement("button");
    editBtn.type = "button";
    editBtn.className = "ship-card-edit";
    editBtn.textContent = "編集";
    editBtn.addEventListener("click", () => {
      location.href = `add.html?id=${encodeURIComponent(ship.id)}`;
    });

    // 削除（一覧からもOK）
    const deleteBtn = document.createElement("button");
    deleteBtn.type = "button";
    deleteBtn.className = "ship-card-delete";
    deleteBtn.textContent = "削除";
    deleteBtn.addEventListener("click", () => deleteShip(ship.id));

    // headerActions.appendChild(editBtn);
    // headerActions.appendChild(deleteBtn);

    headerRow.appendChild(nameEl);
    headerRow.appendChild(headerActions);

    // ===== エリア・魚種 =====
    const metaEl = document.createElement("p");
    metaEl.className = "ship-card-meta";
    metaEl.textContent = `エリア：${ship.area || "-"} / 魚種：${ship.target || "-"}`;

    // ===== ▼ 詳細ボタン =====
    const toggleBtn = document.createElement("button");
    toggleBtn.className = "ship-card-toggle";
    toggleBtn.type = "button";
    toggleBtn.textContent = "▼ 詳細";

    // ===== 詳細エリア =====
    const detailEl = document.createElement("div");
    detailEl.className = "ship-card-detail";
    detailEl.style.display = "none";

    detailEl.innerHTML = `
      アクセス：${ship.access || "-"}<br>
      シーズン：${ship.season || "-"}<br>
      URL：${
        ship.url
          ? `<a href="${ship.url}" target="_blank" rel="noopener noreferrer">${ship.url}</a>`
          : "-"
      }<br>
      メモ：${ship.memo || "-"}<br>
    `;

    // ===== 口コミリンク =====
    // PHPのDB連携
const shipNameParam = encodeURIComponent((ship.name || "").trim());
detailEl.insertAdjacentHTML(
  "beforeend",
  `
  <div style="margin-top:12px;">
    <a href="read.php?ship_name=${shipNameParam}">
      口コミを見る
    </a>
    &nbsp;｜&nbsp;
    <a href="post.php?ship_name=${shipNameParam}">
      口コミを書く
    </a>
  </div>
  `
);

    // ===== 詳細内：天気ボタン（今日/明日/明後日） =====
    const weatherBox = document.createElement("div");
    weatherBox.className = "weather-box";
    weatherBox.style.marginTop = "8px";
    weatherBox.style.fontSize = "14px";

    async function showWeather(label, offset) {
      const area = (ship.area || "").trim();
      weatherBox.textContent = "天気取得中...";

      try {
        const w = await fetchWeatherByArea(area, offset);
        weatherBox.innerHTML = `
          <div><strong>${area}</strong>｜${label}の予報</div>
          <div>日付：${w.date ?? "-"}</div>
          <div>最高/最低：${w.tmax ?? "-"} ℃ / ${w.tmin ?? "-"} ℃</div>
          <div>降水確率：${w.pop ?? "-"} %</div>
          <div>最大風速：${w.windMax ?? "-"} m/s</div>
        `;
      } catch (e) {
        console.error("天気取得エラー", e);
        if (!AREA_TO_COORD[area]) {
          weatherBox.textContent = `このエリア（${area}）の座標が未設定です（AREA_TO_COORDに追加してね）`;
        } else {
          weatherBox.textContent = "天気の取得に失敗しました（通信/CORS/URLを確認）";
        }
      }
    }

    function createWeatherBtn(label, offset) {
      const btn = document.createElement("button");
      btn.className = "btn-weather";
      btn.type = "button";
      btn.textContent = label;
      btn.addEventListener("click", () => showWeather(label, offset));
      return btn;
    }

    const weatherBtnToday = createWeatherBtn("今日", 0);
    const weatherBtnTomorrow = createWeatherBtn("明日", 1);
    const weatherBtnAfterTomorrow = createWeatherBtn("明後日", 2);

    detailEl.appendChild(document.createElement("br"));
    detailEl.appendChild(weatherBtnToday);
    detailEl.appendChild(weatherBtnTomorrow);
    detailEl.appendChild(weatherBtnAfterTomorrow);
    detailEl.appendChild(weatherBox);

    // ===== 詳細の開閉（開いたら今日を自動表示） =====
    toggleBtn.addEventListener("click", async () => {
      const isHidden = detailEl.style.display === "none";
      detailEl.style.display = isHidden ? "block" : "none";
      toggleBtn.textContent = isHidden ? "▲ 閉じる" : "▼ 詳細";

      if (isHidden) {
        await showWeather("今日", 0);
      }
    });

    // ===== カード構築 =====
    card.appendChild(headerRow);
    card.appendChild(metaEl);
    card.appendChild(toggleBtn);
    card.appendChild(detailEl);

    listEl.appendChild(card);
  });
}

// ==============================
// フォーム送信（新規追加 or 編集）
// ==============================
async function handleSubmit(event) {
  event.preventDefault();

  const nameEl = document.getElementById("name");
  const areaEl = document.getElementById("area");
  const accessEl = document.getElementById("access");
  const targetEl = document.getElementById("target");
  const seasonEl = document.getElementById("season");
  const urlEl = document.getElementById("url");
  const memoEl = document.getElementById("memo");

  const name = (nameEl?.value ?? "").trim();
  const area = (areaEl?.value ?? "").trim();
  const access = (accessEl?.value ?? "").trim();
  const target = (targetEl?.value ?? "").trim();
  const season = (seasonEl?.value ?? "").trim();
  const url = (urlEl?.value ?? "").trim();
  const memo = (memoEl?.value ?? "").trim();

  if (!name || !area || !target) {
    alert("船宿名・エリア・魚種は必須です。");
    return;
  }

  if (!AREA_TO_COORD[area]) {
    alert("エリアが未登録です。プルダウンから選択してください。");
    return;
  }

  try {
    if (editingId === null) {
      // 新規追加
      const boatsRef = collection(db, "users", USER_ID, "boats");
      await addDoc(boatsRef, {
        name,
        area,
        access,
        target,
        season,
        url,
        memo,
        createdAt: serverTimestamp(),
        updatedAt: serverTimestamp()
      });
      alert("船宿を登録しました！");
    } else {
      // 更新
      const boatDocRef = doc(db, "users", USER_ID, "boats", editingId);
      await updateDoc(boatDocRef, {
        name,
        area,
        access,
        target,
        season,
        url,
        memo,
        updatedAt: serverTimestamp()
      });
      alert("船宿を更新しました！");
      editingId = null;

      const submitBtn = document.querySelector(".form-actions button");
      if (submitBtn) submitBtn.textContent = "保存";
    }

    resetForm();
    initAreaSelect();

    // 登録/編集ページ（一覧がない）なら一覧へ戻す
    if (!document.getElementById("ship-list")) {
      location.href = "index.php";
      return;
    }

    await loadShipsFromFirestore();
  } catch (e) {
    console.error("保存時にエラーが発生しました", e);
    alert("保存に失敗しました。時間をおいてもう一度お試しください。");
  }
}

// ==============================
// フォームを初期状態に戻す
// ==============================
function resetForm() {
  const form = document.getElementById("ship-form");
  if (form) form.reset();
}

// ==============================
// 削除
// ==============================
async function deleteShip(id) {
  const ok = confirm("この船宿を削除しますか？");
  if (!ok) return;

  try {
    const boatDocRef = doc(db, "users", USER_ID, "boats", id);
    await deleteDoc(boatDocRef);

    // 一覧ページなら再描画
    if (document.getElementById("ship-list")) {
      await loadShipsFromFirestore();
    }
  } catch (e) {
    console.error("削除時にエラーが発生しました", e);
    alert("削除に失敗しました。");
  }
}

// ==============================
// 初期化（ページ判定対応版）
// ==============================
function init() {
  const form = document.getElementById("ship-form");
  const listEl = document.getElementById("ship-list");

  // フォームがあるページ（登録/編集ページ）
  if (form) {
    initAreaSelect();
    form.addEventListener("submit", handleSubmit);

    // ✅ add.html?id=... なら編集として読み込み
    const id = getQueryParam("id");
    if (id) {
      loadShipToFormById(id);
    }
  }

  // 一覧があるページ（index.php）
  if (listEl) {
    listEl.textContent = "読み込み中...";
    loadShipsFromFirestore();
  }
}

document.addEventListener("DOMContentLoaded", init);