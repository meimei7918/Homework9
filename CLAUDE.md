# CLAUDE.md — WebGIS 課程資料庫

> 給 AI（Claude Code、Codex、Cursor…）與未來的我看的專案規則。
> **動手前先讀完；做完一定要跑 `python3 scripts/check.py`，顯示「✓ 全部通過」才算完成。**

網站：<https://meimei7918.github.io/Homework9/>

---

## 1. 專案目的

臺大地理系 115-1 WebGIS 課程的個人筆記網站。使用者（我）每週會丟進來四種原始資料，AI 依本文件把它們變成網站上的六種內容：

| 我給的原始資料 | 網站上產生的內容 | type | 代表色 |
|---|---|---|---|
| 老師講義 **PDF** | **講義筆記**：AI 改寫的重點整理（不是我的筆記） | `lecture` | 藍綠 `--lecture` |
| 老師講義 PDF | **課後練習**：選擇題＋實作題＋參考解答 | `practice` | 紅 `--practice` |
| 老師 demo **ZIP** | **範例程式**：可在網頁上執行、看原始碼、下載 | `code` | 赭 `--code` |
| 我的筆記：**PDF / 網址 / 直接貼上的文字** | **我的筆記**：我自己的版本 | `note` | 苔綠 `--note` |
| 我的作業 **ZIP** | **我的作業**：作品原檔（可執行、看原始碼、下載）＋ AI 整理的使用方式與檢查結果 | `homework` | 紫 `--homework` |
| （講義筆記裡的連結自動彙整） | **資源總表** `resources.html` | — | 靛藍 `--resource` |

讀者是我和同學：要能**依週次找到東西、看懂、動手練習**。

---

## 2. 技術限制（不可違反）

- **純靜態網站**：HTML / CSS / 原生 JavaScript。**不用**框架、npm、建置步驟。GitHub Pages 從 `main` 根目錄發布。
- 網站本身允許的外部資源（不要新增）：Google Fonts（Noto Sans TC、Noto Serif TC、JetBrains Mono）、highlight.js `11.9.0`（jsDelivr）。
- `code/demos/` 裡老師的範例**保留它原本引用的 CDN**（OpenLayers、jQuery、Bootstrap…），只做第 9.2 節列出的必要修正。
- 練習題的參考解答若用 OpenLayers，統一寫 `ol@v10.11.0` 的 CDN 全域寫法（`new ol.Map`），**不用** `import`。
- 一律用**相對路徑**（網站在 `/Homework9/` 子路徑下，`/xxx` 開頭會壞掉）。
- 改了 `style.css` 或 `site.js` 時，把所有 HTML（含 templates/）引用處的 `?v=` 版本號換新（例如 `?v=20261120a`），避免瀏覽器讀到舊快取。
- 本機預覽：專案根目錄執行 `python3 -m http.server 8000`，開 <http://localhost:8000>。不要直接雙擊 HTML。

---

## 3. 目錄結構

```
.
├── CLAUDE.md / AGENTS.md / README.md
├── CHANGELOG.md            修改紀錄：每一輪需求、修改與決定
├── index.html              首頁：週次卡片＋搜尋＋類型篩選（由 site.js 產生）
├── resources.html          資源總表（由 site.js 從 catalog 彙整）
├── .nojekyll
├── data/catalog.json       ★ 唯一真相來源：週次、所有頁面的標題／標籤／摘要／資源／demo 清單
├── lectures/               講義筆記  wNN-slug.html
├── practice/               課後練習  wNN-slug.html
├── code/                   範例程式頁 wNN-slug.html
│   └── demos/              老師的 demo 原檔
│       ├── wNN-slug/       解壓後的資料夾（結構照原樣）
│       └── wNN-slug.zip    同一包重新壓縮，供整包下載
├── notes/                  我的筆記  wNN-slug.html
├── homework/               我的作業  wNN-slug.html
│   └── files/              作業原檔
│       ├── wNN-slug/       解壓後的資料夾（結構照原樣）
│       └── wNN-slug.zip    同一包重新壓縮，供整包下載
├── assets/
│   ├── css/style.css       全站唯一樣式表
│   ├── js/site.js          全站唯一共用腳本
│   └── files/              我同意公開的檔案（例如我自己的筆記 PDF）
├── templates/              lecture / practice / code / note / homework 五種模板
└── scripts/
    ├── new.py              建頁＋登錄 catalog
    ├── annotate.py         在 demo 原檔插入【說明】註解（只加註解行，不改程式）
    └── check.py            規則檢查
```

