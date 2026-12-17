# 業種つながり検索 Web アプリ（読取専用）

| 項目 | 内容 |
|------|------|
| 作成 | 2026-12-09 16:10 JST |
| デプロイ | **v7**（2026-12-10 16:40 JST）。検索中に「やめる」・キーワード打ち直し・Enter で再検索可（サーバー処理は止められないが結果は無視）。v6 で PC は結果カードを2〜3列グリッド。v5 で「声をかける」モーダル。v4 で `doGet` の `addMetaTag('viewport', …)` |
| 目的 | 「造園」など業種キーワードで、40人リスト上の候補と希望文言を一覧する |
| 本体 | [応援したい人リスト](https://docs.google.com/spreadsheets/d/1HY1z_HWZSIO5KBu4QDPyVxhlYjtjNy3DCK_kZBwghJs/edit)（**読取のみ**） |
| Web アプリ URL | https://script.google.com/macros/s/AKfycbzraGhYeP5vlk8fdBvZQY3NKGqPmsbM4q3HsozfwPgctU7dmiJGtJpG_-Acsffkj09l/exec |
| プロジェクト | [DragonFly 業種つながり検索](https://script.google.com/home/projects/1quVsiD0N0YdMLbnCHBUqEzeo_Z0aa7wfpw9-eKHKaNWNHGhKBo0FBNeD/edit)（BNI フォルダ） |
| コード | [`dragonfly_ouenlist_industry_search.gs`](dragonfly_ouenlist_industry_search.gs) / [`dragonfly_ouenlist_industry_search.html`](dragonfly_ouenlist_industry_search.html) |
| 公開 | 実行: tugi@tugilo.com / アクセス: Google アカウントを持つ全員 |

## なぜ本体と分けるか

| 層 | 役割 | 書き込み |
|----|------|----------|
| 応援したい人リスト + roster_sync GAS | 名簿同期・個人タブ・バックアップ | あり |
| **本 Web アプリ（スタンドアロン GAS）** | 業種検索 UI | **なし（読取のみ）** |

- 検索・公開 URL・再デプロイが壊れても、現行リストの同期は止まらない  
- 編集者を増やしても「検索用の誤操作でまとめが消える」を避けられる  
- 受講管理のスマホ入力と同じく、**Web アプリはシート共有とは別物**（実行アカウント・公開範囲を台帳に書く）

## 管理の仕方（私以外でも）

1. **デプロイ主体**は最終的にチャプターの Google アカウント（LTST 合意後）  
2. それまでは tugilo で試作してよいが、編集・再デプロイできる人を **2名以上** にして属人化しない  
3. 本体シートにはデプロイアカウントを **閲覧者**（または編集者）で共有すれば足りる。検索利用者全員に本体の編集権は不要  
4. スクリプトプロパティ `LIVING_SPREADSHEET_ID` で参照先を差し替え可能（コード直書き変更を減らす）

### 推奨の公開設定（初期）

| 項目 | 推奨 |
|------|------|
| 実行ユーザー | 自分（デプロイしたアカウント） |
| アクセスできるユーザー | Google アカウントを持つ全員、または運用で決めた範囲 |
| 本体シート | デプロイアカウントが開けること（閲覧者で可） |

「開いたユーザーとして実行」にすると、利用者ごとに本体の共有が必要になり、管理が重い。初期は **デプロイアカウントとして実行** が扱いやすい。

## 安装手順

1. [script.google.com](https://script.google.com) で **新しいプロジェクト**（スタンドアロン）を作る  
   - 名前例: `DragonFly 業種つながり検索`  
   - **応援したい人リストの「拡張機能 → Apps Script」には貼らない**  
2. `Code.gs` に [`dragonfly_ouenlist_industry_search.gs`](dragonfly_ouenlist_industry_search.gs) を貼る  
3. HTML ファイルを追加し、名前を **`Index`** にする。中身は [`dragonfly_ouenlist_industry_search.html`](dragonfly_ouenlist_industry_search.html)  
4. （任意）プロジェクトの設定 → スクリプトプロパティ  
   - `LIVING_SPREADSHEET_ID` = `1HY1z_HWZSIO5KBu4QDPyVxhlYjtjNy3DCK_kZBwghJs`  
5. デプロイ → 新しいデプロイ → ウェブアプリ → 上記の公開設定でデプロイ  
6. URL を LT / Webマス / 使う役職に共有（本体シートの編集権限は渡さなくてよい）

## 検索の中身

1. **40人リストの候補**  
   各個人タブの「カテゴリー」「紹介して欲しい人」「目標や課題」「名前」を部分一致  
2. **希望文言に出ているメンバー**  
   まとめの RF 4列（ニーズ・目標・リファーラル・伝え方）を部分一致  

結果は画面上のみ。本体・別シートへの書き出しはしない（必要なら別フェーズで「結果用シート」を新設）。

検索は個人タブ横断のため十数秒かかることがある。UI では検索中にスピナー・経過秒・回転メッセージ・スケルトン・進捗バーを出す（v2）。検索中もキーワード欄は編集可。ボタンは「やめる」に切り替わり、Escape／やめるで待ちを打ち切れる。直した語で Enter すれば再検索する（v7。サーバー側の読取は止められないが、届いた結果は捨てる）。

結果は常にカード表示。狭い幅では検索欄とボタンを縦並び・カード1列、720px 以上で横並び・カードを複数列のグリッド（幅300px以上で自動）にする（表レイアウトは使わない）。HtmlService では HTML 内 meta だけでは足りず、`doGet` の `addMetaTag` が必須（v4）。

## 声をかける（v5）

検索のあと、そのまま声かけにつなげるためのボタンです。文面は画面の中だけで作ります。送信も保存もしません（名前だけ、その端末のブラウザに残します）。

| 結果の種類 | ボタン | 文面の中身 |
|------------|--------|------------|
| 40人リストの候補 | リストに書いたメンバーに声をかける | 「〇〇さんのリストに△△さんがいるのを見た」＋理由＋お願い（ビジターに誘ってほしい／紹介してほしい／まず話を聞きたい） |
| 希望文言に出ているメンバー | その業種とつながりたいメンバーに声をかける | 「〇〇さんの『〜とつながりたい』という記述を見た」＋理由＋「私のつながりでお役に立てるかも」 |

モーダルで名前・理由・お願いの種類を入れると文面ができます。文面はそのまま直せて、「コピーする」でメッセンジャーなどに貼り付けられます。コピーが効かない環境では、文面を長押し（選択）してコピーするよう案内します。

## やらないこと

- 声かけの自動送信・送信履歴の記録（文面のコピーまで）  
- 本体コンテナへの Web アプリ同居（同期 GAS と権限・デプロイが絡む）  
- 検索結果の本体への自動追記  
- Religo 本体への実装（週次で使うと分かってから検討）

## 関連

- 本体セットアップ: [`dragonfly_ouenlist_living_setup_20261209.md`](dragonfly_ouenlist_living_setup_20261209.md)  
- 名簿同期 GAS: [`dragonfly_ouenlist_roster_sync.gs`](dragonfly_ouenlist_roster_sync.gs)  
- Web アプリと所有の注意: [`dragonfly_google_account_ltst_brief_20261205.md`](dragonfly_google_account_ltst_brief_20261205.md)  
