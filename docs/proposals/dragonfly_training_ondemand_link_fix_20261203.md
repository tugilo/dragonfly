# オンデマンドリンクを BNI アカデミーへ（2026-12-03）

| 項目 | 内容 |
|------|------|
| 作成 | 2026-12-03 10:49 JST |
| 更新 | 2026-12-03 11:02 JST（GAS の `BUILDER_URL` 更新を次廣さんが実施済みと記録） |
| 対象シート | `1_UP23fpMGGvQ2siMWt9tsJdTFgjG2qGg7VPstFoklbM`（一覧 E2/F2/G2 = MSP / TLT / MSアドオン） |
| 方針（次廣さん） | 個別の旧受講ページではなく、**BNIアカデミーのページに飛ばすだけでよい** |

## 何が違っていたか

GAS の定数が旧 **BNI Business Builder（Schoox）** を指していた。

```javascript
const BUILDER_URL = 'https://www.schoox.com/academies/library2.php?acadId=8723';
```

Business Builder は廃止済みで、オンデマンドは **BNI Academy** に移っている。

正: [https://bni.jp/ja/academy](https://bni.jp/ja/academy)  
（受講のログイン入口は案内どおり mybni.com）

## シート側（済）

一覧の「次回開催」行（E2・F2・G2）のリンクとメモを、上記アカデミー URL に差し替えた。見出しメモの「ビルダー」表記も「BNIアカデミー」に更新。

## GAS 側（実施済み・2026-12-03 11:02 JST）

次廣さんが `コード.gs` の `BUILDER_URL` を更新済み。

```javascript
const BUILDER_URL = 'https://bni.jp/ja/academy';
```

翌朝の `updateNextSessions` でも Schoox には戻らない想定。メモ文がまだ「Business Builder」のままだった場合は、次に合わせておくとよい（任意）。

```javascript
ON_DEMAND_COLS.forEach((col) => {
  const cell = sheet.getRange(NEXT_ROW, col);
  cell.setRichTextValue(linkCell_('オンデマンド', BUILDER_URL));
  cell.setNote('BNIアカデミー（オンデマンド）。タップで案内ページ。ログインは mybni.com');
});
```

確認: メニュー「受講管理 → 次回開催を更新」を一度実行し、E2〜G2 が `https://bni.jp/ja/academy` のままであること。

## スマホ入力（Webアプリ）について

**コード修正・再デプロイは不要。** Webアプリは URL をハードコードしておらず、一覧2行目のリッチテキストリンクを `getLinkUrl()` で読んで表示する。

そのため:

1. GAS の `BUILDER_URL` 更新（済）
2. 「次回開催を更新」で E2〜G2 にリッチテキストのアカデミー URL を書き直す  

のあと、スマホを再読み込みすれば新しいリンクになる。

注意: シートを `=HYPERLINK(...)` 式だけにしていると、`getLinkUrl()` が取れずスマホ側でリンク無しになることがある。メニュー更新でリッチテキスト化するのが確実。

## 補足

- ライブ研修（4番以降）の申込リンクは公式カレンダー由来のまま。今回の対象外。
- 個別コース直リンクはメンテが重いため、当面はアカデミー入口に統一する。