不要新增其他頂層資料夾或內容類型；真的需要先問我，並同步更新本文件、`site.js` 的 `TYPES`、`check.py` 的 `FOLDERS` / `SECTIONS`、`new.py`。

---

## 4. 命名規則

| 東西 | 格式 | 例子 |
|---|---|---|
| 頁面檔名 | `w{兩位數週次}-{slug}.html` | `w05-openlayers-basics.html` |
| slug | 英文小寫、數字、連字號；描述主題 | `gis-data-model`、`basic-map` |
| id | `w{NN}-{type}-{slug}` | `w05-lecture-openlayers-basics` |
| demo 資料夾 | `code/demos/w{NN}-{slug}/`，與範例頁同 slug | `code/demos/w05-basic-map/` |
| 作業資料夾 | `homework/files/w{NN}-{slug}/`，slug 以 `assignmentN-主題` 開頭 | `homework/files/w06-assignment5-toilet-map/` |
| demo 內的檔名 | **不可有空白或中文**，必要時改名並在頁面註明原檔名 | `ass3_GoogleCharts.html` |

週次以**老師課程大綱**為準（第 1 週 10/08，之後每週四）；講義封面日期跨兩週時放在第一次上課的那週。我在訊息或筆記裡寫明週次時（例如「Week9」），照我寫的（2026-12-11 決定：12/10 的 WebGIS backend 放 W09）。作業放在「完成日期之前最近一次上課」的那週（以壓縮檔內的檔案日期推定，我有指定就照我說的）；`date` 填完成日期。

---

## 5. `data/catalog.json`

標題、日期、標籤、摘要、麵包屑、相關連結、上下篇、首頁列表、資源清單、demo 檔案列表，**全部**由 `site.js` 讀這個檔案產生，頁面 HTML 不重複手寫。

```jsonc
{
  "course": { "name": "WebGIS 課程資料庫", "school": "臺大地理系", "term": "115-1", "owner": "meimei7918", "cool": "https://cool.ntu.edu.tw/courses/67575" },
  "weeks": {
    "05": { "date": "2026-11-05", "topic": "WebGIS 前端（一）：OpenLayers 入門" }
  },
  "items": [
    {
      // ── 所有類型共用（必填）──
      "id": "w05-lecture-openlayers-basics",
      "type": "lecture",                 // lecture | practice | code | note
      "week": 5,
      "title": "OpenLayers 入門：…",       // 30 字內
      "date": "2026-11-05",              // 上課日期
      "tags": ["OpenLayers", "底圖"],      // 1–5 個，先沿用既有標籤
      "summary": "一到兩句，80 字內",
      "path": "lectures/w05-openlayers-basics.html",
      // ── 選填 ──
      "order": 1,                        // 同週同類型多篇時的排序
      "related": ["w05-code-basic-map"], // 相關頁面 id（雙向自動顯示，只需寫一邊）

      // ── lecture 專用（必填）──
      "source": "WebGISfrontend.pdf",    // 依據的老師講義檔名
      "resources": [
        { "kind": "mentioned", "title": "OpenLayers 範例集", "url": "https://…", "desc": "一句話說明用途" },
        { "kind": "practice",  "title": "…", "url": "…", "desc": "…" },
        { "kind": "reference", "title": "…", "url": "…", "desc": "…" }
      ]
    },
    {
      // ── code 專用（必填）──
      "demo": {
        "dir": "code/demos/w05-basic-map",
        "zip": "code/demos/w05-basic-map.zip",
        "files": [ { "file": "map.html", "title": "最小地圖", "desc": "一句話", "run": true } ]
      }
    }
    // practice：必填 related（指向對應講義與範例），選填 source
    // note：選填 "origin": { "kind": "pdf" | "url" | "text", "ref": "檔名或網址" }
    // homework：必填 "source"（繳交的壓縮檔名）與 "demo"（格式同 code，dir 為 homework/files/wNN-slug）
  ]
}
```

**resources 的 kind**：

| kind | 意思 | 來源 |
|---|---|---|
| `mentioned` | 講義中提到的網站 | 從 PDF 逐頁抄出，**一個都不要漏**（老師的個人電話、email 除外） |
| `practice` | 可以動手練的工具、遊戲、教學 | AI 上網搜尋並確認網址存在 |
| `reference` | 延伸閱讀、官方文件 | AI 上網搜尋並確認網址存在 |

每份講義至少要有 1 筆 `practice` 或 `reference`；建議 2–4 筆，優先官方文件、MDN、互動練習。

`demo.files` 必須列出資料夾裡**每一個檔案**（code 與 homework 都一樣）；HTML 預設可執行，若無法在網站上執行（需 PHP 等）設 `"run": false` 並在 desc 說明。圖片檔在檢視器裡會直接顯示成圖。

---

## 6. 五種頁面的固定結構

所有頁面從 `templates/` 產生，**保留骨架**：`<header id="page-head">`、`<nav id="pager">`、`<aside id="toc">`、`site.js` 的 `<script>`。
`<title>` 必須是 `{catalog 的 title} · WebGIS 課程資料庫`，`<body data-id>` 必須等於 id，`<body data-type>` 必須等於類型（模板已寫好，決定頁面底色）。
正文寫在 `<article>` 內，用 `<h2>` 分段（自動成為右側目錄）。下列段落**必須存在且順序一致**，中間可以插入其他 `<h2>`。

### 講義筆記 `lecture`
1. `學習目標`：`<ul class="goals">`，2–4 條，用「能……」開頭
2. 主題段落：依講義順序，3–8 個 `<h2>`；表格整理比較、`<pre><code>` 放語法
3. `小結`：一個 `.callout.key`，三句話以內
4. `外部資源`：只放 `<div id="resources"></div>`（自動依 kind 分組列出）

### 課後練習 `practice`（每週一份，涵蓋該週所有講義）
1. `觀念測驗`：**每週 18 題**選擇題，依題型用 `<h3>` 分組，順序固定（`check.py` 會檢查四個分組標題）：
   | 題型 | 比例 | 題數 | 考什麼 |
   |---|---|---|---|
   | `<h3>程式執行流程與順序（5 題）</h3>` | 25% | 5 | 哪一行先執行、輸出順序、一次請求從哪裡開始經過哪些判斷 |
   | `<h3>前後端架構與系統設計（5 題）</h3>` | 25% | 5 | 程式在瀏覽器還是伺服器執行、各檔案分工、資料怎麼流、為什麼這樣設計 |
   | `<h3>概念理解與比較（4 題）</h3>` | 20% | 4 | A 與 B 的差別 |
   | `<h3>程式閱讀及除錯（4 題）</h3>` | 20% | 4 | 給一段程式，判斷輸出或找出錯誤 |
   - 第五種題型「語法及程式撰寫」（10%）就是下面的 2 題實作題
   - 題號跨分組連續編號；有程式碼的題目把程式放在 `<p class="q">` 之後的 `<pre><code>`
   - 輸出類題目必須實際執行（node／php／MariaDB）對答案；題庫與產生程式放在 repo 外，答案位置用程式平均分配
   ```html
   <div class="quiz" data-answer="2">          <!-- 正確選項是第幾個，從 1 起算 -->
     <p class="q">1. 題目</p>
     <ol class="opts"><li>選項</li><li>選項</li><li>選項</li><li>選項</li></ol>
     <p class="explain">為什麼對、其他錯在哪</p>
   </div>
   ```
   - 正確答案位置要分散（A/B/C/D 各約 1/4）
   - 錯誤選項要是「常見誤解」，不要放明顯荒謬的選項
   - 題目只考講義教過的內容
2. `實作題`：**2 題**（語法及程式撰寫），由易到難；開頭一段 `<p>` 標示「語法及程式撰寫（2 題，10%）」
   ```html
   <div class="task">
     <h3>1. 題目名稱<span class="level">考的技能</span></h3>
     <p>要做什麼、完成的樣子</p>
     <details class="hint"><summary>提示</summary>…</details>
     <details class="solution"><summary>參考解答</summary><pre><code class="language-…">…</code></pre></details>
   </div>
   ```
   - 參考解答**必須實際跑過**（JavaScript 可用 node 或瀏覽器驗證；數值題附上算出來的數字）
   - 優先用本週 demo 的資料（例如 `metro.geojson`）出題

### 範例程式 `code`
1. `這包範例在做什麼`：主題、用到的函式庫、建議閱讀順序
2. `範例檔案`：只放 `<div id="demo"></div>`（自動產生檔案列表＋「執行／原始碼／編輯練習」三種模式＋整包下載）
   - 「編輯練習」：HTML、JS、CSS 都能改。上方改程式、下方即時預覽；改 JS／CSS 時，自動找出載入它的 HTML 當入口，把 `<script src>`／`<link href>` 換成草稿內容，同一包所有改過的檔案一起套用（例如同時改 index.html 和 map.js）。自動加 `<base>`，其他相對路徑照樣讀範例資料夾。草稿存在使用者瀏覽器的 localStorage，檔案列表會標「已修改」，可還原、可下載。不需要另外寫任何東西
   - 限制：用 JavaScript 讀取的資料檔（例如 GeoJSON）不會被草稿取代，只能讀原檔
   - 「原始碼」檢視會自動辨識 UTF-8 與 Big5（老師的中文 CSV 常是 Big5），不需要轉檔
3. `使用方式與程式邏輯`：先一段話說明怎麼開始用（要不要伺服器／Docker、先開哪個檔、要做什麼操作），再一張表，**每個 HTML／JS／PHP 檔一列**（`check.py` 會檢查），第一欄寫 `<td><code>檔名</code></td>`：
   ```html
   <table>
     <thead><tr><th>檔案</th><th>輸入（你要做什麼／程式讀什麼）</th><th>程式怎麼跑</th><th>輸出（會看到什麼）</th></tr></thead>
     <tbody><tr><td><code>map.html</code></td><td>…</td><td>…</td><td>…</td></tr></tbody>
   </table>
   ```
   - 「輸入」寫具體：點哪個按鈕、選單有哪些選項、讀哪個資料檔、網址帶什麼參數、表單欄位名；沒有輸入就寫「無，打開即可」
   - 「程式怎麼跑」照執行順序寫出關鍵函式與資料流向
   - 「輸出」寫實際跑出來的結果（數字、文字、錯誤），不要寫「顯示結果」這種空話
4. `程式執行流程`：用 `<h3>` 分情境（例如「第一次打開 index.php」「按下 Sign in」「按登出」），每個情境一個 `<ol class="flow">`，一步一個 `<li>`，開頭用 `<span class="where client">瀏覽器</span>`／`<span class="where server">伺服器或檔名</span>`／`<span class="where db">MariaDB</span>` 標出**這一步在哪裡、由哪個檔案執行**
   - 寫出「從哪裡開始執行」「做了哪些判斷」「接著呼叫哪個函式或 include 哪個檔案」「最後輸出什麼」，不要只介紹函式參數
   - 瀏覽器端要分清楚「載入時立刻執行」與「DOM ready／事件發生後才執行」；伺服器端要說明每次請求都從入口檔第一行重新執行
   - 每一步的結果要實際跑過（curl 帶 cookie 模擬多次請求、瀏覽器看 Console）
5. `重點解說`：挑 3–5 個關鍵檔案，用 `<h3>檔名：重點</h3>` 解說，可貼 3–8 行片段。**實際執行過**，有怪現象（例如永遠跑到 default）要寫出原因
6. `為了在網站上執行所做的修改`：逐條列出改了哪個檔案、改了什麼、為什麼；沒改就寫「無，這包範例沒有修改任何檔案。」
7. `動手改改看`：`<ul class="todo">`，2–3 個改法

### 我的作業 `homework`
1. `作業內容`：做了什麼、用到哪些函式庫、資料來源、在自己電腦上怎麼執行（照作業裡的 Dockerfile／README）
2. `作品`：只放 `<div id="demo"></div>`（和範例頁同一個檢視器）
3. `使用方式與程式邏輯`：同範例頁第 3 段的寫法與表格
4. `執行檢查與發現`：`<ul>`，實際執行（瀏覽器／PHP）後的結果、Console 錯誤、和說明不符或可以改進的地方；沒有就寫「執行正常，沒有發現問題。」
- 作業檔案是我的原檔：**不加【說明】註解、不改程式**。唯一例外是安全問題（見第 8 節），改了要加 `[網站版修改]` 註解並在頁面上說明
- 頁首會自動標示「作品是原檔、說明由 AI 整理、作業要求以 NTU COOL 為準」

### 我的筆記 `note`
1. `今日重點`：`<ol>`，最多 3 條
2. `課堂筆記`：依上課順序，用 `<h3>` 分小段
3. `疑問與解答`：每題一個 `<details class="qa">`；沒答案的寫「待確認」
4. `待辦`：`<ul class="todo">`，完成的 `<li class="done">`
- 四個段落的內容都只能來自我的筆記：「今日重點」從筆記裡挑我標粗體或強調的句子；筆記裡沒有疑問或待辦時，該段寫「這份筆記沒有記下疑問。」／「這份筆記沒有記下待辦事項。」，不要自己補
- 筆記匯出時遺失的截圖不要猜內容，在「課堂筆記」開頭用一行斜體說明「原筆記中的截圖沒有隨文字匯出」，原處可寫「（原筆記為截圖）」
- 一份筆記涵蓋兩週以上的內容時，依課程週次拆成多篇，並在開頭註明另一半在哪一週

---

## 7. 外觀與元件

**設計概念：紙本講義。** 紙色底、襯線標題，首頁依週次排列卡片，每種內容用代表色（第 1 節）的徽章區分。

- 底色紙色 `--bg`（#f4f1ea），卡片 `--surface`，文字 `--ink`；顏色只用 `style.css` 的 `:root` 變數
- 各類型頁面有自己的淡色底與頁首色（講義淡藍綠、程式淡赭、練習淡紅、筆記淡苔綠、作業淡紫、資源淡靛藍），由 `<body data-type>` 決定；首頁維持紙色
- 色彩點綴：頁首下方一條由六個類型色組成的分段色條；首頁週次數字與主題左線依 `--w1`～`--w6` 循環上色；標籤底色是所屬類型色的淡色；提示框各有淡色底
- 首頁：左側週次（W01 大字＋主題＋日期），右側卡片格線；卡片內依序是「類型徽章＋日期 → 標題 → 摘要 → 標籤」
- 卡片**不加頂部色條**，只用細框；滑過時微微上浮、框線換成代表色
- 內容頁的 `<h2>` 用襯線字＋左側 5px 代表色直線
- 字型：Noto Serif TC（網站名稱、頁面標題、h2、週次數字）、Noto Sans TC（內文）、JetBrains Mono（程式碼與標籤）
- 首頁 header 不放背景圖、不放說明文字，只有網站名稱、搜尋與篩選

正文**只能**用下列 class，不寫 `<style>` 或 inline style（`check.py` 會檢查）：

| 元件 | 寫法 | 用途 |
|---|---|---|
| 提示框 | `<div class="callout tip">` / `warn` / `key` | 小技巧 / 容易錯 / 必記重點 |
| 學習目標 | `<ul class="goals">` | 講義開頭 |
| 術語 | `<dfn class="term">中文<span>English</span></dfn>` | 術語**第一次**出現 |
| 選擇題 | `<div class="quiz" data-answer="N">` | 見第 6 節 |
| 實作題 | `<div class="task">` ＋ `details.hint` / `details.solution` | 見第 6 節 |
| 執行流程 | `<ol class="flow">` ＋ `<span class="where client／server／db">` | 範例頁「程式執行流程」：自動編號的步驟，標出在哪裡執行 |
| 等級標示 | `<span class="level">` | 放在實作題 h3 裡 |
| Q&A | `<details class="qa">` | 我的筆記 |
| 待辦 | `<ul class="todo">`、`<li class="done">` | 筆記、範例頁 |
| 程式碼 | `<pre><code class="language-xxx">`，HTML 要跳脫 `&lt;` `&gt;` `&amp;` | 自動加複製鈕與高亮 |
| 表格 | `<table>` ＋ `<thead>` | 比較、對照 |

新元件：先加到 `style.css` 的「元件」區，再更新這張表。

---

## 8. 內容與著作權規則

- **語言**：繁體中文、臺灣用語（程式碼、資料、預設、伺服器、座標）。
- **講義筆記是「AI 改寫」**：用自己的話重新組織，不可整段照抄投影片；要寫得夠細，能當複習講義用：每段程式說明它在什麼時候、被誰執行，並整理成表格比較（我希望比投影片更完整，2026-12-11）；頁首會自動標示「由 AI 依老師講義整理」。講義有明顯錯誤或過時（例如 Bootstrap 3 的斷點寫在 5.3 的段落裡）時，照講義寫，再用 `.callout.warn` 補充正確資訊。
- **我的筆記是「我的話」**：保留我的用詞與重點，只做排版與分段；不要加入我沒寫的內容。看不清楚的字寫「〔無法辨識〕」，不要猜。
- **不公開的東西**：老師的講義 PDF **不放進 repo**；講義裡老師與助教的電話、email 不寫進網站；盜版電子書（例如檔名含 z-lib）不放、不連結下載處，只列書名。
- **可以公開的東西**：老師的 demo 程式碼（已確認）；我的作業**要放之前先問我**（2026-11-30 決定：作業不公開，目前網站上沒有作業）；我的筆記 PDF 需先問我。
- **金鑰與密碼**：任何檔案（尤其是我的作業與我改過的 demo）裡的 API 金鑰、token、資料庫密碼都不可以放進 repo。作業裡的金鑰改成空字串並加 `[網站版修改]` 註解；demo 若是我改過的版本，改用老師的原始版本。也要提醒我到服務後台重新產生金鑰。
- **不放進 repo 的附帶檔案**：`.git/`、`__MACOSX`、`.DS_Store`、執行後產生的資料（例如 `data/mariadb/` 資料庫檔）。
- **座標**：寫出 EPSG 代碼並註明順序；GeoJSON / OpenLayers 是 `[經度, 緯度]`。
- **不要編造**：老師沒講的不要寫成「老師說」；作業要求以 NTU COOL 為準。

---

## 9. 工作流程（依我丟進來的東西）

### 9.1 收到老師講義 PDF
1. `pdftotext -layout` 抽文字；圖多字少的頁面轉成圖片看
2. 依課程大綱決定週次；新的一週用 `--topic` 建立
3. 建講義筆記：
   `python3 scripts/new.py lecture <週> <slug> "<標題>" --source <PDF檔名> --date <上課日> --tags …`
4. 寫正文（第 6 節結構）
5. 資源：把講義**每一個**網址填進 `resources`（kind=`mentioned`）；再上網搜尋 2–4 個 `practice` / `reference`，確認網址可開
6. 建或更新該週的課後練習（9.4）
7. PDF 本身**不放進 repo**

### 9.2 收到老師 demo ZIP
1. 解壓到暫存資料夾檢查；刪掉 `__MACOSX`、`.DS_Store`
2. `python3 scripts/new.py code <週> <slug> "<標題>"`，把檔案搬進 `code/demos/w<NN>-<slug>/`，保持原本的資料夾結構（壓縮檔最外層只有包裝作用的資料夾可以拿掉，例如 `script/`；但 Dockerfile 依賴的 `src/` 這類結構要保留），並在「修改」段落註明
   - 同一份範例出了新版（例如 W06 的 framework 與 11/19 版展示系統）：**另建一頁**，舊頁保留，兩頁用 `related` 互連，新頁說明和舊版差在哪
3. 只做**讓它能在 GitHub Pages 執行**的修正，每處加 `// [網站版修改] 原為 …` 或 `<!-- [網站版修改] … -->` 註解：
   - `http://` 的圖磚、CDN → `https://`（HTTPS 網站會擋 HTTP）
   - `http://localhost/...` 或老師電腦的路徑 → 改成 demo 資料夾內的相對路徑
   - `/xxx` 開頭的絕對路徑：檔案不存在就註解掉，存在就改相對路徑
   - 檔名有空白或中文 → 改名
   - 需要 PHP 的（`.php`、AJAX、表單送出）不修，`.php`、資料檔、Dockerfile 設 `"run": false`，desc 註明「需要 PHP 伺服器」
   - PHP 範例：用 `php` 指令實際執行（加 `-d short_open_tag=On` 模擬課程設定），把輸出、Warning、怪現象寫進註解與「重點解說」，讓看不到執行結果的讀者也知道會發生什麼
4. **加上中文註解**：每個 `.html`、`.js`、`.php` 都要有 `【說明】` 註解（`check.py` 會檢查）；CSS、Dockerfile、`.ini` 視需要。寫法見下方「註解規則」
5. 在 `demo.files` 逐一登錄每個檔案（title、desc；照建議閱讀順序排）
6. 重新壓縮：`cd code/demos/w<NN>-<slug> && zip -qr ../w<NN>-<slug>.zip .`
7. 逐一打開每個 HTML 看 Console，再寫範例頁
8. 若有對應講義，在範例頁或講義的 `related` 互相連結

#### 註解規則
- 先**逐行讀懂**程式並實際執行，再寫註解；註解內容必須和程式實際行為一致（例如某段被註解掉、某個樣式沒套用、某個 bug，都要照實寫）
- 用 `scripts/annotate.py` 插入：寫一個 spec 檔 `ANN = {"檔名": [(行號, "說明文字"), ...]}`，工具會把註解插在該行上方，並依位置自動使用 `<!-- -->`、`//`、`/* */`、`#`（Dockerfile）或 `;`（.ini）；原檔的換行字元（CRLF／LF）會保留
  - 行號也可以寫成「該行包含的文字」，例如 `("let map =", "…")`；第 2 個符合的寫 `(("tFun();", 2), "…")`，程式改版時比較不會插錯行
- 一律以 `【說明】` 開頭，和老師原本的註解區分；**不刪改老師的註解與程式**
- 每個檔案至少要有：檔案開頭一段「這個範例在示範什麼／怎麼操作」，以及每個主要區塊的用途
- 要特別點出：容易出錯的地方、看起來怪的行為與原因、被註解掉的程式打開後會怎樣、可以怎麼改
- HTML 註解內不可出現 `--`；不要把註解插在多行標籤、`<pre>` 或 `/* */` 區塊的中間
- **PHP 檔特別注意**（annotate.py 會擋）：
  - 註解文字不可出現 `<?` 或 `?>`：PHP 不認 HTML 註解，`<?` 會被當成程式開頭；`//` 註解裡的 `?>` 會直接結束 PHP 區塊
  - 檔案第一行是 PHP 開頭標籤時，檔頭說明要插在**第 2 行**（PHP 區塊內）。插在第 1 行會變成 HTML 註解被輸出，還會讓 `header()` 失效
  - 插完用 `php -l` 檢查語法，並比對插入前後的執行輸出相同
- 插完後確認：去掉【說明】行之後，檔案和插入前完全相同；所有 HTML 執行後 Console 沒有新錯誤

### 9.3 收到我的筆記
| 形式 | 做法 |
|---|---|
| PDF | 抽文字（手寫就看圖）。問我要不要公開原檔；要的話放 `assets/files/notes/w<NN>-<slug>.pdf`，在正文開頭附連結 |
| 網址 | 抓取內容（Notion、HackMD、Google Docs 等），`origin` 記下網址 |
| 直接貼上 | 照內容整理 |

然後 `python3 scripts/new.py note <週> <slug> "<標題>"`，整理成第 6 節的四段；`related` 連到同週的講義筆記。

### 9.4 產生課後練習
- 每週一份：`python3 scripts/new.py practice <週> <slug> "W<NN> 課後練習：<主題>" --related <該週講義與範例 id>`
- 依第 6 節規格出題，解答要跑過
- 新增講義後，該週練習要補上對應題目

### 9.5 收到我的作業 ZIP
1. 解壓到暫存資料夾檢查；刪掉 `__MACOSX`、`.DS_Store`；搜尋金鑰、密碼、token（第 8 節）
2. `python3 scripts/new.py homework <週> assignmentN-<slug> "作業 N：<標題>" --source <壓縮檔名> --date <完成日期>`
3. 把檔案搬進 `homework/files/w<NN>-<slug>/`，最外層只有包裝作用的資料夾可以拿掉（例如 `assignment5/image/`），Dockerfile 依賴的 `src/` 要保留
4. 在 `demo.files` 逐一登錄每個檔案，重新壓縮 zip
5. 用瀏覽器（必要時 PHP 伺服器）實際操作，把數字、Console 錯誤、發現的問題寫進「執行檢查與發現」
6. `related` 連到同週或技術相關的範例頁

### 9.6 修改既有內容
- 改標題／日期／標籤／摘要／資源 → 只改 `catalog.json`（標題也要同步 `<title>`）
- 改正文 → 只改該頁 `<article>` 內
- 改 demo → 改 `code/demos/` 的檔案、補註解、重新壓 zip、更新範例頁的修改清單

---

## 10. 完成的定義

- [ ] `python3 scripts/check.py` 顯示 `✓ 全部通過`
- [ ] 本機預覽：首頁看得到新項目；內容頁的標題區、相關連結、目錄、上下篇正常；Console 沒有錯誤
- [ ] 範例頁：每個 HTML 都按過「執行」，原始碼能顯示，且每個檔案都有【說明】註解；「使用方式與程式邏輯」表格每個程式檔都有一列
- [ ] 作業頁：實際操作過，且 repo 裡沒有任何金鑰或密碼
- [ ] 練習頁：至少點過一題，解析與計分正常；四個題型分組都在、答案位置大致平均
- [ ] 沒有改到與任務無關的檔案

## 11. Git

- 直接在 `main` 上工作，push 後 GitHub Pages 約 1 分鐘更新
- 每次修改都要在 `CHANGELOG.md` 最下方新增一筆：「需求 → 修改 → 決定（使用者做的選擇）」，用使用者看得懂的話寫，不寫程式細節
- Commit 訊息：`<type>: <說明>`，type 為 `add`（新內容）、`update`、`style`、`fix`、`docs`、`chore`
  例：`add: W07 PHP 講義筆記、範例與課後練習`

## 12. 不要做的事

- ❌ 引入框架、建置工具、新的 CDN
- ❌ 在頁面手寫標題區、麵包屑、資源清單、demo 列表（都由 `site.js` 產生）
- ❌ 把老師的 PDF、聯絡資料、盜版書放進 repo
- ❌ 把 API 金鑰、密碼、token 放進 repo；改動我的作業原檔（金鑰除外）
- ❌ 在「我的筆記」加入我沒寫的內容；在「講義筆記」照抄投影片
- ❌ 練習題放沒跑過的解答
- ❌ 修改 demo 卻不加「網站版修改」註解、不寫進修改清單
- ❌ 為了加註解而改動 demo 的程式碼；註解內容與實際執行結果不符
- ❌ 卡片頂部色條、柔和漸層、裝飾性背景圖（見第 7 節）
