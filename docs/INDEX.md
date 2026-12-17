# ドキュメント INDEX

このファイルは **docs/ 以下のドキュメント一覧と管理ルール** を定義する INDEX です。  
**ドキュメントを追加・変更・削除したら、必ずこの INDEX を更新すること。**

---

## 更新ルール（必須）

- 新しいドキュメントを追加したら、この INDEX の「一覧」に追記する。
- **進捗ファイル（<プロジェクト名>_progress.md）を更新したら、この INDEX の一覧に含まれていることを確認する。**
- ドキュメントを移動・リネーム・削除したら、この INDEX を整合する。

---

## 一覧

### 進捗（docs/ 直下）

進捗は **必ず** `docs/<プロジェクト名>_progress.md` に記録する。このプロジェクトの進捗ファイルは以下。

| ファイル | 説明 |
|----------|------|
| [dragonfly_progress.md](dragonfly_progress.md) | 本プロジェクトの進捗。Phase ・作業内容をここに追記する。 |

### その他（docs/）

| ファイル | 説明 |
|----------|------|
| [INDEX.md](INDEX.md) | 本ファイル。ドキュメントの索引と更新ルール。 |
| [GIT_WORKFLOW.md](GIT_WORKFLOW.md) | Git ブランチ運用ルール（main / develop / feature / hotfix、1push 原則、**PRレス取り込み**）。SSOT。 |
| [DEPLOYMENT.md](DEPLOYMENT.md) | **GitHub Actions デプロイ**（tugilo_site 同一 VPS。develop→`/var/www/laravel/religo_dev`、main→`religo_app`）。Secrets・`www/public` の指し方。 |
| [PROJECT_NAMING.md](PROJECT_NAMING.md) | プロジェクト命名（Religo＝プロダクト名、DragonFly＝チャプター名、dragonfly＝リポジトリ名）。 |
| [AI_TOOLING.md](AI_TOOLING.md) | **AI 開発 SSOT（Cursor / Claude Code 共通）**。DevOS・Docker・Git・命名・禁止事項・ツール使い分け。Claude Code 入口: `CLAUDE.md`、Skills 13 本: `.claude/skills/`（一覧: `.claude/skills/README.md`）。 |

### エクスポート・参考資料（docs/pdf/）

日付フォルダに保存する PDF・CSV（例会・エクスポートのバックアップ）。

| ファイル | 説明 |
|----------|------|
| [pdf/2026-08-19_11期_チャプター運営費ルール_1枚版_cc.pdf](pdf/2026-08-19_11期_チャプター運営費ルール_1枚版_cc.pdf) | **DragonFly 第11期チャプター運営費ルール**（2026-08-19・1枚版）。 |
| [pdf/2026-07-31_BNI11期チャプター方針レポート_cc.pdf](pdf/2026-07-31_BNI11期チャプター方針レポート_cc.pdf) | **DragonFly 第11期チャプター方針**（小中貴晃・2026-07-31・3ページ）。スローガン／KGI60／KPI更新70%・入会8%。3ページ目は LT・ST限定の裏テーマ。転記: [chapter_term11_policy_20260731.md](meetings/chapter/chapter_term11_policy_20260731.md)。 |
| [pdf/260414/キッズマネースクール紹介チラシ.pdf](pdf/260414/キッズマネースクール紹介チラシ.pdf) | キッズマネースクール紹介チラシ。 |
| [pdf/260421/定例会参加者リスト2026_04_21.pdf](pdf/260421/定例会参加者リスト2026_04_21.pdf) | DragonFly 定例会参加者リスト（2026-04-21）。 |
| [pdf/260421/dragonfly_206_20260421_all_full.csv](pdf/260421/dragonfly_206_20260421_all_full.csv) | メンバー一覧 CSV エクスポート（`www/database/csv/` の同名ファイルと同内容の参照用）。 |
| [pdf/260518/定例会参加者リスト2026-05-19.pdf](pdf/260518/定例会参加者リスト2026-05-19.pdf) | DragonFly 定例会参加者リスト（2026-05-19・第208回）。 |
| [pdf/260518/dragonfly_208_20260519_all_full.csv](pdf/260518/dragonfly_208_20260519_all_full.csv) | 定例会参加者 CSV（第208回・`www/database/csv/` 同名参照可）。 |
| [pdf/260526/定例会参加者リスト2026_05_26.pdf](pdf/260526/定例会参加者リスト2026_05_26.pdf) | DragonFly 定例会参加者リスト（2026-05-26・第209回）。 |
| [pdf/260526/dragonfly_209_20260526_corrected_full.csv](pdf/260526/dragonfly_209_20260526_corrected_full.csv) | 定例会参加者 CSV（第209回・`www/database/csv/` 同名参照可）。 |
| [pdf/260609/[NE]DragonFly_新基準MTLR(半年)_5月.pdf](pdf/260609/[NE]DragonFly_新基準MTLR(半年)_5月.pdf) | **PALMS 新基準 MTLR（半年・5月）**。パワーチーム WS（2026-06-10）で PT 候補評価に参照。 |
| [pdf/260609/100点までの道のり_5月.pdf](pdf/260609/100点までの道のり_5月.pdf) | DragonFly **100点までの道のり**（5月版）。 |
| [pdf/260623/定例会参加者リスト2026_06_23.pdf](pdf/260623/定例会参加者リスト2026_06_23.pdf) | DragonFly 定例会参加者リスト（2026-06-23・第212回）。 |
| [pdf/260623/dragonfly_212_20260623_all_full.csv](pdf/260623/dragonfly_212_20260623_all_full.csv) | 定例会参加者 CSV（第212回・`www/database/csv/` 同名参照可）。 |
| [pdf/260623/728162322_28119126191007384_3754338031899008407_n.png](pdf/260623/728162322_28119126191007384_3754338031899008407_n.png) | 第212回定例会 BOR 部屋割り画像。 |
| [pdf/260707/定例会参加者リスト2026_07_07.pdf](pdf/260707/定例会参加者リスト2026_07_07.pdf) | DragonFly 定例会参加者リスト（2026-07-07・第214回）。 |
| [pdf/260707/dragonfly_214_20260707_all_full.csv](pdf/260707/dragonfly_214_20260707_all_full.csv) | 定例会参加者 CSV（第214回・`www/database/csv/` 同名参照可）。 |
| [pdf/260707/735354629_1377467980930646_6566305469416172190_n.png](pdf/260707/735354629_1377467980930646_6566305469416172190_n.png) | 第214回定例会 関連画像。 |
| [pdf/260707/7:7 背景.png](pdf/260707/7:7 背景.png) | 第214回定例会 関連背景画像。 |
| [pdf/260714/定例会参加者リスト2026_07_14.pdf](pdf/260714/定例会参加者リスト2026_07_14.pdf) | DragonFly 定例会参加者リスト（2026-07-14・第215回）。 |
| [pdf/260721/定例会参加者リスト2026_07_21.pdf](pdf/260721/定例会参加者リスト2026_07_21.pdf) | DragonFly 定例会参加者リスト（2026-07-21・第216回）。 |
| [pdf/260721/religo_216_20260721_full.csv](pdf/260721/religo_216_20260721_full.csv) | 定例会参加者 CSV（第216回・full・`www/database/csv/` 同名参照可）。 |
| [pdf/260804/定例会参加者リスト2026_08_04.pdf](pdf/260804/定例会参加者リスト2026_08_04.pdf) | DragonFly 定例会参加者リスト（2026-08-04・第217回）。 |
| [pdf/260804/religo_217_20260804_full.csv](pdf/260804/religo_217_20260804_full.csv) | 定例会参加者 CSV（第217回・full・`www/database/csv/` 同名参照可）。 |
| [pdf/260817/定例会参加者リスト2026_08_18.pdf](pdf/260817/定例会参加者リスト2026_08_18.pdf) | DragonFly 定例会参加者リスト（2026-08-18・第218回）。 |
| [pdf/260817/religo_218_20260818_full.csv](pdf/260817/religo_218_20260818_full.csv) | 定例会参加者 CSV（第218回・full・`www/database/csv/` 同名参照可）。 |
| [pdf/260825/定例会参加者リスト2026_08_25.pdf](pdf/260825/定例会参加者リスト2026_08_25.pdf) | DragonFly 定例会参加者リスト（2026-08-25・第219回）。 |
| [pdf/260825/religo_219_20260825_full.csv](pdf/260825/religo_219_20260825_full.csv) | 定例会参加者 CSV（第219回・full・`www/database/csv/` 同名参照可）。 |
| [pdf/260901/定例会参加者リスト2026_09_01.pdf](pdf/260901/定例会参加者リスト2026_09_01.pdf) | DragonFly 定例会参加者リスト（2026-09-01・第220回）。 |
| [pdf/260901/religo_220_20260901_full.csv](pdf/260901/religo_220_20260901_full.csv) | 定例会参加者 CSV（第220回・full・`www/database/csv/` 同名参照可）。 |
| [pdf/260908/定例会参加者リスト2026_09_08.pdf](pdf/260908/定例会参加者リスト2026_09_08.pdf) | DragonFly 定例会参加者リスト（2026-09-08・第221回）。 |
| [pdf/260908/religo_221_20260908_full.csv](pdf/260908/religo_221_20260908_full.csv) | 定例会参加者 CSV（第221回・full・`www/database/csv/` 同名参照可）。 |
| [pdf/260915/定例会参加者リスト-2026_09_15.pdf](pdf/260915/定例会参加者リスト-2026_09_15.pdf) | DragonFly 定例会参加者リスト（2026-09-15・第222回）。 |
| [pdf/260915/religo_222_20260915_full.csv](pdf/260915/religo_222_20260915_full.csv) | 定例会参加者 CSV（第222回・full・`www/database/csv/` 同名参照可）。 |
| [pdf/260929/定例会参加者リスト-2026_09_29.pdf](pdf/260929/定例会参加者リスト-2026_09_29.pdf) | DragonFly 定例会参加者リスト（2026-09-29・第223回・10期最終）。 |
| [pdf/260929/religo_223_20260929_full.csv](pdf/260929/religo_223_20260929_full.csv) | 定例会参加者 CSV（第223回・full・`www/database/csv/` 同名参照可）。メンバー62／ビジター12／ゲスト1。役職は PDF に無く第222回 CSV を引き継ぎ。Religo `meetings.id` 45。 |
| [pdf/261006/定例会参加者リスト-2026_10_06.pdf](pdf/261006/定例会参加者リスト-2026_10_06.pdf) | DragonFly 定例会参加者リスト（2026-10-06・第224回・11期初回）。 |
| [pdf/261006/religo_224_20261006_full.csv](pdf/261006/religo_224_20261006_full.csv) | 定例会参加者 CSV（第224回・full・`www/database/csv/` 同名参照可）。メンバー63／ビジター10。役職は11期 LT 名簿＋WM サポート5名。Religo `meetings.id` 46。 |
| [pdf/261013/定例会参加者リスト-2026_10_13.pdf](pdf/261013/定例会参加者リスト-2026_10_13.pdf) | DragonFly 定例会参加者リスト（2026-10-13・第225回）。11期の役職欄あり。 |
| [pdf/261013/religo_225_20261013_full.csv](pdf/261013/religo_225_20261013_full.csv) | 定例会参加者 CSV（第225回・full・`www/database/csv/` 同名参照可）。メンバー61／ビジター7／代理出席2。役職は PDF 表記どおり。Religo `meetings.id` 47。 |
| [pdf/260901/788170150_1558415729395888_6801708766292959387_n.png](pdf/260901/788170150_1558415729395888_6801708766292959387_n.png) | 第220回定例会 関連画像。 |
| [pdf/260901/9_1背景.png](pdf/260901/9_1背景.png) | 2026-09-01 用 背景画像（1672×941）。元ファイル名 `9:1背景.png` は `:` が Windows 非対応のため改名。 |
| [pdf/260901/TGX_オンライン体験会_参加者アンケート_20260901_v2.docx](pdf/260901/TGX_オンライン体験会_参加者アンケート_20260901_v2.docx) | TGX オンライン体験会 参加者アンケート（2026-09-01・v2・docx）。 |
| [pdf/NEDragonFly_新基準MTLR半年_8月.pdf](pdf/NEDragonFly_新基準MTLR半年_8月.pdf) | **PALMS 新基準 MTLR（半年・8月）**。5月版: [pdf/260609/[NE]DragonFly_新基準MTLR(半年)_5月.pdf](pdf/260609/[NE]DragonFly_新基準MTLR(半年)_5月.pdf)。 |
| [pdf/260901/役職サポート.pdf](pdf/260901/役職サポート.pdf) | **役職サポート**（2026-09-01 日付フォルダ）。`pdf/役職サポート.pdf` とは別ファイル。 |
| [pdf/役職サポート.pdf](pdf/役職サポート.pdf) | **役職サポート**（docs/pdf 直下。260901 側とは別ファイル）。 |
| [pdf/260714/religo_215_20260714_full_rev2.csv](pdf/260714/religo_215_20260714_full_rev2.csv) | 定例会参加者 CSV（第215回・full・`www/database/csv/` 同名参照可）。 |
| [pdf/260714/dragonfly_215_20260714_members_only.csv](pdf/260714/dragonfly_215_20260714_members_only.csv) | 定例会参加者 CSV（第215回・メンバーのみ）。 |
| [pdf/260714/742324477_1039566875100997_221637905752636707_n.png](pdf/260714/742324477_1039566875100997_221637905752636707_n.png) | 第215回定例会 関連画像。 |
| [pdf/260709/bni_shizuoka_joint_social_roster_normalized.csv](pdf/260709/bni_shizuoka_joint_social_roster_normalized.csv) | **BNI 静岡合同懇親会（2026-07-09）参加者名簿** — 正規化 CSV（43名・17チャプター）。 |
| [pdf/260709/bni_shizuoka_joint_social_roster_print.html](pdf/260709/bni_shizuoka_joint_social_roster_print.html) | 同上 — A4 横向き印刷用 HTML。 |
| [pdf/260709/bni_shizuoka_joint_social_roster_print.pdf](pdf/260709/bni_shizuoka_joint_social_roster_print.pdf) | 同上 — A4 印刷用 PDF。 |
| [pdf/260709/bni_shizuoka_joint_social_roster_mobile.html](pdf/260709/bni_shizuoka_joint_social_roster_mobile.html) | 同上 — スマホ閲覧用 HTML（チャプター別カード・mailto リンク）。 |
| [pdf/260709/generate_roster.py](pdf/260709/generate_roster.py) | 同上 — `source_form_responses.md` から CSV / print / mobile を再生成するスクリプト。`www/public/events/bni-shizuoka-joint-social-20260709/` へも同期。 |
| [../www/public/events/bni-shizuoka-joint-social-20260709/](../www/public/events/bni-shizuoka-joint-social-20260709/) | **同上 — 認証不要の公開 HTML**（nginx 静的配信）。ローカル: http://localhost:86/events/bni-shizuoka-joint-social-20260709/ （`mobile.html` / `print.html`）。 |

### 開発 DB 同期（Git）

| ファイル | 説明 |
|----------|------|
| [../www/database/sync/README.md](../www/database/sync/README.md) | **ローカル MariaDB を Git 同期** — 固定ファイル `dragonfly.sql` を上書き export/import。`make db-export` / `make db-import`。 |
| [../www/database/sync/dragonfly.sql](../www/database/sync/dragonfly.sql) | 開発 DB ダンプ（常に同名上書き・private リポジトリ前提）。 |

### 打合せ・会議メモ（docs/meetings/）

| ファイル | 説明 |
|----------|------|
| [meetings/README.md](meetings/README.md) | **直下・`chapter/`・`team/`・`webmaster/`・`1to1/` の役割分担**（定例会・チームMTG・Webマスター・1to1・提案書）。 |
| [meetings/Dragonfly_chapter_1toMany_Tsugihiro_20260807.md](meetings/Dragonfly_chapter_1toMany_Tsugihiro_20260807.md) | **DragonFly チャプター 1toMany 準備稿**（予定表記 2026-08-07）。**約10分・スライド同期台本**。実施後は議事録へ。 |
| [meetings/Dragonfly_chapter_1toMany_Tsugihiro_20260806_minutes.md](meetings/Dragonfly_chapter_1toMany_Tsugihiro_20260806_minutes.md) | **1toMany 実施議事録（2026-08-06 19:00–20:00 JST）** 次廣登壇。校正済み。**DB:** `meetings.id=33`（`chapter_1tomany`）ローカル＋本番反映済（Phase 299）。 |
| [meetings/Tsugihiro_121_business_share_other_chapter_non_bni.md](meetings/Tsugihiro_121_business_share_other_chapter_non_bni.md) | **121用事業紹介台本（他チャプター／非BNI）**。1toMany本番を外部向けに再構成（約8〜10分・Gensparkプロンプト付き）。DragonFly内実名協業は出さない。 |
| [meetings/Dragonfly_chapter_share_story_Tsugihiro.md](meetings/Dragonfly_chapter_share_story_Tsugihiro.md) | **定例会シェアストーリー台本＋Gensparkプロンプト**（次廣・投影8枚）。**通し原稿A（3分版）・B（4分版・増本さん害虫ブロックFC深掘り★3行入り）の完全版2本立て**。当日の進行で登壇直前に使い分け。締めはギバーズゲイン（まず貢献）。短縮版（約2分30秒）の削り方も併記。 |
| [presentation/受注_見積_請求システム_ご提案_ワーカーブロス様_20260928053048.pdf](presentation/受注_見積_請求システム_ご提案_ワーカーブロス様_20260928053048.pdf) | **ワーカーブロス様 第2回打合せ 提案スライド【確定版・提示用】**（Genspark 3回目・16枚）。レビュー指摘すべて解消、チェックリスト全項目OK。 |
| [presentation/受注_見積_請求システム_ご提案_ワーカーブロス様_20260928051849.pdf](presentation/受注_見積_請求システム_ご提案_ワーカーブロス様_20260928051849.pdf) | ワーカーブロス様 提案スライド（Genspark 2回目・途中稿）。確定版は `…20260928053048.pdf`。 |
| [presentation/受注_見積_請求システム_ご提案_ワーカーブロス様_20260928022814.pdf](presentation/受注_見積_請求システム_ご提案_ワーカーブロス様_20260928022814.pdf) | **ワーカーブロス様 第2回打合せ 提案スライド（Genspark 1回目・16枚）**。金額・URLは一致。要修正5点あり（レビューと修正指示は `proposals/printing_worker_bros_genspark_prompt_20260928.md`）。`(1)` 付きは同一ファイルの重複。 |
| [presentation/BNI_DragonFly_シェアストーリー___次廣_淳_v2.pdf](presentation/BNI_DragonFly_シェアストーリー___次廣_淳_v2.pdf) | **シェアストーリー投影最終版 v2**（2026-09-01 確認・9ページ）。台本と同期。 |
| [presentation/BNI_DragonFly_シェアストーリー___次廣_淳_20260831133146.pptx](presentation/BNI_DragonFly_シェアストーリー___次廣_淳_20260831133146.pptx) | シェアストーリー投影 PowerPoint（2026-08-31 13:31 生成）。 |
| [presentation/BNI_DragonFly_シェアストーリー___次廣_淳_20260831081955.pdf](presentation/BNI_DragonFly_シェアストーリー___次廣_淳_20260831081955.pdf) | シェアストーリー投影 PDF 途中稿（2026-08-31 08:19 生成）。v2 を正とする。 |
| [presentation/1toMany_-_次廣淳___tugilo_20260806090810.pdf](presentation/1toMany_-_次廣淳___tugilo_20260806090810.pdf) | **1toMany 本番スライド**（2026-08-06 生成・13枚）。現場のバラバラを一本に／防水・動物病院／育てているもの／チャプター内／切り出し。 |
| [meetings/Dragonfly_team_1toMany_Tsugihiro_202604.md](meetings/Dragonfly_team_1toMany_Tsugihiro_202604.md) | **スリーバイス 1toMany（2026-04-21）** チーム内5分原稿・連携パターン・Gensparkプロンプト。 |
| [pdf/1to many資料.pdf](pdf/1to%20many資料.pdf) | **1toMany コンセプト資料**（一人の事業を全員で深く知る／想いや背景→視点が返る／聴・問・話・60分進行）。`260807/1toMany_session_guide.pdf` と同内容。 |
| [pdf/260807/1toMany_session_guide.pdf](pdf/260807/1toMany_session_guide.pdf) | 同上（日付フォルダ側コピー）。 |

#### チャプター定例会（docs/meetings/chapter/）

| ファイル | 説明 |
|----------|------|
| [meetings/chapter/README.md](meetings/chapter/README.md) | **定例会議事録の命名**（`chapter_weekly_YYYYMMDD.md`）・YAML・Religo 連携メモ。LTST 名簿は `chapter_ltst_termNN.md`。 |
| [meetings/chapter/chapter_ltst_term11.md](meetings/chapter/chapter_ltst_term11.md) | **DragonFly 11期 LTST**（2026-10〜）。プレジ小中・バイス増本・書記船津。ビジホス＝**木村杏那**（健悟ではない）。STに次廣＝Webマスター、Edu＝横山尚武、Training＝大竹絵理香 等。2026-08-14 ユーザー確定。Religo `member_roles` は10期のまま未反映。 |
| [meetings/chapter/chapter_term11_policy_20260731.md](meetings/chapter/chapter_term11_policy_20260731.md) | **DragonFly 第11期チャプター方針**（小中・2026-07-31）。KGI60／更新70%／入会8%。52名頭打ちの構造と60到達シミュレーション。3ページ目は LT・ST限定の文化リビルド。思想の正本は [運営思想](SSOT/DRAGONFLY_TERM11_OPERATING_PHILOSOPHY.md)。 |
| [meetings/chapter/chapter_weekly_20260512.md](meetings/chapter/chapter_weekly_20260512.md) | **DragonFly 定例会 第207回 2026-05-12**（Zoom）。3週間ぶりの開催。藤井恵理子更新承認、吉田俊之一時退会、清原佳彩美カテゴリー変更、教育「エレベーターピッチ」、MP大竹絵理香（家族も使える福利厚生）/清原佳彩美（サロン向け育毛機器・商材販売）、ビジター6名・ゲスト2名。文字起こし由来の数値不整合は要確認として記録。 |
| [meetings/chapter/chapter_weekly_20260519.md](meetings/chapter/chapter_weekly_20260519.md) | **DragonFly 定例会 第208回 2026-05-19**（Zoom）。参加65・RF118・西岡MP・教育「紹介しやすい人」・増本SS。決定: グロビジ補助8/21・フォーラム締切 **5/22**・対面ランチ二次会表明 **5/26** まで。 |
| [meetings/chapter/chapter_weekly_20260526.md](meetings/chapter/chapter_weekly_20260526.md) | **DragonFly 定例会 第209回 2026-05-26**（Zoom）。参加56・RF110・新メンバー2名承認（米沢・森園）・MP木村・中村・教育「紹介の解像度を上げる」・小中SS。次廣招待ビジター石原氏フォロー対象。 |
| [meetings/chapter/chapter_weekly_20260602.md](meetings/chapter/chapter_weekly_20260602.md) | **DragonFly 定例会 第210回 2026-06-02**（Zoom）。RF146（内部16・外部130）・新メンバー木村アンナ承認・畑山/今西更新承認・MP田渕（庵治石）/松倉（エアロゲル透明断熱フィルム）・教育「3週間の配球」・次廣RF 9件で今週1位。 |
| [meetings/chapter/chapter_weekly_20260609.md](meetings/chapter/chapter_weekly_20260609.md) | **DragonFly 定例会 第211回 2026-06-09**（Zoom）。RF134（内部19・外部115）・新規八田奈緒美・更新竹内駿太・MP倉持/佐藤・教育「バレーボールローテーション」・清原RF15件で1位・久米→原田約900万円RF確認・増本→次廣推薦の言葉・部屋9デモBOR。 |
| [meetings/chapter/chapter_weekly_20260616.md](meetings/chapter/chapter_weekly_20260616.md) | **DragonFly モメンタムトレーニング 2026-06-16**（Zoom）。**定例会回数外**（9回目扱い）。前回定例会=第211回、次回=第212回（6/23予定）。メンバー53名（八田欠席）・ビジター/ゲストなし。 |
| [meetings/chapter/chapter_weekly_20260623.md](meetings/chapter/chapter_weekly_20260623.md) | **DragonFly 定例会 第212回 2026-06-23**（Zoom）。RF160（内部31・外部129）・岡元智美3年目更新・MP船津麻理子/次廣淳・教育「送りバント」・清原佳彩美SS・横山尚武→小中貴晃推薦の言葉・参加人数/統計差分は要確認として記録。 |
| [meetings/chapter/chapter_weekly_20260630.md](meetings/chapter/chapter_weekly_20260630.md) | **DragonFly 定例会 第213回 2026-06-30**（Zoom）。RF134（内部26・外部180・算数不整合要確認）・飯田千帆更新・MP軍司敦哉/竹内駿太・教育「パワーチーム」・船津麻理子コアバリュー「承認」・木村健悟SS・増本→木村杏那推薦の言葉・次廣初スライド進行・佐藤→望月RF成約確認。 |
| [meetings/chapter/chapter_weekly_20260707.md](meetings/chapter/chapter_weekly_20260707.md) | **DragonFly 定例会 第214回 2026-07-07**（Zoom）。参加57・6月度RF531/サンキュー約1億720万円・今週RF135（内訳算数不整合要確認）・ビジター5名全員入会決定・MP里見允二/原田里織・教育「LCDメソッド」・小中貴晃2年更新・6月度表彰。 |
| [meetings/chapter/chapter_weekly_20260714.md](meetings/chapter/chapter_weekly_20260714.md) | **DragonFly 定例会 第215回 2026-07-14**（Zoom）。参加58（CSVはV8）・今週RF147（内24/外123）・累計サンキュー約12億9465万円・竹村裕司入会・飯田香更新・MP今村千絵/久米加代子・SS西浦雅・教育「ピックアンドロール」・推薦増本→山本葉子・BOD 7/28予告。 |
| [meetings/chapter/chapter_weekly_20260721.md](meetings/chapter/chapter_weekly_20260721.md) | **DragonFly 定例会 第216回 2026-07-21**（Zoom）。参加61（CSVはV11）・小森保人入会・MP横山尚武/山本葉子・SS飯田千帆・教育は西浦雅「パワーチームを見つける」・RFベスト1位次廣10件・加藤隆太退会・BOD 7/28告知。 |
| [meetings/chapter/chapter_weekly_20260804.md](meetings/chapter/chapter_weekly_20260804.md) | **DragonFly 定例会 第217回 2026-08-04**（Zoom・英語要約を翻訳校正）。参加約69・新メンバー3名入会（佐藤久/横山大樹/福島和也）・MP藤井恵理子/今西俊明・SS岡元智美・教育GBM 8/21・RF161（次廣同率3位8件）・7月表彰・累計RF28,029。 |
| [meetings/chapter/chapter_weekly_20260818.md](meetings/chapter/chapter_weekly_20260818.md) | **DragonFly 定例会 第218回 2026-08-18**（Zoom要約を校正）。参加69・RF189（内34/外155）・更新渡邊真大・MP望月雅幸/飯田千帆・SS福上大輝（BNI経由7,000万超）・教育コートサーフェス・SBOD 9/3・7月サンキュー1,416万・累計RF28,029。 |
| [meetings/chapter/chapter_weekly_20260825.md](meetings/chapter/chapter_weekly_20260825.md) | **DragonFly 定例会 第219回 2026-08-25**（Zoom要約を校正）。参加69・八島国博入会・MP増本/芳賀（カテゴリ変更・マスト）・SS竹内（小中×法人保険）・教育ミックスダブルス・RF142（飯田千帆20件1位）・松倉→田渕1,500万確認。 |
| [meetings/chapter/chapter_weekly_20260901.md](meetings/chapter/chapter_weekly_20260901.md) | **DragonFly 定例会 第220回 2026-09-01**（英語Zoom要約を翻訳・校正）。CSV80名・中村啓吾更新・MP飯田香(Libero)/梅澤朗広(TGX)・SS次廣・教育ゴルフ×誠実さ・RFベスト平岡9件・8月サンキュー約1,693万・SBOD 9/3。 |
| [meetings/chapter/chapter_weekly_20260908.md](meetings/chapter/chapter_weekly_20260908.md) | **DragonFly 定例会 第221回 2026-09-08**（Zoom要約を校正）。参加68（CSV75行）・田村鈴夏/宮脇トニー入会・MP木村杏那/森園友喜・SS飯田香・教育バトンパス（テイクオーバーゾーン）・RF162（梅澤朗広25件1位）・推薦小中→飯田千帆・8月サンキュー約1,693万。 |
| [meetings/chapter/chapter_weekly_20260915.md](meetings/chapter/chapter_weekly_20260915.md) | **DragonFly 定例会 第222回 2026-09-15**（Zoom要約を校正）。10期残り2回・参加69（CSV73）・佐久間康丞更新・MP山口薫/渡邊真大・教育横山尚武（商品より売り方と相手）・RF171（八島国博15件1位）・申込書11枚。 |
| [meetings/chapter/chapter_weekly_20261201.md](meetings/chapter/chapter_weekly_20261201.md) | **DragonFly 定例会 第231回（11期第8回）2026-12-01**（Zoom文字起こしを校正）。参加63（CSV66）・MP福士利明/大竹絵理香・SS八島国博・教育「グラス理論」・RF148（佐藤久22件1位）・推薦岡元→高橋・RF真正度 海沼→清原（約800万）・廣田誠悟退会・求めるリファーラル一覧§8。 |
| [meetings/chapter/chapter_weekly_20261124.md](meetings/chapter/chapter_weekly_20261124.md) | **DragonFly 定例会 第230回（11期第7回）2026-11-24**（Zoom要約を校正）。参加65（CSV69）・入会式 岡治昂樹/稲葉海斗・MP佐藤久（耳かき専門店FC）・SS岡元智美・教育「今じゃないは断られたわけじゃない」・DC茂木禄人講話・RF131（八島11件1位）・推薦大竹→軍司・今村千絵退会・NCAS の ID 再登録不具合を次廣が横串へ報告。 |
| [meetings/chapter/chapter_weekly_20261117.md](meetings/chapter/chapter_weekly_20261117.md) | **DragonFly 定例会 第229回（11期第6回）2026-11-17**（Zoom要約を校正）。参加66（CSV75）・MP横山大樹/福島和也・SS原田里織・教育「価格と価値の相関性」・RF192（八島18件1位）・推薦大竹→佐藤久・RF新制度 松倉→渡邊・山本洸太/太田一誠が本日付退会・ゲスト難波は12〜1月入会見込み・12/15 MP里見/清原。 |
| [meetings/chapter/chapter_weekly_20261110.md](meetings/chapter/chapter_weekly_20261110.md) | **DragonFly 定例会 第228回（11期第5回）2026-11-10**（Zoom要約を校正）。参加73（CSV77）・MP平山真由美/小森保人・SS平岡国彦・教育「顧客の4つの温度感」・RF256（八島25件1位）・10月サンキュー1,812万・推薦今村→山本葉子・オリエンは富永年内入会手続き・岡治当日申込意向。 |
| [meetings/chapter/chapter_weekly_20261027.md](meetings/chapter/chapter_weekly_20261027.md) | **DragonFly 定例会 第227回（11期第4回）2026-10-27**（Zoom要約を校正）。参加69・小渕茉那虎入会・福上大輝更新・MP小中貴晃(ClaudeCode)/竹村裕司・SS横山尚武（8ヶ月で約800万）・教育農耕型・RF174（長谷川貴志18件1位）・9月サンキュー約4,226万・推薦次廣→米澤・次回11/10。 |
| [pdf/261201/定例会参加者リスト-2026_12_01.pdf](pdf/261201/定例会参加者リスト-2026_12_01.pdf) | DragonFly 定例会参加者リスト（2026-12-01・第231回）。 |
| [pdf/261201/religo_231_20261201_full.csv](pdf/261201/religo_231_20261201_full.csv) | 定例会参加者 CSV（第231回・full・`www/database/csv/` 同名参照可）。メンバー59（うちリージョン3）／ビジター4／ゲスト2／代理1。Religo `meetings.id` 58。今村千絵が外れ、廣田誠悟は当日退会。 |
| [pdf/261124/定例会参加者リスト-2026_11_24.pdf](pdf/261124/定例会参加者リスト-2026_11_24.pdf) | DragonFly 定例会参加者リスト（2026-11-24・第230回）。 |
| [pdf/261124/religo_230_20261124_full.csv](pdf/261124/religo_230_20261124_full.csv) | 定例会参加者 CSV（第230回・full・`www/database/csv/` 同名参照可）。メンバー60（うちリージョン3）／ビジター7／ゲスト1／代理1。Religo `meetings.id` 56。太田一誠・山本洸太が外れ、新メンバー岡治昂樹・稲葉海斗を追加。 |
| [pdf/261117/定例会参加者リスト-2026_11_17.pdf](pdf/261117/定例会参加者リスト-2026_11_17.pdf) | DragonFly 定例会参加者リスト（2026-11-17・第229回）。 |
| [pdf/261117/religo_229_20261117_full.csv](pdf/261117/religo_229_20261117_full.csv) | 定例会参加者 CSV（第229回・full・`www/database/csv/` 同名参照可）。メンバー60（うちリージョン3）／ビジター12／ゲスト1／代理2。Religo `meetings.id` 53。佐久間康丞が名簿から外れた。リージョンは茂木禄人DC・藤田磨紀エリアディレクター・木下馨。 |
| [pdf/261110/定例会参加者リスト-2026_11_10.pdf](pdf/261110/定例会参加者リスト-2026_11_10.pdf) | DragonFly 定例会参加者リスト（2026-11-10・第228回）。 |
| [pdf/261110/religo_228_20261110_full.csv](pdf/261110/religo_228_20261110_full.csv) | 定例会参加者 CSV（第228回・full・`www/database/csv/` 同名参照可）。メンバー61／ビジター12／ゲスト3／代理1。Religo `meetings.id` 52。渡邊真大カテゴリ→遺品整理（関東）。 |
| [pdf/261027/定例会参加者リスト-2026_10_27.pdf](pdf/261027/定例会参加者リスト-2026_10_27.pdf) | DragonFly 定例会参加者リスト（2026-10-27・第227回）。 |
| [pdf/261027/religo_227_20261027_full.csv](pdf/261027/religo_227_20261027_full.csv) | 定例会参加者 CSV（第227回・full・`www/database/csv/` 同名参照可）。メンバー61／ビジター10／代理1。Religo `meetings.id` 51。 |
| [pdf/261027/部屋割り.png](pdf/261027/部屋割り.png) | 第227回 ブレイクアウトルーム部屋割り。 |
| [pdf/261020/定例会参加者リスト-2026_10_20.pdf](pdf/261020/定例会参加者リスト-2026_10_20.pdf) | DragonFly 定例会参加者リスト（2026-10-20・第226回）。CSV 未作成。 |
| [meetings/chapter/chapter_weekly_20260616_momentum_script.md](meetings/chapter/chapter_weekly_20260616_momentum_script.md) | **モメンタムトレーニング進行原稿**（2026-06-16）。BOR 6テーマの冒頭・各室ガイド・締め。 |
| [meetings/chapter/chapter_weekly_20260616_momentum_bor_tsugihiro.md](meetings/chapter/chapter_weekly_20260616_momentum_bor_tsugihiro.md) | **モメンタム BOR — 次廣個人原稿**（2026-06-16）。6テーマ各30秒版。メインプレ §4.1 反映。 |
| [meetings/chapter/chapter_training_funatsu_otake_20261203.md](meetings/chapter/chapter_training_funatsu_otake_20261203.md) | **書記兼会計×トレーニング担当打合せ**（船津麻理子×大竹絵理香・**2026-12-03 JST 19:45–21:00**）。受講管理シート定着、受講率約38%、**1月から10ポイント制＋朝礼スタンプカード（えりかのパン祭り）**、12/10 LTSTでシート説明（次廣）、来週定例で大竹が発表。Zoom要約を校正。 |
| [meetings/chapter/chapter_momentum_prep_20261202.md](meetings/chapter/chapter_momentum_prep_20261202.md) | **12/8 モメンタム事前打合せ**（ディレクター・LT・ビジホス・エデュケーション・Webマス・**2026-12-02 JST 10:00–11:00**）。Say Hello／コーヒーセッション（パターン1）／応援したい人リスト。体験談前後半各3名。BPデー 12/22。校正: なおむ→横山尚武、やしま→八島、畑山→畠山、ベストクライアント→ベストパートナー。 |
| [meetings/chapter/chapter_bod_20260728.md](meetings/chapter/chapter_bod_20260728.md) | **DragonFly BOD 2026-07-28**（火 09:45–12:15・約79名）。**定例会回数外**。司会山崎勇一/藤田磨紀。RM 98%/3%、BOR4回、体験談（藤井恵理子・中村啓吾）、ステージ別課題、ベネフィット5+1、費用324,000円、平山締め、海沼×次廣事後対話。入会意向はオリエン集計待ち。 |
| [meetings/chapter/chapter_bod_20260728_bor_tsugihiro.md](meetings/chapter/chapter_bod_20260728_bor_tsugihiro.md) | **BOD 2026-07-28 次廣 BOR発言メモ**。BO①〜⑤（現状と目標・欲しい/出せるRF・成功の鍵＝予定固定 等）。招待4名メモ付き。 |
| [meetings/chapter/chapter_orientation_practice_20260828.md](meetings/chapter/chapter_orientation_practice_20260828.md) | **疑似オリエン体験会 2026-08-28**（金 15:00–16:00・Zoom）。**定例会回数外**。岡元進行・平岡オリエン。ロールプレイ4本（火曜ロック／お金／他チャプター／アンケートNO）。録画共有予定。校正: 東京LED→NE、エヌキャス→Nキャス、梅田→梅澤（仮説）、松本→増本（仮説）。 |
| [meetings/chapter/chapter_dragonfly_lab.md](meetings/chapter/chapter_dragonfly_lab.md) | **DragonFly 研究室（1toMany シリーズ・累積 1 ファイル）**。**定例会回数外**。**第2回 2026-10-27（火）16:00–TODO・Zoom**: 横山尚武「クロスセルビジネス戦略」（入会7〜8ヶ月で入金済約450万・見込込800〜1,000万、4人×11通り、小中と AI 事業支援会社を 9/29 創業、「AI社員」商標申請中）／太田一誠「ピュアバブル」深掘り（236,000円＋工事費、仕入160,000円・差益76,000円/本、1本から・加盟料なし、代理店4→20→47都道府県、トリガー「収支改善・新商材」）。Q&A 木村杏那・佐藤久・渡邊・小森・佐藤拓斗・原田・次廣。**第1回（増本）は要約待ち**。校正: コナッチ→小中、一世→太田一誠、Anna→木村杏那、「ピュアバブルの商標 AI社員派遣」→横山の商標に訂正。 |
| [pdf/260616/dragonfly_momentum_20260616_members_only.csv](pdf/260616/dragonfly_momentum_20260616_members_only.csv) | モメンタムトレーニング参加者 CSV（メンバーのみ・八田欠席）。 |

#### チーム MTG（docs/meetings/team/）

| ファイル | 説明 |
|----------|------|
| [meetings/team/README.md](meetings/team/README.md) | **チーム MTG 議事録の命名**（`team_<slug>_YYYYMMDD.md`）・YAML・**SPEC-018** DB 連携（`import-team-minutes`・未実装）。 |
| [meetings/team/team_givan_20261006.md](meetings/team/team_givan_20261006.md) | **チームGIVAN（ギバン）初回 2026-10-06**（火 16:00– JST・Zoom・終了時刻 TODO）。チーム名・火曜固定・サンキューは税込。定例会ルール、BNIゲーム、推薦の言葉。10/13休止、10/20は増本さんの1to1を代替。校正: 甲斐沼→海沼、さとみ→里見允二、なおも→横山尚武、マスモス→増本。Religo `meetings.id` 43。 |
| [meetings/Dragonfly_chapter_share_story_Tsugihiro_20261201.md](meetings/Dragonfly_chapter_share_story_Tsugihiro_20261201.md) | **次廣 シェアストーリー第2弾 台本（たたき台）**（2026-12-01 定例会・3分）。トレーニング → BORで出会い → 再会して2回目の1to1 → 雑談の悩み → 提案 → 受注、の道筋を軸に。今期約2,000万円・経費ほぼゼロ、身についた3つ。事例の相手・困りごと・金額の出し方は要確認。 |
| [meetings/Dragonfly_chapter_share_story_Tsugihiro_20261215.md](meetings/Dragonfly_chapter_share_story_Tsugihiro_20261215.md) | **次廣 シェアストーリー第3弾 台本**（ロールモデル施策）。**定例会版**（12/15・トレーニング中心・約3分15秒・スライド8枚）と**BOD版**（フル・約4分・12枚）の二本立て。ビジター・新メンバー向け。入会後約2,000万円（うちBNI約600万円）、三つの行動（トレーニング＝出会いと学び／記憶に期待せず記録／自分の困りごともまずBNIで）、1to1 240回超と来年の種まき。尺の調整・根拠つき。 |
| [presentation/share_story_tsugihiro_20261215.pdf](presentation/share_story_tsugihiro_20261215.pdf) | **12/15 シェアストーリー投影スライド・定例会版（8枚・16:9）**。トレーニング中心。売上のドーナツ、出会いの流れ図、他チャプターの方を仲間につなぐ図（毎週2件以上）、答え合わせと具体的な伝え方、1to1 240回超、先回りの提案と種まき。編集用 [HTML](presentation/share_story_tsugihiro_20261215.html)、背景 [assets/bni_share_story_bg.png](presentation/assets/bni_share_story_bg.png)。 |
| [presentation/share_story_tsugihiro_bod_full.pdf](presentation/share_story_tsugihiro_bod_full.pdf) | **シェアストーリー投影スライド・BOD版（12枚）**。定例会版に「入会前」「3つの行動」「記録」「困ったら仲間に」を加えたフル版。BOD（2027-02-02 予定）用に保管。編集用 [HTML](presentation/share_story_tsugihiro_bod_full.html)。 |
| [meetings/team/team_givan_20261201.md](meetings/team/team_givan_20261201.md) | **チームGIVAN 第7回 2026-12-01**（火 15:00–16:00 JST・Zoom）。稲葉海斗さん（漸進設計）事業紹介。FBは「サービスより人間性を前面に」で1to1資料を大幅リニューアル合意。先輩の1to1スタイル共有。12/8フォーラムNCAS登録、12/15里見MP目標ビジター3名、12/8モメンタム（ビジターなし）。WMノーミス・朽木さん称賛。校正: さとみ→里見、伴奏→伴走、Nキャス→NCAS。事前アジェンダは末尾。 |
| [meetings/team/team_givan_20261124.md](meetings/team/team_givan_20261124.md) | **チームGIVAN 第6回 2026-11-24**（火 15:00– JST・Zoom・出席3名・終了TODO）。トレーニング制度の活用（受講順が伝わらない、告知停止、グラデュエート返金20,900円）、次廣のトレーニング経由2,000万円事例を 12/1 SS の軸に、退会・欠席状況とメンバーシップ後任未定、賞賛と発言機会、アンバサダー／ディレクター。12/22 オープンデー目標3名。**LTST共有用の雰囲気メモ**つき。 |
| [meetings/team/team_givan_20261117.md](meetings/team/team_givan_20261117.md) | **チームGIVAN 第5回 2026-11-17**（火 15:00– JST・Zoom・終了TODO）。渡邊さん1toMany: 着物→遺品整理（関東）でトータル買取、ネット販売9割超、最優先は不動産売買・仲介業者、法人8割へ。Webマスター外注化（カムイチャプター純増18名の例）を次廣がLTへ提案。パワーチームはターゲット共通・少数精鋭。12/22 BBPデー各自1名招待、GBMは里見さんでほぼ決定、今西12/15助産師ビジター。校正: ひろし→廣田（推定）、YEG＝商工会議所青年部。事前アジェンダ・台本は末尾。 |
| [meetings/team/team_givan_20261110.md](meetings/team/team_givan_20261110.md) | **チームGIVAN 第4回 2026-11-10**（火 15:00–16:00 JST・Zoom）。今西さん1toMany: ファボローネの課題（ガチョウが卵を産まない、24エリアの箱は空、オーナー意識）、0→1は「自社アプリ月5,000円」訴求、BNI内飲食店へ直接アプローチ、紹介は興味確認してからつなぐ（7割成約）。渡邊さんカテゴリー→遺品整理。GBM代表は久米さんに確認。次回 11/17 は渡邊さん1toMany。校正: Satomi→里見、鈴木千恵→鈴木知恵、久米→久米加代子。事前アジェンダ・台本は末尾。 |
| [meetings/team/team_givan_20261027.md](meetings/team/team_givan_20261027.md) | **チームGIVAN 第3回 2026-10-27**（火 15:00– JST・Zoom・終了TODO）。出席は今西・次廣の2名で1on1形式。柴田篤志チップ投げ銭案件（手数料50%）、今西3社連携（HP×MEO×ファボローネ・初期3万）、BOR→受注事例を小中相談でSS化、Chromeフィッシング対処、里見GBM立候補確定見込み、11月1toManyは今西担当。校正: コナッチ→小中、太田恵梨香→大竹絵理香、安島→八島。事前アジェンダ・台本は末尾。 |
| [meetings/team/team_givan_20261020.md](meetings/team/team_givan_20261020.md) | **チームGIVAN 第2回 2026-10-20**（火 15:00– JST・Zoom・終了TODO）。15:00開始確定・最大1時間。ルール§2確認、推薦の言葉は月1件（相手のプロフィールのため）、TL＝診断書、1toManyは11/10以降・第1話者今西、11/3休止、対面1/16-17出席回収。校正: さとみ→里見、安島→八島、倉本→倉持、木川→紀川。事前アジェンダ・進行台本は末尾。 |
| [meetings/team/team_threebiz_20260609.md](meetings/team/team_threebiz_20260609.md) | **スリーバイス チームMTG 2026-06-09**（火 8:00–8:45 JST・Zoom）。**BOD（7/28）** 向け40人リスト戦略・チーム目標ビジター3〜4名・入会率10%・メンバー別リストレビュー・推薦の言葉・大名優勝特典。次廣×石原氏はチーム目標の半分見込み。 |
| [meetings/team/team_threebiz_20260616.md](meetings/team/team_threebiz_20260616.md) | **スリーバイス チームMTG 2026-06-16**（火 8:00–・早期解散）。モメンタム週・カテゴリー設定ガイドライン・来週以降パーソナル軸セッション決定・横山氏カテゴリー変更提出方針。 |
| [meetings/team/team_threebiz_20260623.md](meetings/team/team_threebiz_20260623.md) | **スリーバイス チームMTG 2026-06-23**（火 8:00–8:45 JST・Zoom）。横山尚武さんのパーソナル軸共有回。辻堂・バンコク生活、不動産営業、ベンチャー/Uber Eats 展開、AI教育事業ダッシュキャンプ、家族・価値観、BNIとの親和性、次回次廣回を整理。 |
| [meetings/team/team_threebiz_20260630.md](meetings/team/team_threebiz_20260630.md) | **スリーバイス チームMTG 2026-06-30 準備稿**（火 8:00–8:45 JST・Zoom予定）。次廣によるReligo共有メインスピーカー回。PDFプレゼン資料14枚に合わせたスライド順の20分話者原稿、Religoの読み方（レリゴ）・発音記号風のつかみ・`ligo` はラテン語で「繋ぐ」という語源、ビジター招待の貢献と週2リファーラル目標、記憶力を記録力で補う思想、Zoom要約コピペ→AI下書き＋人の確認、A/B/C/Dの紹介経路と二段階リファーラル連鎖、他者121秘匿とつながり可視化、Givers Gain整合、開発ドキュメント照合メモ、図解・絵中心のGensparkスライド生成プロンプト・修正プロンプト。 |
| [meetings/team/team_threebiz_20260707.md](meetings/team/team_threebiz_20260707.md) | **スリーバイス チームMTG 2026-07-07**（火 8:00–8:45 JST・Zoom）。GBM予定入力督促ののち、**山本洸太**さんのプライベート自己紹介回。5LDK一軒家・映画・漫画・恋愛エピソード・画家「みこしばコーター」・幼少期逸話。**7/9** 静岡NEリージョン合同懇親会（約45名）が山本さんの飲食店で開催予定。 |
| [meetings/team/team_threebiz_20260714.md](meetings/team/team_threebiz_20260714.md) | **スリーバイス チームMTG 2026-07-14**（火 8:00–8:45 JST・Zoom・予定超過）。**軍司敦哉**さんのパーソナル軸共有回。気仙沼限界集落出身・震災・税理士法人→LINE独立・夫婦の鉄則・Q&A。MT連絡（チームラインスコア・イベント回答）・GBM参加確認。 |
| [meetings/team/team_threebiz_20260721.md](meetings/team/team_threebiz_20260721.md) | **スリーバイス チームMTG 2026-07-21**（火 8:00–8:45 JST・Zoom）。**米澤侑桂**さんのパーソナル軸共有回。鹿児島・母との死別・パティシエ→ウェブデザイン、「反応率にこだわる」理念・AI時代ビジョン・Q&A。BODゲーム／コネクト入力を7/28 BOD前までに完了。 |
| [meetings/team/team_threebiz_20260804.md](meetings/team/team_threebiz_20260804.md) | **スリーバイス チームMTG 2026-08-04**（火 8:00–8:45 JST・Zoom）。**小中貴晃**さんのライトニングトーク形式パーソナル共有（京都・工繊大・エンジ→営業→取締役・上場準備・家族）。パワーチーム（業種軸／課題バリューチェーン）・121＝バッターボックス。グロビジ証明8/21・SBOD/POD即時登録・来週休み・再来週WS。 |
| [meetings/team/team_threebiz_20260602.md](meetings/team/team_threebiz_20260602.md) | **スリーバイス チームMTG 2026-06-02**（火 8:00–8:45 JST・定例会前）。**新メンバー 米澤 侑桂** 加入。**自己紹介・ビジネス紹介**から開始。次廣×米澤 **121 2026-04-08 実施済み**（`one_to_ones.id=12`）。MTG 後追記枠あり。 |
| [meetings/team/team_threebiz_20260519.md](meetings/team/team_threebiz_20260519.md) | **スリーバイス チームMTG 2026-05-19**（火 8:00–8:45 JST・Zoom）。小中氏 AI/Claude Code 共有、BOD ビジター4名選抜（期限 **6/16**）、パワーチーム連携・セキュリティ議論。次廣×小中 ローカルLM 1to1 予定。 |

#### Webマスターチーム（docs/meetings/webmaster/）

| ファイル | 説明 |
|----------|------|
| [meetings/webmaster/README.md](meetings/webmaster/README.md) | **Webマスターチーム議事録の命名**（`webmaster_<topic>_YYYYMMDD.md`）・YAML・関連 1to1 リンク。 |
| [meetings/webmaster/webmaster_term11.md](meetings/webmaster/webmaster_term11.md) | **11期 WM 入口**（2026-10-04 14:53 JST）。11期 Zoom背景（米澤さん）完成。配布案内未送信。Religo `meetings.id` 35〜37・41・44。 |
| [meetings/webmaster/webmaster_term11_ltst1_prep_20260902.md](meetings/webmaster/webmaster_term11_ltst1_prep_20260902.md) | **11期 第1回 LTST（2026-09-02 20:00 JST）Webマス準備メモ**。[LTST情報まとめ](https://docs.google.com/spreadsheets/d/1ZthGRP71W1iL0fTsADK6Al9LZP_DrT-Ip54CZyoQSck/edit) の Webマス行の写し、30秒進捗、Microsoft 365 1ライセンスの §10 物差しと代替案、他行との接点、持ち帰り確認6点。会後欄は空。 |
| [meetings/webmaster/webmaster_handover_20260603.md](meetings/webmaster/webmaster_handover_20260603.md) | **Webマスター業務引き継ぎ 2026-06-03 JST 20:00–21:00**（Zoom）。次廣が倉持から朝礼スライド統合・定例会 Zoom 操作（レコーディング／スポットライト）を引き継ぎ。**初回作業 2026-06-09（月）午前**。AI 協業・リストマーケ・パワーチーム等も議論。 |
| [meetings/webmaster/webmaster_kudo_yuji_20260821.md](meetings/webmaster/webmaster_kudo_yuji_20260821.md) | **工藤祐司（元WM・退会済）×次廣×小中×増本 2026-08-21 午後**（Zoom・時刻 TODO）。属人化／自動化ミス／提出遅れ。原点回帰（PPT手作業）・月曜正午締切・並行スライド操作。棚卸しは [2026-08-22 倉持](meetings/webmaster/webmaster_handover_20260822.md) で実施。校正: 倉本→倉持、梅沢→梅澤。 |
| [meetings/webmaster/webmaster_handover_20260822.md](meetings/webmaster/webmaster_handover_20260822.md) | **倉持賢一（9・10期WM）→次廣（11期WM）棚卸し 2026-08-22 JST 20:00–22:00**（Zoom）。`meetings.id=37`。アカウント／NextCloud 500GB／Claude Code Pipeline／旧→新Nキャス／BORアプリ。継続廃止は未決。校正: 軍事→軍司、福祉→福士、持ちづき→望月、佐賀→芳賀。 |
| [meetings/webmaster/webmaster_task_inventory_20260822.csv](meetings/webmaster/webmaster_task_inventory_20260822.csv) | **WMタスク棚卸し表**（2026-08-24 09:20 JST）。WM-01〜40＋個人・良かれ WM-41〜54。所要分は空欄。判断は未決。[Sheets](https://docs.google.com/spreadsheets/d/1TWadVczKpOXQTy76-3cij-kYOTfFi2eGl7bHyoKrsh4/edit)。説明: [webmaster_task_inventory_20260822.md](meetings/webmaster/webmaster_task_inventory_20260822.md)。 |
| [meetings/webmaster/webmaster_support_invite_20260826.md](meetings/webmaster/webmaster_support_invite_20260826.md) | **11期 WMサポートお声がけ**（2026-08-26 23:57 JST 閉じ）。梅澤・太田・軍司・竹村・米澤の5名快諾。個別快諾時刻は TODO。 |
| [meetings/webmaster/webmaster_term11_goals_20260827.md](meetings/webmaster/webmaster_term11_goals_20260827.md) | **11期 WM 目標とチームの約束**（2026-08-27 00:36 JST）。問題・課題・ユウジさんのエッセンス。役割と廃止判断は未決。 |
| [meetings/webmaster/webmaster_term11_messenger_group_20260828.md](meetings/webmaster/webmaster_term11_messenger_group_20260828.md) | **11期 WM グループ開設メッセージ**（2026-08-28 23:56 JST 送信済み）。 |
| [meetings/webmaster/webmaster_term11_pc_survey_20260828.md](meetings/webmaster/webmaster_term11_pc_survey_20260828.md) | **11期 WM PC環境アンケート**（2026-08-30 18:15 JST）。6名回答。米澤さんのみブラウザ版 PPT。[シート](https://docs.google.com/spreadsheets/d/1IZN1u1OjXMvDVZTrnQHEYG05YqsxcejqkB-D5GHQVTg/edit)。 |
| [meetings/webmaster/webmaster_term11_pc_konaka_20260830.md](meetings/webmaster/webmaster_term11_pc_konaka_20260830.md) | **11期 WM 運営PC・PPT 1ライセンス**（2026-08-30 18:11 JST）。こなっち相談下書き。個別送信せず **2026-09-02 LTST 全体協議事項へ切替**。 |
| [meetings/webmaster/webmaster_term11_meeting1_chouseisan_20260829.md](meetings/webmaster/webmaster_term11_meeting1_chouseisan_20260829.md) | **11期 WM 第1回ミーティング**。**2026-09-14（月）19:00–20:00 JST 確定**（2026-08-30 12:39 JST）。[調整さん](https://chouseisan.com/s?h=b220119717c94e9bb43606c0f29973bb)。 |
| [meetings/webmaster/webmaster_term11_tlt_workshop_20260912.md](meetings/webmaster/webmaster_term11_tlt_workshop_20260912.md) | **11期 WM サポートチームWS案内**（2026-09-12 16:52 JST・未送信）。10/1 または 10/9。NCAS「サポートチーム」検索。WS後は脱出スレ離脱可。視聴済みでもWS。 |
| [meetings/webmaster/webmaster_term11_meeting1_20260914_preread.md](meetings/webmaster/webmaster_term11_meeting1_20260914_preread.md) | **11期 WM 第1回事前資料**（チーム配布・未送信）。顔合わせ。大事にしたいことを一緒に確認する。担当は決めない。 |
| [meetings/webmaster/materials/webmaster_term11_meeting1_20260914_preread.html](meetings/webmaster/materials/webmaster_term11_meeting1_20260914_preread.html) | **同・A4横2枚図版**（印刷用 HTML）。CDNなし。 |
| [meetings/webmaster/materials/webmaster_term11_meeting1_20260914_preread.pdf](meetings/webmaster/materials/webmaster_term11_meeting1_20260914_preread.pdf) | **同・A4横2枚 PDF**（チーム配布用）。作業用の語は載せない。 |
| [meetings/webmaster/webmaster_term11_umezawa_reaction_20260913.md](meetings/webmaster/webmaster_term11_umezawa_reaction_20260913.md) | **梅澤さん 事前資料への反応**（2026-09-13 10:04 / 10:25 / 16:06）。なぜやるか。動画は LTST。アカウントは写さない。14日は切らない。 |
| [meetings/webmaster/webmaster_term11_video_purpose_effect_20260913.md](meetings/webmaster/webmaster_term11_video_purpose_effect_20260913.md) | **定例会動画の目的と効果**（2026-09-13 20:54 JST・調査・未決）。録る／切る／整える／出す。視聴と所要は未測。14日は切らない。 |
| [meetings/webmaster/webmaster_term11_roles_20261208.md](meetings/webmaster/webmaster_term11_roles_20261208.md) | **12/8 モメンタム Webマス担当**（2026-12-04・未送信）。進行はディレクター。BOR 作成のみ。 |
| [meetings/webmaster/webmaster_term11_invite_okura_20261201.md](meetings/webmaster/webmaster_term11_invite_okura_20261201.md) | **大倉拓朗さん Webマスサポートお声がけ**（2026-12-01・未送信）。堅実・真面目。121・定例会から拾った思い版。 |
| [meetings/webmaster/webmaster_passport_script.md](meetings/webmaster/webmaster_passport_script.md) | **新入会向け Webマスター・パスポート進行台本（正本）**（2026-12-07 11:54 JST）。Canva 11期・小渕／稲葉／岡治の実施を反映。つなぐ＝1RF、内部1,000円、発表週入力、1to1の質、10+10、NCASショップ確認。 |
| [meetings/webmaster/webmaster_term11_roles_20261117.md](meetings/webmaster/webmaster_term11_roles_20261117.md) | **11/17 定例会 Webマス担当表**（2026-11-16・未送信）。BOR 米澤／竹村、朝礼 軍司デビュー、スライド 梅澤・次廣・竹村。 |
| [meetings/webmaster/webmaster_region_tne_yokogushi_20261117.md](meetings/webmaster/webmaster_region_tne_yokogushi_20261117.md) | **東京NEリージョン Webマス横串ミーティング（11月）議事録**（2026-11-17 12:15–13:00 JST・毎月第3火曜）。bni-tne.com 停止中は PDF 申し込み、旧Nキャスのショップを新Nキャスへ統合（12月中旬）、YouTube 出演募集、NEビジョン note。次回 2026-12-15（Webマス・OCC 合同）。 |
| [meetings/webmaster/webmaster_term11_successor_yokoyama_20261116.md](meetings/webmaster/webmaster_term11_successor_yokoyama_20261116.md) | **太田一誠さん退会（11/17）→ 後任 横山大樹さん打診**（2026-11-16・未送信）。121 から拾った人となり・思い版の個別文面・太田さん感謝・手順。 |
| [meetings/webmaster/webmaster_term11_roles_20261027.md](meetings/webmaster/webmaster_term11_roles_20261027.md) | **10/27 定例会 Webマス担当表**（2026-10-24・未送信）。BOR 米澤／軍司、スライド 一誠・梅澤・竹村・次廣。Messenger 用コピー。 |
| [meetings/webmaster/webmaster_term11_bor_training_20261020.md](meetings/webmaster/webmaster_term11_bor_training_20261020.md) | **Webマス BOR 作成講座 議事録**（2026-10-20 21:00–22:00・軍司さん）。当日の BOR 手順 7 段階、交換で 2回目 ON、失敗と対策、決定・アクション。Religo `meetings.id` 49。 |
| [meetings/webmaster/webmaster_term11_ltst_report_20261020.md](meetings/webmaster/webmaster_term11_ltst_report_20261020.md) | **LTST Webマス報告・相談（10/20週・未送信）**。スクショ確認／BOR 講座／横串 MTG。相談: 2回目 BOR 前の感想 2人固定。 |
| [meetings/webmaster/webmaster_term11_zoom_update_20261020.md](meetings/webmaster/webmaster_term11_zoom_update_20261020.md) | **Zoom アップデート案内**（2026-10-20・未送信）。Mac 7.2.2／Win 7.2.1。更新手順（Win／Mac）と 7.2.0 の変化。セキュリティ強化。 |
| [meetings/webmaster/webmaster_term11_kickoff_speech_20261006.md](meetings/webmaster/webmaster_term11_kickoff_speech_20261006.md) | **11期初回 Webマス挨拶（1分）**（2026-10-06）。止めない／6人で回す／サポート5名称賛。 |
| [meetings/webmaster/webmaster_term11_todo_20261005.md](meetings/webmaster/webmaster_term11_todo_20261005.md) | **10/6 前日ToDo**（2026-10-05・未送信）。フォルダ `2026-1006 11期定例会224`。朝礼／定例会1・2・3。欠席はWPとリファーラルから外す。 |
| [meetings/webmaster/webmaster_term11_zoom_bg_20261004.md](meetings/webmaster/webmaster_term11_zoom_bg_20261004.md) | **11期 Zoom背景**。配布案内（10/4）とリマインド（10/5・未送信）。10/6 初回の前に設定。米澤さん制作。 |
| [meetings/webmaster/webmaster_term11_lt_20260916.md](meetings/webmaster/webmaster_term11_lt_20260916.md) | **LT×WM 議事録**（2026-09-16 21:00〜）。台本は縦一列。朝礼は称賛とビジター紹介。通しリハ 9/27 11:00–12:00。次廣台本は 9/21。Religo `meetings.id` 44。 |
| [meetings/webmaster/webmaster_term11_lt_rehearsal_20260916.md](meetings/webmaster/webmaster_term11_lt_rehearsal_20260916.md) | **同・事前手元**。第1回の共有＋月曜正午／確認の場。 |
| [meetings/webmaster/webmaster_term11_meeting1_20260914.md](meetings/webmaster/webmaster_term11_meeting1_20260914.md) | **11期 WM 第1回議事録**（2026-09-14 19:00–20:00・実施済）。出席5／竹村欠席。3目標・ペア・ローテーション合意。Religo `meetings.id` 41。 |
| [meetings/webmaster/webmaster_term11_meeting1_20260914_agenda.md](meetings/webmaster/webmaster_term11_meeting1_20260914_agenda.md) | **11期 WM 第1回アジェンダ**（2026-09-14 19:00–20:00・進行用）。顔合わせ。大事にしたいことを一緒に確認する。 |

#### 1to1 専用（docs/meetings/1to1/）

| ファイル | 説明 |
|----------|------|
| [meetings/1to1/README.md](meetings/1to1/README.md) | **ファイル命名・スラッグ・DB取り込み想定**（`1to1_id` 等）。チャプターを跨ぐ1to1もここに集約。**§登録経路と ID の正**（2026-11-06・Phase 323）: Zoom 取込と手動登録の2経路、ID の正は `one_to_ones.id`。 |
| [meetings/1to1/1to1_sunayama_noritaka_pantheon.md](meetings/1to1/1to1_sunayama_noritaka_pantheon.md) | **砂山紀隆（DX・オンプレミスAI・サイバーセキュリティ／倉持賢一紹介）**。**第1回 Zoom 2026-12-17（木）JST 13:00–14:00 の予定枠で実施済み**。運送の自動配車、AIエージェントと人の承認、販売代理の口頭条件を共有。次廣が研究開発・運用する Tugilo OS（ローカル／クラウドLLMの使い分け）との接点を面談後に補足。顧客紹介・協業に前向き、契約・具体案件は未確定。公開情報の Pantheon／要約の「イルプス社」、実時刻・主催、相互紹介の詳細は要確認。お礼・倉持さん報告は文案のみ未送信。`members.id=485`（guest）／`one_to_ones.id=230`（manual・completed・notes取込済み）。 |
| [meetings/1to1/1to1_kumano_tomohito_freelance_engineer.md](meetings/1to1/1to1_kumano_tomohito_freelance_engineer.md) | **熊野朝仁（フリーランスエンジニア／福岡在住・非BNI・米澤侑桂さんのパートナー）**。**第1回 2026-12-16（水）JST 13:00–14:00 実施済み**（予定枠・動画未登録）。フロント主軸フルスタック→AI駆動ディレクション志向。次廣の溢れ案件相談に合意。BNI加入検討（ヒアリング2名・カテゴリー重複注意）／**2027-02-02 BOD** 推奨。校正: 米沢→米澤、ドラゴンフライ→DragonFly。要確認: 量系SaaS・生体系マッチング・実施方法。お礼・米澤さん報告は文案のみ未送信。`members.id=484`（guest）／`one_to_ones.id=228`（manual・completed・notes 取込済み）。 |
| [meetings/1to1/1to1_kobayashi_masakazu_ai_supporters.md](meetings/1to1/1to1_kobayashi_masakazu_ai_supporters.md) | **小林正和（ＡＩサポーターズ／票面カテゴリーはホワイトハッカー、AIサポート／DragonFly ビジター）**。**本人≠ホワイトハッカー**（米 Apple 本社勤務の日本人 WH を起用して診断・ペンテスト）。第215回・第230回（紀川和弘）。**第1回 Zoom 2026-12-03（木）JST 12:00–13:00 実施済み**。納品システムへの診断組み込みで合意（範囲別個別見積・契約で責任分界）。大企業 AI＝Copilot 一択傾向、過去納品の安全性確認依頼増、AI 生成コードのリスク等を共有。校正: 氏→さん、1対1→1to1。要確認: 星3、ISMS 2026、Zoom 主催、3.3万。お礼・紀川さん報告は文案のみ未送信。`members.id=225`・`one_to_ones.id=221`（manual・completed・notes 取込済み）。別人: 小林隆・小林美香。 |
| [meetings/1to1/1to1_inaba_kaito_zenshin.md](meetings/1to1/1to1_inaba_kaito_zenshin.md) | **稲葉海斗（漸進設計／経営者向け目標達成コーチ／DragonFly・チームGIVAN）**。第230回 2026-11-24 入会。**パスポート（Webマスター）第1回 2026-12-02（水）JST 17:00–18:00 実施済み**（Zoom要約校正）。コネクトと NCAS は別入力。リファーラルはレベル4＝連絡先を渡して相手から連絡、レベル5＝内部で売上。他チャプター間は売上とサンキューがあって数える。サンキューはスクショ共有、1,000円未満切り捨て。1to1は気づいた方の片方。アプリの下書きは次回対面で確認。人間性を先に。お礼は未送信。`members.id=470`（ビジター `#464` は残置）。`one_to_ones.id=220`（manual・completed・notes 取込済み）。 |
| [meetings/1to1/1to1_ozeki_kengo_soumubucho.md](meetings/1to1/1to1_ozeki_kengo_soumubucho.md) | **大関謙吾（有限会社グリッドワークスコンサルティング＝総務部長ドットコム／LLC株式会社＝建設業トータルサポート・企業のオンライン保健室／一級建築士・元 BNI PASSIONE プリコア・退会済み）**。中田雄斗さん紹介。**第1回 2026-11-09（月）JST 10:00–11:00 実施済み**（予定枠。大関さん主催の Zoom `87235719773`。要約2本を校正）。同い年・同じゴールを確認し、月1回30分の近況共有で合意。次回候補は次廣が送る。いま最も注力はオンライン保健室。境目の一文と紹介の約束はなし。校正: Kengo→大関謙吾、外注ブロック→害虫ブロック、施工管理技師→技士。お礼・中田さん報告は未送信。`members.id=430`（guest・非BNI）。`one_to_ones.id=199`（manual・completed）。 |
| [meetings/1to1/1to1_tsuchiya_tsuyoshi_crosslink.md](meetings/1to1/1to1_tsuchiya_tsuyoshi_crosslink.md) | **土谷剛（株式会社クロスリンク／MEO・AIO／BNI OuVrir・対面イベント担当）**。松永健汰さん紹介。**第1回 2026-12-10（木）JST 13:00–14:00 実施済み**（予定枠・動画未登録）。MEOフロント＋AIO／脱ホットペッパー／パワーチーム志向。次廣→**軍司敦哉**／**米澤侑桂**への了承取り文作成済・未送信。土谷→OuVrir弁護士（来年独立・氏名TODO）打診。校正: 外注ブロック→害虫ブロック。お礼未送信。`members.id=483`／`#225` completed。 |
| [meetings/1to1/1to1_takahashi_akihito_personal_trainer.md](meetings/1to1/1to1_takahashi_akihito_personal_trainer.md) | **高橋昭仁（パーソナルトレーナー・完全オーダーメイド／DragonFly メンバー・2026-09-29 入会／八島国博さん紹介）**。**第1回 Zoom 2026-12-10（木）JST 17:00–18:00 実施済み**（Zoom要約校正）。月額109,000円・1か月更新制、赤坂・東銀座／錦糸町。オンラインの弱さ→器具なしヒート系＋ストレッチを入口に。女性・経営者へ拡大。次廣のリバウンド体験から卒業後サポートの重要性を確認。静岡オーシャンでの静岡メンバー向けグループトレーニング案。次廣→岩原聡さん（TRES STELLAS「ゆるトレ」）紹介、ブートキャンプ演者に大竹・岡元さん（要確認）打診検討。第1回は高橋さんの話を1時間、第2回は次廣の話を1時間（日程未定）。お礼は文案のみ未送信。`members.id=377`（旧ビジター `#352` は統合済み・ゲスト `#375` は残置）／`one_to_ones.id=226`（manual・completed・notes 取込済み）。 |
| [meetings/1to1/1to1_matsunaga_kenta_colorss.md](meetings/1to1/1to1_matsunaga_kenta_colorss.md) | **松永健汰（株式会社COLORSS／完全オリジナル労務DX支援／BNI OuVrir ウェブマスター）**。顔合わせは前回のリージョンフォーラム。**第1回 Zoom 2026-11-05（木）JST 17:00–18:00 実施済み**（予定枠。ID `94582833799`）。代理店（登録55,000円・成約10%・月額20%）は秋から。弁護士確認後に正式。次廣がつなぐのは軍司敦哉さんだけ（了承を取ってから。2026-11-05 19:10 JST 確認）。おつなぎ文（了承取り・グループ初回文）は 2026-11-06 09:33 JST 作成、未送信。松永さんから OuVrir の**土谷剛**さん（クロスリンク／MEO・AIO。2026-12-10 121予定・「土屋」表記と同一・漢字は土谷が正）。森園友喜さんとの121は松永さん側がこれから。お礼は未送信。`members.id=429`（guest・OuVrir）。`one_to_ones.id=198`（2026-11-06 作成。松永さん主催の Zoom のため取込に出ない）。 |
| [meetings/1to1/1to1_takeyama_aruto_zen.md](meetings/1to1/1to1_takeyama_aruto_zen.md) | **竹山歩都（株式会社善／非BNI・guest）**。福島和也お繋ぎ。**第1回 2026-11-04（水）JST 13:00–14:00 実施**（予定枠。9/11 は延期で未実施）。協業の方向は一致。静岡の案件は次廣が対応できる状態で待つ。ヒアリングできる人の紹介は候補未定。契約はしていない。月1万はこの要約に無い。お礼は未送信。`members.id=360`。`one_to_ones.id=158` completed。 |
| [meetings/1to1/1to1_kobuchi_manato_newphase.md](meetings/1to1/1to1_kobuchi_manato_newphase.md) | **小渕茉那虎（株式会社NEW PHASE／人材紹介会社向け集客動画制作／DragonFly）**。第227回 2026-10-27 入会。**パスポート（ウェブマスター）第1回 2026-11-04（水）JST 11:00–12:00 実施済み**（Zoom要約校正）。ツールはログイン・オンデマンド・シートまで完了。入力は月曜昼、金曜まとめを推奨。田村鈴夏さんと動画の住み分けを早期に。単価25万円〜・全国撮影。校正: ニュース→NEW PHASE、2社目は要確認、田村→鈴夏。お礼は未送信。`members.id=412`（ビジター `#324` は残置）。`one_to_ones.id=180`（Zoom 取込・相手を `#412` に付け替え）。 |
| [meetings/1to1/1to1_nakata_yuuto_bizplan.md](meetings/1to1/1to1_nakata_yuuto_bizplan.md) | **中田雄斗（株式会社ビジプラ／合同会社中田キカク／Abundance WEBマスター）**。今井いずみさん紹介（配偶者）。**第1回 2026-10-28（水）JST 10:00–11:00 実施済み**（予定枠。Zoom要約校正）。本線は CRM（12月頃）。それまで AI塾と管理会計。小中貴晃さんの紹介は次廣。社労士・税理士とエンジニア2名は要約内で向きが逆。お礼は未送信。`members.id=428`（guest）。`one_to_ones.id=197`（2026-11-06 作成）。 |
| [meetings/1to1/1to1_owada_kazuhiro_olive_dental.md](meetings/1to1/1to1_owada_kazuhiro_olive_dental.md) | **大和田和学（医療法人社団ウェルパートナー オリーブ歯科クリニック院長／磐田市／非BNI）**。飯田千帆さんお繋ぎ。**第1回 2026-10-22（木）JST 16:15–17:00 実施済み**（Zoom要約校正。予定枠は 17:15 まで）。課題3つ: 受付の煩雑さ／インカム指示の聞き逃し／無断キャンセル（予約2ヶ月待ち）。**インカム音声の文字起こし＋受付端末表示の簡易試作を次廣が作り、概算を LINE で送る**。レセコンはリース残2〜3年で基幹は動かさない。ネット予約は廃止のまま。技工指示書 月額15,000円は見合わず。Ci メディカル予約サポート（月3,000円）の LINE 登録率が低い。事前調査（AI×歯科の個人情報）と台本も同ファイル。お礼は未送信。`members.id=408`（姓名修正済み）。`one_to_ones.id=171` completed。 |
| [meetings/1to1/1to1_nishikawa_takanori_nishikawa_kogyo.md](meetings/1to1/1to1_nishikawa_takanori_nishikawa_kogyo.md) | **西川高功（株式会社西川工業／HOOK／BNI エトワール メンター補佐）**。**第1回 2026-10-21（水）JST 14:00–15:00 実施済み**（予定枠は 13:00–14:00。Zoom要約校正）。登録850社。年会費5万円・スポンサー10万円・仲介手数料なし。次廣の紹介文は「AIを活用しながら業務改善をする、腕のあるシステムエンジニア」。小走りさん（正式氏名 TODO）は 10/22 電話。お礼は未送信。`members.id=409`。`one_to_ones.id=169` completed。 |
| [meetings/1to1/1to1_imai_izumi_faun_agri_life.md](meetings/1to1/1to1_imai_izumi_faun_agri_life.md) | **今井いずみ（FAUN AGRI LIFE／経理代行／Abundance 書記兼会計）**。大水崇史おつなぎ。**第1回 2026-10-15（木）JST 16:00–17:00 実施済み**（Zoom要約校正）。物納・あまいずみ。夫は中田雄斗。121は **2026-10-28（水）JST 10:00–11:00 実施済み**。税理士の横山大樹は 10/15 にOK。個別確認は送らず、グループ初回文で相互紹介。投稿は未了。`members.id=410`。`one_to_ones.id=168` completed。 |
| [meetings/1to1/1to1_sakaguchi_ryo_prociel.md](meetings/1to1/1to1_sakaguchi_ryo_prociel.md) | **阪口亮（個人事業主／家庭教育相談・思考変革コーチ／DragonFly ビジター）**。八島国博紹介。第225回 V03。**第1回 2026-10-15（木）JST 12:00–13:00 実施済み**（Zoom要約校正）。学校・塾・カウンセリングの間をつなぐ家庭教育相談、5分から始める学習習慣、平山真由美との連携、若手エンジニア育成へのコーチング活用、2回目ビジター参加を検討。`members.id=401`。`one_to_ones.id=187`。 |
| [meetings/1to1/1to1_ri_ei_smartcontents.md](meetings/1to1/1to1_ri_ei_smartcontents.md) | **李穎（株式会社スマートコンテンツ／AI研修）**。佐久間健寿（BRIDGET）お繋ぎ。**第1回 2026-10-09（金）JST 16:00–17:00 実施**。Google Meet。議事録は李さんから文字起こしを共有してもらう（依頼文は未送信）。`members` 未登録。`one_to_ones` 未作成。佐久間康丞は別人。 |
| [meetings/1to1/1to1_sakuma_kousuke_tetote.md](meetings/1to1/1to1_sakuma_kousuke_tetote.md) | **佐久間康丞（tetote行政書士法人／許認可専門行政書士／DragonFly・BOD）**。**第1回 2026-10-08（木）JST 10:00–11:00 実施済み**。補助金の適合判断を佐久間へ相談する紹介で合意。国宝社は板橋区のデジタル化助成金（業務管理システムコース）で進行可能。ローカルAIは新事業進出補助金を正式相談へ。`members.id=32`。`one_to_ones.id=166` completed。佐久間健寿（BRIDGET）は別人。 |
| [meetings/1to1/1to1_uchiyama_shusei_hamamatsu.md](meetings/1to1/1to1_uchiyama_shusei_hamamatsu.md) | **内山義章（守成浜松／システム開発・PCメンテナンス・レーザー加工／非BNI）**。**2026-11-10 第228回にビジター参加**（次廣紹介・`members.id=431`・入会は見合わせ、浜松の会員紹介の意向）。小中・船津・倉持の繋がり希望で **おつなぎ文3組（2026-11-11 16:38 JST・未送信）**。以下は初回の記録:**2026-10-07（水）JST 10:57–11:36 Messenger**。守成静岡を **10月末で一旦お休み** と伝達。トラブルではなく BNI に2年集中。両立はせず。内山さんからリファーラル協力の申し出。**DragonFly ビジター案内文あり（未送信。東京NE・約1200人・日本最大。57人・火曜 9:45–12:15ごろ・オリエン含む・候補 10/13。今西・増本、浜松は久米加代子。入会クローズなし）**。`members` 未登録。`one_to_ones` 未作成。 |
| [meetings/1to1/1to1_hasegawa_takashi_kakutyo.md](meetings/1to1/1to1_hasegawa_takashi_kakutyo.md) | **長谷川貴志（カクチョー不動産／空き家／DragonFly）**。ProtectLabo 新潟県代表（合同会社NTSサービス）。**第1回 2026-10-07（水）JST 09:00–10:00 実施済み**。P-LINKログイン復旧、取扱店拡大チラシ100部を注文。地方の個人不動産業者向け物件資料管理・送付・案件管理システムを検討。今村千絵さんとの121も検討。`members.id=3`。`one_to_ones` 未作成。 |
| [meetings/1to1/1to1_omizu_takashi_kotoba_design.md](meetings/1to1/1to1_omizu_takashi_kotoba_design.md) | **大水崇史（大水ことば・デザイン制作事務所／中小企業のFANづくりデザイナー／Abundance）**。堀切孝則紹介（大水→次廣）。**第1回 2026-09-30（水）JST 13:00–14:00 実施済み**（予定枠）。Zoom要約を校正。経理代行の今井いずみとは 10/15 16:00 に121済み。**米澤侑桂おつなぎ3通は未送信**。里見允二は別途。`members` 未登録。`one_to_ones` 未作成。 |
| [meetings/1to1/1to1_terao_kouta_wayway.md](meetings/1to1/1to1_terao_kouta_wayway.md) | **寺尾幸太（戦略デザイナー／BNI GRIT 8期VP）**。今西俊明紹介。**第1回 2026-09-30（水）JST 15:00–16:00 予定**。9割聞く台本（紹介文を1つ。お客様か協業先か）。waywayの代表は向井一馬。入会・章移籍なし。`members` 未登録。`one_to_ones` 未作成。 |
| [meetings/1to1/1to1_kuchiki_yasuto_alba.md](meetings/1to1/1to1_kuchiki_yasuto_alba.md) | **朽木康人（株式会社ＡＬＢＡ 代表／イベント企画・運営／BEAUTY JAPAN CHIBA 2027〜主催／第231回ゲスト）**。原田里織紹介（元静岡BNI）。元 Universe・元WM。**第1回 2026-12-17（水）JST 11:00–12:00 実施済み**。BJ千葉3年構想（現行→シェラトン→ミラコスタ）、出場・スポンサー紹介合意、LP共有（締切3/31）。入会はスポンサー1件確定が条件。両者53歳。校正: ビューティジャパン→BEAUTY JAPAN、ドラゴンフライ→DragonFly。お礼・原田さん報告は文案のみ未送信。`members.id=480`／`one_to_ones.id=229` completed・notes取込。奈津美（#172）は別人。 |
| [meetings/1to1/1to1_inagaki_kenta_zetton_voice.md](meetings/1to1/1to1_inagaki_kenta_zetton_voice.md) | **稲垣健太（Zetton VOICE／ボイストレーナー／静岡市／DragonFly ビジター）**。今西俊明紹介（知人）。10/20 定例会に参加。アンケート④NO（資金的に厳しいため）・決済権あり・★。カラオケボックスに出張・1時間6,000円（初回5,000円）・1〜3回で1曲仕上げる短期型＋出張もみほぐし。副業（本業は三交代制）。**第1回 Zoom 2026-11-06（金）JST 17:00–17:50 実施済み**（次廣主催）。次廣が「声を取り戻す」40〜50代向け・話し方/プレゼン向け・オンラインのプチ講習を提案。山本洸太（静岡の居酒屋「いちかばちか」）おつなぎは今西さん経由。守成クラブに12月ゲスト→2027年1月入会予定。校正: 出生クラブ→守成クラブ、山本耕太→洸太。お礼・今西さん報告は文案のみ未送信。`members.id=427`（visitor・category 478）／`one_to_ones.id=176` completed・notes import。 |
| [meetings/1to1/1to1_kawahara_shuji_kushitigalba.md](meetings/1to1/1to1_kawahara_shuji_kushitigalba.md) | **川原宗司（有限会社クシティーガルバ 代表取締役／人と組織の設計図ナビゲーター／DragonFly ビジター）**。第229回（紹介者 大竹絵理香）・第230回（紹介者 佐藤久）に連続参加。アンケート④は「詳しく話を聞きたい」、第230回議事録では入会手続き中（申込書送付済み・スポンサー未確定）。**第1回 2026-11-27（金）JST 10:00–TODO 実施済み**（次廣と二人・Zoom。主催と終了時刻は TODO）。事前準備と台本（公式サイト2つを反映、飯田千帆さんとの線引き、入会のメリット・デメリット）＋Zoom 要約の議事録。数秘は「占いではなくカウンセリングの道具」。相互紹介: 川原さん→次廣はサロン・個人事業主・士業の顧問先、次廣→川原さんは方向性に悩む個人・法人。入会は今は検討程度と見て、こちらからは触れない。次廣のローカル AI 基盤ができたら紹介の機会をもらう。スポンサーは大竹さんの3月以降を踏まえ持ち帰り。要確認: 月額約2万円の条件、法人サイトのメンテナンス。お礼は文案のみ未送信。`members.id=456`（visitor）・`one_to_ones.id=219`（manual・completed・notes 取込済み）。 |
| [meetings/1to1/1to1_sato_hisashi_mimikuru.md](meetings/1to1/1to1_sato_hisashi_mimikuru.md) | **佐藤久（株式会社みみくる 代表取締役／耳かき専門店（FC展開）／DragonFly メンバー・1to1サポート）**。2026-08-04 入会。**第1回 2026-11-12（木）JST 14:00–15:00**（`#202`）／**第2回 2026-12-04（金）JST 10:00–11:00 実施済み**（予定枠・佐藤さん主催 Zoom・`#222`）。第2回は次廣の事業紹介。**岩間崇**さん（自立援助ホーム／第230回ゲスト）への橋渡し合意、新業態（下半身ケア・タイ古式系）の HP／SEO／MEO・補助金を次廣が調査。校正: イヤマ→岩間崇、自律援助フォーム→自立援助ホーム、外注ブロック→害虫ブロック、はが→芳賀崇利。校正追記: 交番→睾丸マッサージ（次廣確認）。要確認: NPO 正式名、「スポーラム」。お礼は第2回文案のみ未送信。`members.id=279`（ゲスト行 #133 未マージ）。 |
| [meetings/1to1/1to1_fujii_makoto_ibcom.md](meetings/1to1/1to1_fujii_makoto_ibcom.md) | **藤井真（株式会社アイビーコミュニケーションズ／名古屋・BNI 誉）**。BNI以前からの仕事の付き合い。桜井シーリングと株式会社YMBKのシステムは藤井さん経由で、今も間に入っている。**第1回 2026-11-12（木）JST 15:30–16:30 実施済み**（予定枠・Zoom）。再接続の回。藤井さんは名古屋へ移り静岡は菅さんへ引き継ぎ、省力化補助金で12件採択、フォーバルと SCS 取得支援を構築中。決定: 長谷川さん（ゴールドチャプター・ITエンジニアのマッチング）紹介、静岡の千葉マネージャーと1to1、名古屋で桜井シーリング・山吹動物病院（YMBK と推定）への提案同行、菅さんへの連絡再開、Google ワークスペースの活用メンバー（木村杏那と推定）を紹介。校正: 入会2024年3月→2025年3月、定例会 木曜→火曜。ローカルLLMの発言（来年サービス化）は事業計画とずれ TODO。お礼は未送信。藤井恵理子（DragonFly）は別人。`members.id=447`（誉 `workspaces.id=31`）・`one_to_ones.id=203`（手動・completed・notes 取込済み）。 |
| [meetings/1to1/1to1_okaji_koki_nestora.md](meetings/1to1/1to1_okaji_koki_nestora.md) | **岡治昂樹（Nestora／建設業AI見積作成システム／DragonFly）**。第1回 `#209`・第2回 `#224`（パスポート）・**第3回 2026-12-16 10:00–11:00 実施済 `#227`**。開発→営業フロント／協業バック明示、1to1シート記入・TLT今月完了が課題。校正: 岡本→岡元、福神→福上、ワントゥーワン→1to1。お礼未送信。`members.id=469`。 |
| [meetings/1to1/1to1_yamanashi_shinobu.md](meetings/1to1/1to1_yamanashi_shinobu.md) | **山梨忍（やまなし しのぶ／会社名・事業は TODO）**。**第1回 2026-11-13（金）JST 13:00– 実施済み**（次廣主催 Zoom「山梨様121」・予定60分・終了時刻 TODO）。次廣の株式会社Bee様のみつナビアプリ開発は 11/16 結合テスト→社長報告→アプリ申請、年内リリース見込み。山梨さんのセキュリティ保守サービスは「防ぐ」より「早期復旧」で訴求、既存保守（ドメイン・サーバーのみ）との違いを明確化。サイバー保険は委託先の登録・DB 暗号化。補助金は採択ロジック（レジ導入の加点など）を読んで設計。次廣はライブラリのリスト化＋AI 脆弱性レポートを共有。藤井真さん議事録の「ボンズ（山梨さん）」と同一人物かは要確認。お礼は未送信。`members.id=451`（guest）・`one_to_ones.id=211`（Zoom 取込・completed・notes 取込済み）。 |
| [meetings/1to1/1to1_shibata_atsushi_untrois.md](meetings/1to1/1to1_shibata_atsushi_untrois.md) | **柴田篤志（株式会社アントロワ／チップ投げ銭サービス／名古屋／DragonFly ビジター）**。今西俊明紹介（他の交流会）。第227回 V04。アンケート④NO（複数の交流会に参加中）・★★。本業はシステム開発（HP: 中小企業の IT 丸投げ・顧問エンジニア）で次廣とほぼ同業。**第1回 Zoom 2026-11-06（金）JST 11:00–12:00 実施済み**（予定枠・次廣主催・ID `89472820021`）。次廣が受けきれない案件を柴田さんへ紹介する方向で合意。投げ銭「スタッフィー」（表記要確認）は利用料30%・残り70%を店とスタッフで分配・初期0円・月額3,300円／8,800円。校正: 第二さん→ダイニー。入会は検討ベース。お礼・今西さん報告は未送信。`members.id`・`one_to_ones.id=175`（Zoom 取込の行を 2026-11-10 に completed へ更新）。 |
| [meetings/1to1/1to1_nagasaka_atsushi_chonozaka.md](meetings/1to1/1to1_nagasaka_atsushi_chonozaka.md) | **長坂篤（長乃坂珈琲／コーヒー・バリスタ・豆の卸／DragonFly ビジター）**。佐藤久紹介（Gコンセプト仲間）。第221回 V12。**第1回 2026-09-29（火）JST 19:00–TODO 予定**。9割聞く台本（協業を1種類に。第一候補は畠山）。入会クローズなし。`members.id=355`。`one_to_ones` 未作成。 |
| [meetings/1to1/1to1_kuribayashi_chiyoko_web_design.md](meetings/1to1/1to1_kuribayashi_chiyoko_web_design.md) | **栗林千代子（個人事業主／Webデザイン／DragonFly ビジター）**。平岡国彦紹介。第221回 V02。**第1回 2026-09-17（木）JST 14:15–15:15 実施済み**（予定枠。実時刻 TODO）。下請け協業・Messenger・米澤10月121・今西は平岡経由。入会見送り。校正: メンバー表記→ビジター、米沢→米澤、パボローネ→ファボローネ、木村アンナ→杏那。`members.id=346`。`one_to_ones` 未作成。お礼文案・送信待ち。 |
| [meetings/1to1/1to1_muramatsu_masano_yurikago.md](meetings/1to1/1to1_muramatsu_masano_yurikago.md) | **村松方乃（Yurikago／マヤ暦カウンセリング／第222回ビジター）**。次廣紹介。公開は PTA役員で一緒に運営した仲間（校名は出さない）。世にバラしたくてビジター招待。**第1回121 2026-09-11（金）JST 15:30–TODO**。会中お繋ぎ6件の LINE 文案（2026-09-16 10:00 JST 差し替え）・送信待ち。`members.id=366`（visitor／V2）。`one_to_ones.id=192`（2026-11-06 作成）。村松裕基（eees／KerNel）は **別人**。 |
| [meetings/1to1/1to1_kumagai_takayuki_enfusia.md](meetings/1to1/1to1_kumagai_takayuki_enfusia.md) | **熊谷貴之（株式会社ENFUSIA／AI伴走支援／DragonFly ビジター）**。飯田千帆紹介。**第1回 2026-09-04（金）JST 11:00–12:00 実施済み**（Zoom要約校正・`#152` completed／`members.id=286`）。2026年6月末起業・富士通19年。伴走／地域／ビジコン／ドローン／ワーケーション。協業合意。入会は前向き検討（クローズなし）。校正: 2024→2026、伴奏→伴走、小永→小中、羽賀→芳賀（要確認）。熊谷龍笙とは別人。お礼は **Messenger 送信済み（2026-09-04 15:53 JST）**。 |
| [meetings/1to1/1to1_muramatsu_yuki_eees.md](meetings/1to1/1to1_muramatsu_yuki_eees.md) | **村松裕基（合同会社eees／IT・AIのよろず相談／BNI KerNel）**。久米加代子おつなぎ。**第1回 2026-09-02（水）JST 14:30開始・Zoom実施済み**（終了時刻 TODO）。ITフロント支援（20〜30名以下・相談窓口）と次廣の業務整理・システム構築が補完関係にあり、静岡県内案件の相互紹介へ合意。価格・年間件数・経歴・BNI状況・アクション・会後文案を反映。`one_to_ones.id` は Zoom 取込待ち。同日 `#151` 佐久間健寿は別人。 |
| [meetings/1to1/1to1_horikiri_takanori_link.md](meetings/1to1/1to1_horikiri_takanori_link.md) | **堀切孝則（株式会社Link／HP最短24時間・BNI Abundance）**。**第1回 2026-08-31 JST 09:00–10:00 実施済み**（`#149` completed／`members.id=299`）。制作5万・月5千。今西・軍司 **双方OK**。三者グループ2つ送信待ち。お礼文案あり・送信待ち。 |
| [meetings/1to1/1to1_oguma_michiko_mirect.md](meetings/1to1/1to1_oguma_michiko_mirect.md) | **小熊美智子（合同会社ミレクトオフィス／心を宿すロゴデザイナー・BNI LAPIS）**。2026-08-21 GBM 同BOR。**第1回 2026-08-31 JST 11:00–12:00 実施済み**（`#154` completed／`members.id=319`）。飲食店並走×予約。おつなぎ: 山本洸太（デザインに強いWeb制作／主フックは画家・飲食店経営）・飯田千帆は本人OK、グループ作成待ち。畠山憲之は許可待ち。 |
| [meetings/1to1/1to1_ouchi_nozomi_nextgroup.md](meetings/1to1/1to1_ouchi_nozomi_nextgroup.md) | **大内望未（ネクストグループ／SNS運用代行／DragonFly ビジター）**。福島和也紹介。**第1回 2026-08-27 JST 10:00–11:00 実施済み**（`one_to_ones.id=148` completed／`members.id=285`）。撮影〜広告の一貫代行・半年前払い全額返金・他己紹介動画コミュニティ。岡元智美おつなぎは福島経由。加入勧奨あり・合意なし。校正: 岡本→岡元、タコ紹介→他己紹介。お礼文案あり・送信待ち。 |
| [meetings/1to1/1to1_uotani_masaharu_kyokoko.md](meetings/1to1/1to1_uotani_masaharu_kyokoko.md) | **魚谷優治（株式会社今日 ここから／AI人材育成・システムコンサル／DragonFly ビジター）**。太田一誠紹介。**第1回 2026-08-27 JST 09:00–10:00 実施済み**（`#147` completed／`members.id=289`）。6ヶ月育成・士業人材不動産へ寄せ・Cursor。浅草橋来訪時に蔵前とんかつすぎ田。加入はタイミング次第。お礼文案あり・送信待ち。 |
| [meetings/1to1/1to1_imaizumi_hyogo_peace_cake.md](meetings/1to1/1to1_imaizumi_hyogo_peace_cake.md) | **今泉彪吾（株式会社ピースケイク／町田特化SNS・採用支援／DragonFly ビジター）**。太田一誠紹介。**第1回 2026-08-24 JST 09:30–10:30 実施済み**（`one_to_ones.id=144` completed／`members.id=195`）。タム約12万→採用支援（SNS→LINE→エントリー）。相互紹介は AI相談／横浜圏。入会なし。校正: 伊勢→太田、はが→芳賀、先読み→SAKIYOMI。お礼は **LINEグループ送信済（2026-08-24 10:54 JST）**。 |
| [meetings/1to1/_TEMPLATE.md](meetings/1to1/_TEMPLATE.md) | 新規1to1用テンプレ（任意 YAML front matter）。実施後は **会後お礼文案まで必須**。 |
| [meetings/1to1/1to1_yashima_kunihiro_beberise.md](meetings/1to1/1to1_yashima_kunihiro_beberise.md) | **八島国博（株式会社beberise／レンタルオフィス／DragonFly ゲスト）**。岡元智美紹介（入会前受託）。**第1回 2026-08-20 JST 13:30–14:30 実施済み**（Zoom要約校正・`one_to_ones.id=142` completed／`members.id=273`）。約5章比較で8/25入会、都内15店舗・住所ニーズ半数超、ミース梅田は本線外。校正: 岡本→岡元、増田→増本、朝倉ミクル→朝倉未来。遅刻・銀行のお詫び付きお礼作成済（送信待ち）。 |
| [meetings/1to1/1to1_sugimoto_shunji_hachimenroppi.md](meetings/1to1/1to1_sugimoto_shunji_hachimenroppi.md) | **杉本瞬司（ハチメンロッピ／WEBマーケ戦略コンサル／DragonFly ビジター）**。舩杉牧子紹介。**第1回 2026-08-20 JST 10:00–11:00 実施済み**（Zoom要約校正・`one_to_ones.id=141` completed／`members.id=246`）。士業特化・三層支援・中長期投資。東京NE直近入会、静岡対面、米澤パワーチーム。会後お礼（杉本／舩杉）文案あり・送信待ち。 |
| [meetings/1to1/1to1_shibaya_sachiko_sunshine_field.md](meetings/1to1/1to1_shibaya_sachiko_sunshine_field.md) | **柴谷幸子（株式会社サンシャイン・フィールド／お金の研修講師・独立系FP／BNI 手筒）**。軍司敦哉紹介（笹野さん起点）。**第1回 2026-08-20 JST 09:00–10:00 実施済み**（`one_to_ones.id=140`／`members.id=298`）。海沼功おつなぎは **見送り**（海沼側が投資教育・フォローまで自社。柴谷さんへのRFは難しい）。 |
| [meetings/1to1/1to1_okada_keiichi_arecore.md](meetings/1to1/1to1_okada_keiichi_arecore.md) | **岡田恵一（合同会社arecore／システム開発・イベント／BNI エトワール）**。出雲暖子紹介。**第1回 2026-08-19 JST 14:00–15:00 実施済み**（`one_to_ones.id=139`／`members.id=297`）。業務整理・AI活用／コミュニティ730／エンタメ。竹村裕司へ **eプリント＝チアプリント競合を先出し**する紹介文作成済（送信待ち）。岡田和弘 `members.id=260` とは別人。 |
| [meetings/1to1/1to1_tsuji_hitoki_bizel.md](meetings/1to1/1to1_tsuji_hitoki_bizel.md) | **辻仁規（株式会社ビズエル／人材紹介／DragonFly ビジター）**。平岡国彦紹介。**第1回 2026-08-19 JST 13:00–14:00 実施済み**（Zoom要約校正・`one_to_ones.id=138` completed／`members.id=243`）。3事業＋契約企業向け紹介一律50万円、求職者DB伴走（120万〜・今は待ち）、相互RF、ゲスト再訪。校正: 松本→増本、フジ→日テレ系（ネップリーグ）。辻亮（MainC）とは別人。 |
| [meetings/1to1/1to1_senda_asami_kazutama.md](meetings/1to1/1to1_senda_asami_kazutama.md) | **千田麻美（やまと式かずたま術鑑定士／DragonFly ビジター）**。船津麻理子紹介・**2026-06-23 第212回 V01**。**第1回 2026-07-29 15:00–16:00**（`#132`）／**第2回 2026-08-25 14:00–15:00**（`#153`・入門鑑定結果共有）。家督5・側近8／概念数5・内面数8／チョキ。PayPay 3,000円・知人紹介・資料図解化。紹介用まとめ（鑑定の感想・人物紹介・紹介文）あり（2026-10-12）。 |
| [meetings/1to1/1to1_iijima_nobuyuki_atlas_gbp.md](meetings/1to1/1to1_iijima_nobuyuki_atlas_gbp.md) | **飯島伸之（GBP／Googleマップ運用代行／BNI アトラス）**。2026-07-09 静岡合同懇親会接点。**第1回 2026-07-29 JST 14:00–15:00 実施済み**（Zoom要約校正・`one_to_ones.id=125` completed／`members.id=238`）。MEO×今西アプリ×業務システムの三位一体、今西交え飲み会合意、9月商工会議所チラシ同封。校正: 益本／外構→増本（害虫ブロック）。 |
| [meetings/1to1/1to1_takano_chie_clover.md](meetings/1to1/1to1_takano_chie_clover.md) | **高野ちえ（静岡婚活サロン クローバー／IBJ・BNI アクセル）**。2026-07-09 静岡合同懇親会接点。**第1回 2026-07-29 JST 13:00–14:00 実施済み**（`one_to_ones.id=124` completed／`members.id=237`）。藤枝地縁・1年以内結婚特化。**神保玲太（10分ネイル）双方OK済・三者グループ** `【おつなぎ】高野さん⇄神保さん`。舩杉（洸太経由）・中島幸樹（公式LINE）も進行。 |
| [meetings/1to1/1to1_enokida_soichi_unity.md](meetings/1to1/1to1_enokida_soichi_unity.md) | **榎田聡一（出張車買取 ユニティ／BNI インテグラル）**。2026-07-09 静岡合同懇親会接点。**第1回 2026-07-28 JST 14:15〜 実施済み**（終了TODO・Zoom要約校正・`one_to_ones.id=131` completed／`members.id=255`）。セレナ（約19万km）査定＋CX-8中古（250–300万・3月車検前）・カーマッチ紹介・ピタカット登録・顧客管理システム可能性。 |
| [meetings/1to1/1to1_izumo_haruko_dan_patent.md](meetings/1to1/1to1_izumo_haruko_dan_patent.md) | **出雲暖子（静岡だん特許事務所／弁理士・防撃スキーム®／BNI エトワール）**。**第1回 2026-07-27 JST 10:00–11:00 実施済み**（Zoom要約校正・`one_to_ones.id=123` completed／`members.id=236`）。商標の象徴語戦略×Excel脱却・仕組み化の共通ターゲット、予約システム汎用名商標、8/5 RF・7/28 BOD・能見さんエトワール案内を整理。 |
| [meetings/1to1/1to1_noumi_meiko_md_cosmetics.md](meetings/1to1/1to1_noumi_meiko_md_cosmetics.md) | **能見芽衣子（エムディー化粧品販売／MD化粧品・元クロノス）**。2026-07-09 静岡合同懇親会接点。**第1回 2026-07-24 JST 09:00–10:00 実施済み**（Zoom要約校正・`one_to_ones.id=120` completed／`members.id=234`）。営業未経験・体験ストーリー提案・再BNI章選び・7/28 BODビジター。旧ゲスト行 `members.id=114` あり。 |
| [meetings/1to1/1to1_funasugi_makiko_fotosintesi.md](meetings/1to1/1to1_funasugi_makiko_fotosintesi.md) | **舩杉牧子（FOTOSINTESI PARK／結婚相談所）**。書記兼会計補佐・1to1サポート。**パスポート以来の本格1to1・第1回 2026-07-23 JST 18:00–19:00 予定**（Zoom・Religo `one_to_ones.id=96`・`members.id=20`）。NCAS・lit.link反映。GAINS（BNI売上1200万／益田国際結婚）、紹介切り出し文句、Contact Circle Top3、60分台本を整理。`#109`（7/9）は planned 残存・実施後整理。 |
| [meetings/1to1/1to1_kubota_ryuki_dosen_rise.md](meetings/1to1/1to1_kubota_ryuki_dosen_rise.md) | **久保田龍輝（手紙代行パッケージ／ご縁フォロー秘書／ビジター）**。平山真由美さん紹介・**2026-06-30 第213回 V05**。**第1回 2026-07-13 JST 10:30–11:30 実施済み**（Zoom要約反映・ローカルDB `one_to_ones.id=116`）。価格プラン・単発検討・屋号推奨・紹介方針・次回121合意を整理。Religo `members.id=197`。 |
| [meetings/1to1/1to1_satomi_masatsugu_satomishikoh.md](meetings/1to1/1to1_satomi_masatsugu_satomishikoh.md) | **里見允二（サトミ紙工／顧客ニーズを超えるパッケージ制作）**。**第1回 2026-07-08 JST 15:00–16:00 実施済み**（Zoom・Religo `one_to_ones.id=111`）。**2026-08-06:** 下辻おつなぎに里見 OK。三者濃いティーアップ文あり（送信TODO）。 |
| [meetings/1to1/1to1_kainuma_isao_financial_intelligence.md](meetings/1to1/1to1_kainuma_isao_financial_intelligence.md) | **海沼功（株式会社Financial Intelligence／BNI DragonFly）**。**第1回 2026-07-08 JST 13:00–14:00 実施済み**（Zoom要約反映・Religo `one_to_ones.id=110`）。ライフプラン支援、企業型DC、補助金・助成金マッチング、Claude Code による補助金申請自動化、ChatGPT / NotebookLM / 資料生成AI 活用、個人情報・ローカルAIの課題、次廣のAI伴走型システム開発、海沼さん顧客への協業可能性、次回121・飲み会調整を整理。 |
| [meetings/1to1/1to1_morita_yoshiaki_kantaka.md](meetings/1to1/1to1_morita_yoshiaki_kantaka.md) | **森田悦章（合同会社カンタカ／ビジター）**。舩杉牧子さん紹介・**2026-06-23 第212回定例会ビジター**。**第2回 2026-10-08（木）JST 11:00–12:00 実施済み**（`one_to_ones.id=165` completed・Zoom `81476288033`）。Zoom要約を校正。水曜の少人数の場（10/21か10/28）と、AI診断セミナーのモニター。第1回 `#112` は `planned` のまま。 |
| [meetings/1to1/1to1_imamura_chie_latte_hua.md](meetings/1to1/1to1_imamura_chie_latte_hua.md) | **今村千絵（Latte Hua／身体と心を整えるダイエットコーチング／DragonFly）**。**第1回 2026-07-15 JST 14:00–15:00 実施済み**。ダイエットコーチング10回・3.5万円への申し込み意向、健診共有・妻相談・リンパ体験合意。Religo `members.id=47` / `one_to_ones.id=113`（zoom・completed・`86201781999`）。 |
| [meetings/1to1/1to1_goto_satomi_sachidesign.md](meetings/1to1/1to1_goto_satomi_sachidesign.md) | **後藤聡美（SachiDesign／物販特化デザイン／BNI EduTech）**。2026-07-09 静岡合同懇親会接点。**第1回 2026-08-06 JST 14:30–15:30 実施済み**（Zoom要約校正・`one_to_ones.id=136` completed／`members.id=276`）。デザイン×仕組み協業・相互RF・AI協業合意。校正: エルテック→EduTech、富士田→藤枝、マスモト→増本、2024独立→2026-05。会後お礼案A/B。 |
| [meetings/1to1/1to1_aikawa_tatsuya_strust.md](meetings/1to1/1to1_aikawa_tatsuya_strust.md) | **相川達哉（株式会社エス・トラスト／OA機器のリース・販売・執行役員）**。DragonFly 第229回 V8・横山大樹紹介（取引先）。**第1回 2026-11-25 JST 13:00–13:40頃 実施済み**（次廣ホスト Zoom・`one_to_ones.id=210` completed／guest `members.id=452`、visitor `#461` と二重行）。藤枝の同郷・永田さん（サンダーボルト）・増本さんが共通の接点。最重要課題は関東の開拓。八島国博さん（個室レンタルオフィス）を繋ぐ約束、焼津の運送業の配送アプリの相談。入会は前向き、関東に絞ったチャプターも増本さんと相談中。台本・会後お礼案A/B・横山さんへの報告。 |
| [meetings/1to1/1to1_tamiya_yuko_hairmake_create.md](meetings/1to1/1to1_tamiya_yuko_hairmake_create.md) | **田宮裕子（出張ヘアメイク／BNI Create）**。DragonFly 第214回 V04・岡元紹介。**第1回 2026-08-06 JST 13:00–14:00 実施済み**（Zoom要約校正・`one_to_ones.id=135` completed／`members.id=212`）。昼間の企業案件シフト、WP言語化助言、プロフィール撮影／マッチング構想、相互アンテナ合意。会後お礼案A/B。 |
| [meetings/1to1/1to1_nagahashi_mutsumi_studio_shushu.md](meetings/1to1/1to1_nagahashi_mutsumi_studio_shushu.md) | **長橋睦（スタジオシュシュ／料理写真／BNI Revival・横浜セントラルリージョン）**。2026-07-09 静岡合同懇親会で接点。**第1回 2026-08-03 JST 10:00–11:00 実施済み**（Zoom）。相互紹介合意（次廣→**ショウアン**メニュー撮影／長橋→**鈴木リサ**浜松・研修）、DragonFly移籍前向き検討、Religo/AIエージェントデモ。Religo `members.id=275`／`one_to_ones.id=134`（manual/completed）。**2026-10-14:** 両者OK。グループ名 `【おつなぎ】長橋さん⇄竹村さん`。初回文は121履歴からの相互紹介。グループは未作成。 |
| [meetings/1to1/1to1_urano_kanta_anywel.md](meetings/1to1/1to1_urano_kanta_anywel.md) | **浦野歓太（株式会社Anywel／IT商材販促プロデュース・補助金活用／BNI エトワール）**。**第1回 2026-08-03 JST 11:00–12:00 実施済み**（Zoom要約校正・会後お礼文案あり）。システム×補助金の相互送客合意。校正: NL→Anywel、5/5→8/5 RF。Religo `members.id=256` / `one_to_ones.id=133`（manual・completed）。 |
| [meetings/1to1/1to1_matsushita_yasushi_restyle.md](meetings/1to1/1to1_matsushita_yasushi_restyle.md) | **松下靖（株式会社 Restyle／浜松やらまいか）**。2026-07-09 静岡合同懇親会で接点。**第1回 2026-07-30 JST 11:00–12:00 実施済み**（Zoom要約校正反映・会後お礼文案あり）。フロントWeb×バックシステム分業合意。お盆明け再1to1。Religo `members.id=239` / `one_to_ones.id=126`（zoom・completed・`87200793481`）。 |
| [meetings/1to1/1to1_makita_sanako_holon.md](meetings/1to1/1to1_makita_sanako_holon.md) | **牧田佐奈子（有限会社 HOLON／ダイアナ浜松／BNI ENISHI）**。2026-07-09 静岡合同懇親会で接点。**第1回 2026-07-15 JST 13:00–14:00 実施済み**（Zoom要約反映・`one_to_ones.id=117` completed）。相互事業紹介、今村千絵・アイケアラボ・観光特化HP制作者などの紹介候補合意。ローカル Religo `members.id=232`。 |
| [meetings/1to1/1to1_sawada_kosuke_hikari_law.md](meetings/1to1/1to1_sawada_kosuke_hikari_law.md) | **澤田行助（ひかり総合法律事務所／中小企業サポート弁護士／BNI HIVE・東京新宿リージョン）**。望月雅幸さん紹介。**第1回 2026-07-17 JST 10:00–11:00 実施済み**（Religo `members.id=220` / `one_to_ones.id=115`・Zoom `85158579094`）。弁護士登録26年目・顧問約60社、Claude／NotebookLM／Claude Code活用、受任管理・メール分類、ローカルAI構想、建設業顧客の相互紹介、次廣の契約トラブルと予防法務を整理。 |
| [meetings/1to1/1to1_koshiga_toshie_kt_associates.md](meetings/1to1/1to1_koshiga_toshie_kt_associates.md) | **越賀淑恵（ケイティ＆アソシエイツ／ブランド戦略プランナー／DragonFly）**。**第1回 2026-07-17 JST 18:00–19:00 実施済み**（Zoom要約反映）。企業ブランディング（MVV）特化へのシフト、戦略／戦術境界、DXクライアント×理念協業。要約のカーネル「辻さん」は下辻さん（既接続）と判断し紹介TODO削除。Religo `members.id=30` / `one_to_ones.id=95`（zoom・completed・`88169264613`）。 |
| [meetings/1to1/1to1_sato_takuto_brightlink.md](meetings/1to1/1to1_sato_takuto_brightlink.md) | 佐藤 拓斗（株式会社BrightLink）**1to1＋BNIプロフィール統合**（サマリー・第N回・累積・戦略・リファーラル）。第1回 **2026-04-03 JST 07:15–08:15**・Zoom。 |
| [meetings/1to1/1to1_okamoto_kachiteru_present.md](meetings/1to1/1to1_okamoto_kachiteru_present.md) | **岡元智美（RyoTen）**。**2026-10-11（日）JST 09:00–10:00 実施済み**（Zoom要約校正）。強みを資料化、生活記憶アプリは最初からアプリ・日次リマインド・名称はアンケート。回数は第3回 10/2（`#188`・議事録なし）、第4回 10/11（`#172`）、第5回 10/29（`#189`）。**2026-10-29（木）JST 09:00–10:00 生活記憶サービス セッション① 実施済み**（Zoom要約校正）。三つのベネフィット、リマインダーとの比較表、ターゲットは「しっかりしたいけど続かない人」、カテゴリ分けは置かない。セッション②の日程は未定。**第6回 2026-11-19（木）JST 13:00–14:00 実施済み**（`#213`・manual。Zoom要約校正）。バディ制度は文化と LT・ST の役割を先に、二対一も候補。岡元さんの新事業（紹介をスキルにする仕組み・来年）。アプリ名「つぎどき」・コンセプト「忘れても困らない暮らし」で合意。第2回 2026-07-03 は資料×システム協業合意。 |
| [meetings/1to1/1to1_kimura_anna_andirich.md](meetings/1to1/1to1_kimura_anna_andirich.md) | **木村杏那（株式会社Andirich／建設業の業務改善パートナー／DragonFly）**。第1回 `#68`／第2回 `#85`／第3回 `#143`。**第4回 2026-09-28 JST 09:00–09:45 実施済み**（Google Meet・文字起こし校正・`one_to_ones.id=193`（2026-11-06 作成）／`members.id=149`）。予算300万円、スマホ対応Web優先、必須とオプション分割、予定表は今日・今週・今月。要件は [20260928](meetings/1to1/1to1_kimura_anna_andirich_requirements_20260928.md)。会後お礼はフランク案・送信待ち。**第5回 2026-10-30 JST 12:00–13:00 実施済み**（Zoom・`#182`）。杏那さんが Claude で作ったパートナー管理システムのレビュー。Vercel はテスト用・本番は別構成を検討、DB 直結は API 層の要否を確認、保守範囲を顧客と合意。 |
| [meetings/1to1/1to1_sekiya_kenta_aie.md](meetings/1to1/1to1_sekiya_kenta_aie.md) | **関谷健太（株式会社And Innovation Engineering／伴走型システム開発／BNI bonheur バイスプレジデント）**。ボヌール奥田さんの紹介。**第1回 2026-10-30 JST 14:15–15:15 実施済み**（Zoom・`#181`・`members.id=425`）。同業。台本と議事録。伴走・工数透明・納品後フォローで一致。AIリスキリング助成金スキームでの連携に合意（制度の裏付けは要確認）。関谷さんはBNI経由で2年弱・数千万円規模。WM属人化の課題共有。1to1継続・よさこいツアー参加意向。 |
| [meetings/1to1/1to1_kimura_anna_andirich_requirements_20260928.md](meetings/1to1/1to1_kimura_anna_andirich_requirements_20260928.md) | **木村杏那 第4回121 要件**。建設業向け。日報→給与、工事、現場トーク、予定表が幹。AIは施工写真の部位分類でオプション。予算300万円、Web優先。 |
| [meetings/1to1/materials/kimura_anna_construction_app_request_20260928.pdf](meetings/1to1/materials/kimura_anna_construction_app_request_20260928.pdf) | 杏那さん第4回・アプリ開発依頼資料（機能と画面。2026-09-28 受領）。 |
| [meetings/1to1/materials/kimura_anna_construction_current_20260928.pdf](meetings/1to1/materials/kimura_anna_construction_current_20260928.pdf) | 杏那さん第4回・現状と規模（LINE／Excel、人数、その他やりたいこと）。 |
| [meetings/1to1/materials/kimura_anna_cursor_workspace_demo_script.md](meetings/1to1/materials/kimura_anna_cursor_workspace_demo_script.md) | **杏那さん第3回 ライブデモ台本**（2026-08-20 17:46）。架空サンプル運送CSVをCursorで読む。Drive/Gmailは任意。本番シート・送信禁止。 |
| [meetings/1to1/materials/kimura_anna_cursor_demo_master.csv](meetings/1to1/materials/kimura_anna_cursor_demo_master.csv) | 杏那さん第3回デモ用・架空マスターCSV。 |
| [meetings/1to1/materials/kimura_anna_cursor_demo_integrated.csv](meetings/1to1/materials/kimura_anna_cursor_demo_integrated.csv) | 杏那さん第3回デモ用・架空統合CSV。 |
| [meetings/1to1/materials/kimura_anna_cursor_demo_day_0818.csv](meetings/1to1/materials/kimura_anna_cursor_demo_day_0818.csv) | 杏那さん第3回デモ用・架空日次CSV。 |
| [meetings/1to1/1to1_kimura_kengo_mfg_retail.md](meetings/1to1/1to1_kimura_kengo_mfg_retail.md) | **木村健悟（ハート・プランニング／倉敷屋／Tシャツプリント）**。**第2回 2026-06-26 JST 10:00–11:00 実施済み**（Religo id TODO）。自己紹介シート統合済。第2回はTシャツプリント事業の価格感・小ロット/修正/追加注文対応、次廣のReligo（会話上の呼称: Ribo）紹介、BCP支援ツール、木村さんの社内システム導入相談、Tシャツ相見積もり・6/29後のセカンドオピニオン・こうたくんへの声かけを整理。付録に旧システム構想全文（2025-03-12・時刻TODO）。 |
| [meetings/1to1/1to1_kimura_hidetsugu_kokuhosha.md](meetings/1to1/1to1_kimura_hidetsugu_kokuhosha.md) | **木村秀継（株式会社国宝社／BNI SPREAD）**。第1回 `#22`／第2回 `#43`／第3回 2026-08-26（`#194`）／**第4回 2026-10-05 JST 19:00–19:40 実施済み**（Zoom要約校正・`#195`）／第5回 2026-10-26（`#196`）。第4回で **Oracle直接書き込み→CSV連携**に変更、2機能（PDF受注入力／作業予定表＋自動配置）で合意、10〜12月開発・1月並行テスト・**2月検収**目標。次廣が提案書・機能別見積・構成図を作成。画面モック公開済み（tugilo.com/mock）。改訂スライド23枚は 2026-08-30 送付済み。**2026-10-08:** 助成金は板橋区「デジタル化・データ利活用推進助成金」業務管理システムコース。事前相談は9月末完了。採択は未確定。**第5回 2026-10-26 JST 11:00〜 実施済み**（現場担当者 鈴木さん・香川さん同席。受注フロー・予定組みの実態をヒアリング。AI は当面含めず前回見積ベースで設計へ。正式見積を今週中。Religo 行未作成）。**第6回 2026-11-04 14:40〜 公社担当者ヒアリング予定**。 |
| [meetings/1to1/1to1_kimura_hidetsugu_kokuhosha_hearing_20261026.md](meetings/1to1/1to1_kimura_hidetsugu_kokuhosha_hearing_20261026.md) | **木村秀継 第5回（2026-10-26 JST 11:00〜）国宝社様 担当者ヒアリング — 聞くことリストと進行原稿**。★最優先 8 項目（実 PDF の形式・件数・予定を組む人・設備適性・稼働枠・優先順位・利用者・既存会社進捗）、流れ順 32 問、60 分原稿、木村さんとだけ話す助成金の 2 点、§3A 11/4 公社面談で聞くこと 4 点（審査日数・交付決定前発注の可否・2社見積・変更申請。実施要領 2026-10-26 確認）、記録先、回答メモ。 |
| [meetings/1to1/1to1_kimura_hidetsugu_kokuhosha_requirements_20260529.md](meetings/1to1/1to1_kimura_hidetsugu_kokuhosha_requirements_20260529.md) | **木村秀継 第2回121 要望整理**。PDF注文書手入力削減、VB+Oracle温存、社内Web。第3回追加は [20260826](meetings/1to1/1to1_kimura_hidetsugu_kokuhosha_requirements_20260826.md)。 |
| [meetings/1to1/1to1_kimura_hidetsugu_kokuhosha_requirements_20261026.md](meetings/1to1/1to1_kimura_hidetsugu_kokuhosha_requirements_20261026.md) | **木村秀継 第5回121 要件整理 — 注文書 PDF の読取方式と入力項目の対応**。受領した現行 VB 受注入力画面（基本情報・詳細情報）と注文書 PDF（スキャン画像・様式固定）から、**OCR＋座標テンプレート（AI 不要）** の判断、注文書の項目 H1〜H14・S1〜S7・明細列、VB 画面の項目と PDF からの充足可否、M2 設計への反映 7 点、確認事項。2026-10-26 13:45 JST。業務データ・公開禁止。 |
| [meetings/1to1/1to1_kimura_hidetsugu_kokuhosha_requirements_20260826.md](meetings/1to1/1to1_kimura_hidetsugu_kokuhosha_requirements_20260826.md) | **木村秀継 第3回121 追加要件**。生産予定組み（6列グリッド・DnD・手追加・工数）。依頼表・予定表実物は 2026-08-27 受領。PostgreSQL、Docker／専用PC。7月提案は §16 に追加。 |
| [meetings/1to1/1to1_tamura_kodai_money_cooking.md](meetings/1to1/1to1_tamura_kodai_money_cooking.md) | **田村広大（お金の料理教室・BNI カーネル）**。**第1回 2026-05-07 JST 15:57〜**（終了時刻 TODO）・Zoom。金融/保険/投資助言、建設業向け損保削減＋DX協業、SE・SEO・FC専門家紹介、次廣の保険/投資相談 Todo を整理。**SEO（垣谷直人）121は 2026-06-04 着地**→ [`1to1_kakiya_naoto_dock.md`](meetings/1to1/1to1_kakiya_naoto_dock.md)。 |
| [meetings/1to1/1to1_shimotsuji_hs_neo_project.md](meetings/1to1/1to1_shimotsuji_hs_neo_project.md) | **下辻宏明（株式会社hsネオプロジェクト・BNI カーネル）**。田村紹介・**同業**。**第1回 Zoom 2026-05-19 JST 14:00〜**（`one_to_ones.id=27`）。**2026-08-06:** 里見允二おつなぎに里見 OK → 下辻へ予告文あり（三者送信 TODO）。 |
| [meetings/1to1/1to1_tamura_suzuka_coeurflamberge.md](meetings/1to1/1to1_tamura_suzuka_coeurflamberge.md) | **田村鈴夏（クールフランベルジュ／建設業向けSNS求人動画／DragonFly）**。第221回 2026-09-08 入会（推薦 西浦雅）。`members.id=344`（ビジター `#180` は残置）。**第1回 2026-11-26（木）JST 13:00–13:58 実施済み**（田村さん主催の Google Meet・文字起こしを校正・`one_to_ones.id=217` manual・completed）。今西さんスタイルで田村さんの回（次回1月は次廣の番）。建設業の求人動画250本以上、契約前のサンプル動画、1本 8,000円→2027年1月から12,000円（次廣は15,000円も後押し）。SNS求人は「価値観の合う人が来る」。小渕茉那虎さんとの1to1は未実施で早めを推奨。ピタカット動画で次廣のシステムと協業中。お礼案A/B。 |
| [meetings/1to1/1to1_tanabe_hikaru_telecom_sns.md](meetings/1to1/1to1_tanabe_hikaru_telecom_sns.md) | **田辺光**（通信・新電力・SNS運用代行）。**船津麻理子**紹介・**第207回（2026-05-12）ゲスト**。**第1回 2026-05-19 JST 16:00–17:00** 予定（議事録・`one_to_ones.id` TODO）。表記「田村光」は名簿照合要確認。 |
| [meetings/1to1/1to1_tsuji_ryo_mainc_meo.md](meetings/1to1/1to1_tsuji_ryo_mainc_meo.md) | **辻亮（株式会社MainC／MEO・SEO・HP・SNS／BNI TRES STELLAS）**。髙月さん121・トレスステラ紹介経由。**第1回 Zoom 2026-05-18 JST 16:00〜**（終了時刻 TODO・`one_to_ones.id = 26`）。NEリージョン・守成クラブ他。**6/5 リージョンフォーラム**名刺交換予定。 |
| [meetings/1to1/1to1_takatsuki_yuuka_eatomslab.md](meetings/1to1/1to1_takatsuki_yuuka_eatomslab.md) | **髙月佑果（イートムラボ／料理教室・ロジカルクッキング／BNI TRES STELLAS）**。**第1回 2026-04-30 JST 09:00–10:00 実施済み**（Religo id TODO）。NCASプロフィールとZoom要約を統合し、包丁の持ち方レッスン、認定講師育成、東京対面レッスン、50代女性向け食と健康レッスン、次廣のAI業務改善システム構築紹介、辻氏（MEO・SNS運用）・平山氏（シングルマザーコミュニティ）・蒲田氏・ウェブデザイナーを軸にした相互紹介方針を整理。 |
| [meetings/1to1/1to1_maeda_referral_imaishi.md](meetings/1to1/1to1_maeda_referral_imaishi.md) | **前田 和良（マーケ・コンサル／実装伴走・群馬／非BNI）**。今西様紹介・**DragonFly・平山氏**経由の接点。**第1回 Zoom 実施済み**（要約反映・**開始終了時刻 YAML TODO**）。思考R診断・AI情報交換・事例共有。**見積レンジ50〜80万円（最小）**等は議事録本文。静岡対面・今西様同席は日程未定。 |
| [meetings/1to1/1to1_nishihara_kaon_referral_imaishi.md](meetings/1to1/1to1_nishihara_kaon_referral_imaishi.md) | **西原 海成（AIコンサル・アプリ開発／営業マネージャー／非BNI）**。今西俊明氏紹介。**第1回 2026-07-02 JST 16:00–17:00 実施済み**（Religo `one_to_ones.id=105`、`members.id=190`）。**第2回 2026-07-16 JST 13:00開始・オンライン実施済み**（Religo `one_to_ones.id=114`・Zoom `89509218741`、終了時刻 TODO／DBは14:00仮置き）。西原氏同席で佐藤代表と初顔合わせし、キャパシティ超過時の相互外注、案件共有→概算→営業フィー加算の見積フローを確認。手数料の割合・適用条件は実案件前に書面確認する。 |
| [meetings/1to1/1to1_hatta_genji_hatta_design.md](meetings/1to1/1to1_hatta_genji_hatta_design.md) | **八田 玄治（HATTA DESIGN OFFICE／グラフィック＆WEBデザイナー／ビジター）**。今西俊明氏紹介（元上司）。**6/23 第212回 V11 初参加**。**第1回 2026-07-03 JST 13:00–14:00 実施済み**（次廣×八田・Zoom）。UI協業・静岡観光協会チラシ来年度依頼（約5万円）・AI活用議論・8/4定例会（今西MP）再参加。入会は費用面で保留。Religo id TODO。 |
| [meetings/1to1/1to1_fujimoto_yuki_tax_advisor.md](meetings/1to1/1to1_fujimoto_yuki_tax_advisor.md) | **藤本勇輝（BNI トレスステラ／税金アドバイザー）**。船津麻理子さん紹介・**第1回 Zoom 2026-05-21 JST 11:00〜**（終了時刻・正式カテゴリー TODO）。医療クリニック特化税理士、税務セカンドオピニオン、未来会計、次廣の法人化・顧問税理士活用・AI/ITツール活用課題を整理。 |
| [meetings/1to1/1to1_gondo_chiemi_campanula.md](meetings/1to1/1to1_gondo_chiemi_campanula.md) | **権堂千栄実（株式会社Campanula／企業研修・人材育成・業務改善／BNI パッシオーネ PASSIONE）**。**第1回 2026-05-21 実施済み**（開始終了時刻・正式カテゴリー・読み TODO）。建設業/製造業の現場密着支援、タイル技能者育成、マネージャー育成、評価制度、業務フロー改善、リファラルマーケット講座、建設業サポートコミュニティ、次廣との教育設計×システム化の協業可能性を整理。 |
| [meetings/1to1/1to1_nishioka_foreign_trainee.md](meetings/1to1/1to1_nishioka_foreign_trainee.md) | **西岡優希（外国人技能実習生受入れ・育成就労支援／BNI DragonFly）**。**第1回 2026-05-21 JST 14:50〜**（終了時刻・組合名 TODO）。24時間対応・病院付き添い・月1回寮訪問の手厚い実習生支援、建設業の人材不足、次廣の建設業/製造業向けAI業務改善、LINE日報・勤怠・見積・受発注のモック資料作成アクションを整理。 |
| [meetings/1to1/1to1_nampo_yuma_waibous.md](meetings/1to1/1to1_nampo_yuma_waibous.md) | **南方優馬（ワイボウズ／BNI Tifonet・東京NE）**。望月紹介・**第1回 2026-05-27 実施済み**。受動的紹介のみ（低コストEC）。補助金系は協力しない。**Religo `one_to_ones.id=35`**。 |
| [meetings/1to1/1to1_nishiura_miyabi_draci.md](meetings/1to1/1to1_nishiura_miyabi_draci.md) | **西浦雅（株式会社Myria-mu／BNI DragonFly／外構SNS集客）**。**第1回 2026-06-04 JST 15:00–16:00 実施済み**・**Religo `one_to_ones.id=66`**。Draci（WordPress）案件は3層アカウント管理、掲示板テストサーバー、支部検索、フォント変更を整理。**第2回 2026-06-14 JST 20:00〜実施済み**（終了時刻・Religo id TODO）。Myria-mu の顧客問い合わせ、施工店最大3社抽出、契約・報告、インフルエンサー専用URL、報酬計算（3%/4%要確認）、公式LINE/Lステップ連携の管理システム相談を整理。 |
| [meetings/1to1/1to1_terada_tifonet_engineer_collaboration.md](meetings/1to1/1to1_terada_tifonet_engineer_collaboration.md) | **寺田直史（株式会社ハーベスト／BNI Tifonet）**。西浦さん紹介・**第1回 2026-06-01 JST 17:00–18:00 実施済み**・**Religo `one_to_ones.id=40`**。Zoom要約反映。SES高還元モデル（90%還元＋ボーナス）、知人エンジニア紹介、キャパ超過時のSES活用、要件定義×実装パワーチーム、アイビーコミュニケーションズ藤井氏紹介、法人フロント協力を整理。正式氏名表記は要確認。 |
| [meetings/1to1/1to1_mitarai_fudotech.md](meetings/1to1/1to1_mitarai_fudotech.md) | **御手洗さん（株式会社風土テック／BNI VORTEX）**。VORTEX の加門さん紹介・**第1回 2026-05-22 JST 09:00〜実施済み**（終了時刻 TODO・`one_to_ones.id = 32`）。建設業採用支援・採用活動の資産化・MVV/SNS/無料媒体支援、次廣の LINE 日報/建設業務改善事例、外国人労働者支援・西岡さん三者連携、メンバー表交換、6月リージョンフォーラム対面、2〜3ヶ月ごとの情報交換、西岡さん了承後の3名グループ作成確認を整理。 |
| [meetings/1to1/1to1_morizono_yuki_4stella.md](meetings/1to1/1to1_morizono_yuki_4stella.md) | **森園友喜（4Stella合同会社／AI×事務代行／BNI DragonFly）**。**第1回 2026-07-01 JST 13:00–14:00 実施済み**・**Religo `one_to_ones.id=91`**。Zoom要約反映。協業・相互紹介合意（建設・製造×事務代行↔仕組み化）、Religo紹介、増本・平岡・清原・杏那・小中を紹介候補に整理。70名体制・5時間2万円〜・Before/After追加アドバイス・TLT後121本格化。 |
| [meetings/1to1/1to1_mochizuki_masayuki_moonlight.md](meetings/1to1/1to1_mochizuki_masayuki_moonlight.md) | **望月雅幸（合同会社 moonlight／社労士・スタートアップ企業／BNI DragonFly）**。**第1回 2026-03-06**（`one_to_ones.id=6`）→ **第2回 2026-07-02**（`id=93`）→ **第3回 2026-11-09 JST 11:00–12:00**（`id=200`・手動登録）。ワーカーブロスのシステム開発を働き方改革推進支援助成金の前提で進める合意。お礼は未送信。 |
| [meetings/1to1/1to1_noguchi_yuko_hair_salon_viv.md](meetings/1to1/1to1_noguchi_yuko_hair_salon_viv.md) | **野口裕子（HAIR SALON ViV／BNI DragonFly→2026年5月退会決定）**。**第1回 2026-05-25 JST 15:00〜実施済み**（終了・Religo id TODO）。個人経営・火曜営業と定例会両立不可、ホットペッパー/紙予約課題、軍司LINE3ヶ月、次廣無償PC支援・夏頃予約システム提案、ジンボウさん1to1リファラル合意。 |
| [meetings/1to1/1to1_matsukura_kenji_glassfilm_coating.md](meetings/1to1/1to1_matsukura_kenji_glassfilm_coating.md) | **松倉健治（株式会社松和／エアロゲル透明断熱フィルム・BNI DragonFly）**。**第1回 2026-04-24 JST 11:30–12:30 実施済み**（Religo `one_to_ones.id=19`）・Zoom。NCASプロフィールとZoom要約を統合し、エアロゲル透明断熱フィルム、ガラスコーティング、高級リゾートホテル・富裕層住宅・既存建物向け紹介軸、次廣のAI業務改善システム、外注ブロック管理システム上の接点、静岡インテリア商材卸し会社への紹介検討、リファーラル発表の外向け表現改善、AI秘書システム商品化助言、Action Items を整理。 |
| [meetings/1to1/1to1_otake_erika_welfare.md](meetings/1to1/1to1_otake_erika_welfare.md) | **大竹絵理香（個人事業主／福利厚生・ネイル／DragonFly・トレーニング）**。第1回 `#86`／第2回 `#183`／第3回 `#231`（11/13・BNI継続決断）／第4回 `#244`（11/26・MP準備・ネイル×コーチング）／第5回 `#238`（12/14・25,000円サービス・開業届・融資）。notes 取込済み（2026-12-17）。 |
| [meetings/1to1/1to1_takeuchi_shunta_athlete_insurance.md](meetings/1to1/1to1_takeuchi_shunta_athlete_insurance.md) | **竹内駿太（エグゼクティブランス／アスリート専門生命保険・BNI DragonFly）**。**第1回 2026-04-20 JST 15:53〜**（`#18`）。**第2回 2026-11-09 JST 13:00–14:00 実施**（`#201` manual。9/14から延期。インタビュー協力）。屋号 tugilo・鐘庵・岡元智美アプリ。記事確認 **11/16 13:00**。お礼未送信。 |
| [meetings/1to1/1to1_gunji_lstep_webhook.md](meetings/1to1/1to1_gunji_lstep_webhook.md) | **軍司敦哉（株式会社Conduct／LINE公式アカウント運用代行）**。**第1回 2026-03-30 JST 15:30–16:30 実施済み**、**第2回 2026-04-01 JST 14:00–15:00 実施済み**（実施方法・Religo id TODO）。第2回はリンクアットジャパン向け **Lステップ + AIチャットボット提案**、Genspark提案資料、スタートプラン約100万円、軍司さんLステップ構築 × 次廣Webhook/API/AI構築の役割分担、エンジニアリングパートナー同席、技術論点・価格・横展開・Action Items を整理。 |
| [meetings/1to1/1to1_yonezawa_yuka_comechan_design.md](meetings/1to1/1to1_yonezawa_yuka_comechan_design.md) | **米澤 侑桂（こめちゃんデザイン）**。第1回 2026-04-08（`#12`）。第2回 2026-07-27（`#130`）。**第3回 2026-12-04 JST 11:00–12:00（`#223` manual）** — 次どき UI/アイコン正式依頼／伊藤税理士サイト納品前（PP追加）／Webマス・大倉補助。お礼未送信。藤本周さんとのおつなぎは双方了承済み。Messenger初回文を 2026-12-15 21:22 JST に送信用に調整。 |
| [proposals/tugilo___こめちゃんデザイン_案件共有ミーティング_20260727043716.pdf](proposals/tugilo___こめちゃんデザイン_案件共有ミーティング_20260727043716.pdf) | **tugilo × こめちゃんデザイン 案件共有**（2026-07-27）。雷強ビジネスHP・みつナビアイコン・今後の協業。第2回121資料。 |
| [meetings/1to1/1to1_yoshida_takuma_yoshida_clinic.md](meetings/1to1/1to1_yoshida_takuma_yoshida_clinic.md) | **吉田拓磨（吉田クリニック御一家・非BNI）**。**第1回 2026-06-11 実施済み**・`#77`（時刻 TODO）。**第2回 2026-09-08（火）JST 15:00–16:20**・`#155`（manual／`members.id=170`）。個人コンサル＋MEO（フローデザイン）。次廣案件参画・AI講座共同・プロデュース合意。会後仮説: 事業起点は **収益化設計×初速**。年内BNI入会希望（妻の理解待ち）。 |
| [meetings/1to1/1to1_kadowaki_yui_omoroo.md](meetings/1to1/1to1_kadowaki_yui_omoroo.md) | **門脇優衣（株式会社オモロー／SNSマーケティング・DragonFly第210回ビジター）**。**第1回 2026-06-11 JST 17:00〜実施済み**（終了時刻 TODO）。`one_to_ones.id=73`（`members.id=150`）。Instagram特化型スクール **バズミーキャンパス**（3,000円/15,000円/50,000円・約800人生徒・学校型プラットフォーム）、AIアバター授業・コイン制度・地域別コミュニティ、熊本廃校ホテル地方創生、営業担当メンバーのBNI参加検討、SNS集客後の予約/LINE/顧客管理導線での tugilo 連携可能性を整理。 |
| [meetings/1to1/1to1_hirayama_mayumi_lifesupport.md](meetings/1to1/1to1_hirayama_mayumi_lifesupport.md) | **平山 真由美（ライフサポート／シングルマザー専門事業コンシェルジュ）**。**第1回 2026-04-08 JST 11:00〜**（終了時刻 TODO）・Zoom。**議事録体裁**（概要・決定・アクション・協業案・次回 RF 11/9）。 |
| [meetings/1to1/1to1_ito_takao_phoenix_jsp.md](meetings/1to1/1to1_ito_takao_phoenix_jsp.md) | **伊藤隆夫（フェニックス人事労務／株式会社フェニックスミッション・BNI 大人なじみ）**。飯塚さん経由の**クロスチャプター**。**第1回実施済み**（Zoom・文字起こし要約を 2026-05-13 反映。正式日時 YAML **TODO**）。協業・業務改善助成金・ローカルLLM提案書・多摩スキー紹介。
| [meetings/1to1/1to1_iizuka_graphic_design.md](meetings/1to1/1to1_iizuka_graphic_design.md) | **飯塚氏（グラフィックデザイナー・BNI 大人なじみ）**。**第1回 2026-04-27 JST 10:58〜**（終了時刻 TODO）・Zoom。社労士/雨漏り調査/竹本氏紹介、田渕氏（庵治石）・行政書士メンバー紹介、システム×デザイン協業、月次1on1合意を整理。 |
| [meetings/1to1/1to1_jimbo_ryota_snep.md](meetings/1to1/1to1_jimbo_ryota_snep.md) | **神保玲太（SNEP株式会社・10分ネイル／BNI Diana）**。鈴木健介さん紹介・**第1回 2026-05-28 実施済み**（開始終了時刻 TODO）・**Religo `one_to_ones.id=36`**。10分ネイル戦略、脱ホットペッパー支援、BNI向け予約管理システム（月額1万円以下・4,980円基本＋オプション）、MEO等集客支援パワーチーム、周期リマインド、野口さん接続、プロトタイプ優先共有を整理。 |
| [meetings/1to1/1to1_mihara_naoya_nomore.md](meetings/1to1/1to1_mihara_naoya_nomore.md) | **三原直也（株式会社NOMORE／Notionによる生産性向上支援・BNI インフィニティ）**。**第1回 2026-07-23 JST 14:00–15:15 実施済み**（Zoom要約校正・`one_to_ones.id=119` completed／`members.id=233`）。システム非対象→Notion紹介の連携合意、製造・士業紹介、Religo共鳴、定期1to1、清水移籍（今西さん働きかけ）を整理。 |
| [meetings/1to1/1to1_furuya_shuji_telecom_cost.md](meetings/1to1/1to1_furuya_shuji_telecom_cost.md) | **古屋周治（合同会社TF 代表社員／屋号スマホドクター静岡葵）**。三本柱＝**携帯回線（固定費削減）・害虫ブロック取扱店・不動産売買仲介（宅建士）**。**BNI インフィニティ∞（静岡セントラル・2023/10〜）／守成クラブ静岡会場 代表**。**増本重孝さん（害虫ブロック）紹介・DragonFly 第208回（2026-05-19）ゲスト**。**第1回 1to1 2026-05-29 実施**（時刻・`one_to_ones.id` TODO）。ゲストカード＋GAINSシート（2026-05-04）反映、固定費削減×業務DXの補完、守成クラブ再接続（次廣も会員・約3年ご無沙汰）、相互リファーラルを整理した事前ドキュメント。 |
| [meetings/1to1/1to1_suzuki_kensuke_studio_suzu.md](meetings/1to1/1to1_suzuki_kensuke_studio_suzu.md) | **鈴木健介（合同会社スタジオ鈴・BNI Diana）**。**第1回 2026-04-17 JST 09:55〜**（終了時刻 TODO）・Zoom。スタートアッププレゼン改善、VR×サウナコンテンツ、藤原氏（VR推進協会）紹介、北欧サウナ体験、飲食店向けAIコールセンターの芽を整理。 |
| [meetings/1to1/1to1_isobe_masayuki_nestle_detective.md](meetings/1to1/1to1_isobe_masayuki_nestle_detective.md) | **礒部昌之（ネスレ探偵事務所・BNI レブリー）**。**第1回 2026-05-16 10:00〜11:00 実施済み**（Zoom 詳細要約反映）。探偵業（レムリ／大宮）・保険営業紹介（紀川・竹内・海沼・山本）・メンバー表相互共有・倫理会ゲスト管理システム化の芽・藤枝/フランス語の接点。 |
| [meetings/1to1/1to1_harada_saori_ruiled_vision_japan.md](meetings/1to1/1to1_harada_saori_ruiled_vision_japan.md) | **原田里織（RUILED VISION JAPAN株式会社／BNI DragonFly）**。**第1回 2026-06-01 JST 14:00–15:00 実施済み**・**Religo `one_to_ones.id=37`**。店舗・施設集客を高めるLEDデジタルサイネージ、中国深圳工場との直接契約、1台から納品、販売代理店（加盟金55万円・ノルマ/在庫なし）、看板屋・電気工事士との協業、導入実績、次廣の電気工事士紹介確認、ホットペッパー代替予約システム構想、おかわり121合意を整理。 |
| [meetings/1to1/1to1_konaka_takaaki_becheerz.md](meetings/1to1/1to1_konaka_takaaki_becheerz.md) | **小中貴晃（株式会社BeCheerz／BNI DragonFly）**。**第1回 `#38`**・**第2回 `#129`**・**第3回 `#137`（2026-08-14）**。**第4回 2026-11-05 11:00–12:00 実施済み**（予定枠。ブレスト。3軸は次回に絞る。`one_to_ones.id=178`）。協業メモは [AI時代に企業が必要とするエンジニアとは](meetings/1to1/materials/konaka_junior_ops_lab.md)、スライド化は [Gensparkプロンプト](meetings/1to1/materials/konaka_ai_era_engineer_genspark_slide_prompt.md)。11期 LTST は [chapter_ltst_term11.md](meetings/chapter/chapter_ltst_term11.md)。 |
| [meetings/1to1/1to1_washizu_tomoka_tymon.md](meetings/1to1/1to1_washizu_tomoka_tymon.md) | **鷲巣智香（Tymon／ヘアメイク・静岡市駿河区）**。今西俊明さん紹介の第229回ビジター（`members.id=454`）。**第1回 2026-11-25（水）JST 14:00–15:00 実施済み**（Zoom・鷲巣さん主催と判断。`one_to_ones.id=216`・manual）。一人で時間を売る限界、男性経営者向け身だしなみ（眉毛・ヒゲ脱毛・ヘアケア）、田宮裕子さん（Create）への橋渡し。入会は幼稚園送迎が解消してから。紹介文・お礼文・今西さん報告の文案あり。 |
| [meetings/1to1/1to1_komori_yasuhito_commonize.md](meetings/1to1/1to1_komori_yasuhito_commonize.md) | **小森保人（株式会社commonize／ビジとり総代理店）**。**第1回 2026-11-25（水）JST 11:00–12:00 実施済み**（Zoom・小森さん主催。`one_to_ones.id=215`・manual。`members.id=240`）。ビジとりのプレゼン（パーフェクトプラン／税理士紹介プラン、規程作成 税別37,000円）と法人化の利点。次廣 0→1・小森 1→10 の分担でパワーチームの方向に合意。ADHD と記録の工夫で共感。1to1 継続（次回未定）。事前準備・台本・お礼文案あり。紹介候補はチャプター外のみ（次回へ持ち越し）。 |
| [meetings/1to1/materials/konaka_junior_ops_lab.md](meetings/1to1/materials/konaka_junior_ops_lab.md) | **AI時代に企業が必要とするエンジニアとは**（2026-08-14 21:57・小中さん共有用）。二人で人材定義を検討し、その後に育成・運用支援等の事業を考える。強み、次廣仮説、相談したい6点を整理。 |
| [meetings/1to1/materials/konaka_ai_era_engineer_genspark_slide_prompt.md](meetings/1to1/materials/konaka_ai_era_engineer_genspark_slide_prompt.md) | **Genspark用スライド生成プロンプト**（2026-08-14 21:59）。上記共有資料を、結論を押しつけない11枚の対話用スライドへ変換。構成・デザイン・禁止事項・最終確認を指定。 |
| [proposals/dragonfly_google_account_ltst_brief_20261205.md](proposals/dragonfly_google_account_ltst_brief_20261205.md) | **運営資産の継承計画**（2026-12-05 11:36 JST、方針合意前の確定版）。個人に依存させず次期以降も継ぐ。次は 12/10 LTST の方針合意。 |
| [proposals/dragonfly_google_account_ltst_talk_20261210.md](proposals/dragonfly_google_account_ltst_talk_20261210.md) | **12/10 LTST の短い説明**（2026-12-05 10:49 JST）。30秒原稿、今日決めること、各役職へのお願い。移管作業はしない。開始時刻は TODO。 |
| [proposals/dragonfly_google_account_ltst_picture_20261210.md](proposals/dragonfly_google_account_ltst_picture_20261210.md) | **12/10 LTST の提案**（2026-12-06 11:03 JST）。正式題「DragonFly 運営資産の継承計画」。確定版。 |
| [proposals/dragonfly_google_account_ltst_picture_20261210.pdf](proposals/dragonfly_google_account_ltst_picture_20261210.pdf) | **12/10 LTST の提案 PDF**（2026-12-06 11:03 JST）。A4・2ページの確定版。 |
| [proposals/dragonfly_google_account_inventory_20261205.csv](proposals/dragonfly_google_account_inventory_20261205.csv) | **運営資産の棚卸し台帳案**（2026-12-05、2026-12-09 に現行の応援リスト追記）。担当が埋める列と Webマスターが埋める列を分け、既知ファイルを候補として入れた。未確認は要確認。 |
| [proposals/dragonfly_ouenlist_living_setup_20261209.md](proposals/dragonfly_ouenlist_living_setup_20261209.md) | **応援したい人リスト（現行）**。名簿マスター連動・個人シート・入退会バックアップ。GAS 安装完了（2026-12-09 16:35 JST）。 |
| [proposals/dragonfly_ouenlist_roster_sync.gs](proposals/dragonfly_ouenlist_roster_sync.gs) | **応援リスト名簿同期 GAS**（本体コンテナに安装済み）。名簿マスター→まとめ、新規シート追加、退会は保管後削除、差分時 Drive バックアップ。10分トリガー。 |
| [proposals/dragonfly_ouenlist_industry_search_setup_20261209.md](proposals/dragonfly_ouenlist_industry_search_setup_20261209.md) | **業種つながり検索 Web アプリ**（v3・スマホカード表示）。本体と分離・読取専用。[公開URL](https://script.google.com/macros/s/AKfycbzraGhYeP5vlk8fdBvZQY3NKGqPmsbM4q3HsozfwPgctU7dmiJGtJpG_-Acsffkj09l/exec) |
| [proposals/dragonfly_ouenlist_industry_search.gs](proposals/dragonfly_ouenlist_industry_search.gs) | 業種検索 Web アプリ本体（スタンドアロン GAS）。 |
| [proposals/dragonfly_ouenlist_industry_search.html](proposals/dragonfly_ouenlist_industry_search.html) | 業種検索 UI（スマホカード・検索中エフェクト・v5 で「〇〇さんに声をかける」ボタンと文面コピーのモーダル）。Apps Script では `Index`。 |
| [proposals/dragonfly_ouenlist_ltst_brief_20261210.html](proposals/dragonfly_ouenlist_ltst_brief_20261210.html) | **応援したい人リスト LTST 説明**（2026-12-10 15:40 JST 改訂）。A4・2ページ。題「出会いを紹介とビジターにつなげる」。横断検索→声かけ→ビジター参加・リファーラル。いまの正本（40人リスト・手動運用）と自動同期の試作を区別し、切り替えを相談事項に入れた。 |
| [proposals/dragonfly_ouenlist_ltst_brief_20261210.pdf](proposals/dragonfly_ouenlist_ltst_brief_20261210.pdf) | 上記の印刷用 PDF（A4・2ページ）。LTST 共有用: [Drive の同じ PDF](https://drive.google.com/file/d/1ZhMv99ysPxCyK4fDudByDVbYM73OWvJT/view)（tugilo / BNI フォルダ）。 |
| [proposals/dragonfly_training_ne_nov2026_update_20261210.pdf](proposals/dragonfly_training_ne_nov2026_update_20261210.pdf) | **NE 11月トレーニング反映結果**（2026-12-10 00:54 JST・トレーニング担当向け）。40件／22名の更新一覧、称賛候補（3件以上）、種別集計。未来日付は維持。元 HTML: [同名.html](proposals/dragonfly_training_ne_nov2026_update_20261210.html)。 |
| [proposals/dragonfly_training_sheet_ownership_transfer_20261203.md](proposals/dragonfly_training_sheet_ownership_transfer_20261203.md) | **受講管理シート・GAS の所有者移管検討**（2026-12-03）。移管先 dragonflybni.ne.16@gmail.com。**§9 タブ順:** 先頭＝一覧、`バックアップ_*` は必ず末尾（2026-12-16 並べ替え済）。 |
| [proposals/dragonfly_training_ondemand_link_fix_20261203.md](proposals/dragonfly_training_ondemand_link_fix_20261203.md) | **オンデマンドリンク修正**（2026-12-03）。旧 Schoox/Business Builder → **https://bni.jp/ja/academy**。一覧 E2–G2 反映済。**GAS の `BUILDER_URL` も次廣さんが 11:02 JST 更新済み**。 |
| [proposals/dragonfly_training_retake_motivation_20261203.pdf](proposals/dragonfly_training_retake_motivation_20261203.pdf) | **トレーニングは上質な1to1と成果の土台**（配布用・A4 3ページ・2026-12-03 01:08 JST。「研修」→「トレーニング」統一）。因果の流れ図、伝え方の言い換え、BOR閉室前・全員へ「ぜひ1to1も」、黄色→申込→当日一声の手順、定例会60秒読み上げ。[HTML](proposals/dragonfly_training_retake_motivation_20261203.html)／要件正本 [requirements](proposals/dragonfly_training_retake_motivation_requirements_20261203.md)。 |
| [proposals/dragonfly_training_retake_motivation_requirements_20261203.md](proposals/dragonfly_training_retake_motivation_requirements_20261203.md) | **トレーニング「2回目以降」の意欲づくり — 要件と文面**（実装前）。配布用 PDF の正本メモ。11期の筋、BOR閉室前・全員へ一声、定例会／個別文面、実装候補 A〜D。 |
| [proposals/dragonfly_training_chapter_summary_requirements_20261128.md](proposals/dragonfly_training_chapter_summary_requirements_20261128.md) | **トレーニング受講状況 チャプターまとめ — 要件と実装**（2026-11-28 10:49 JST・案5を先行）。LT・ST目線／メンバー目線で欲しい情報、公開の線引き（名前は前向きな情報だけ）、受講管理シートのタブ「チャプターまとめ」「まとめ推移」の構成、毎月1日の推移記録 GAS（`recordTrainingSnapshot`）、制約。 |
| [proposals/dragonfly_training_status_tool_ideas_20261127.pdf](proposals/dragonfly_training_status_tool_ideas_20261127.pdf) | **トレーニング受講状況シート 追加機能の案**（2026-11-27・A4 2ページ・意見募集用）。同じ回に行く人の表示、今週受講した人の一覧（賞賛用）、次のおすすめ表示、カレンダー登録ボタン、チャプター全体のまとめ（BOD 向け）、新メンバーの「まだ時期ではない」表示の6案と、入れないもの（自動リマインド・ランキング）。回答は Google フォーム（https://forms.gle/qsqVDd7aPLs2LqS47 、フォームと回答シートは Drive の BNI フォルダ）。実装は反応を見てから。元 HTML: [同名.html](proposals/dragonfly_training_status_tool_ideas_20261127.html)。 |
| [proposals/dragonfly_training_status_tool_20261127.pdf](proposals/dragonfly_training_status_tool_20261127.pdf) | **トレーニング受講状況の見える化（案）**（2026-11-27・A4 2ページ）。メンバー全員が最終受講日を本人入力し、受講から9か月以内＝グリーン、目安（1年）の3か月前＝イエロー、1年超＝レッド、未受講・未入力＝グレー。目的（2年目以降の受講の途切れを防ぐ）、使い方、効果、やめられること、注意（正式記録は BNI Connect）、相談事項。大竹さん（トレーニング担当）・BOD への相談用。「トレーニングは義務ではなく権利」。Religo には載せず、誰でも管理・引き継ぎできる共有スプレッドシートで運用（シートはチャプターのアカウントに置く）。元 HTML: [同名.html](proposals/dragonfly_training_status_tool_20261127.html)。**2026-11-27 20:46 更新:** 試作シートの実装に合わせて A4 3ページに改版（イエロー＝受講から10か月、ブルー＝未来日は予定で実績に数えない、名前の金・緑強調、次回開催の自動更新と申込リンク、名簿自動取込、スマホ入力 Web アプリ、グラデュエート/ファシリテーター条件の自動判定、相談事項に既存トレーニング管理シートとの関係・持ち主移管・公開範囲）。 |
| [proposals/AI時代に_企業が必要とするエンジニアとは_20260814132404.pdf](proposals/AI時代に_企業が必要とするエンジニアとは_20260814132404.pdf) | **小中さん共有用スライド（修正版）**（2026-08-14）。11枚。次廣の判断（バイブコーディング良し／一人で分業一式／バグは技術を問わず出る）を反映。初版: [同名.pdf](proposals/AI時代に_企業が必要とするエンジニアとは.pdf)。 |
| [meetings/1to1/1to1_yamamoto_yoko_idemitsu_credit.md](meetings/1to1/1to1_yamamoto_yoko_idemitsu_credit.md) | **山本葉子（出光クレジット／BNI DragonFly）**。第1回 **2026-06-03 JST 15:00–16:00**（`#41`）。第2回 **2026-09-16 JST 13:30–14:30** Zoom 実施済み（`#159` completed）。紹介フックは野球好きの経営者／社用車5台以上／スタートアップ。お礼文案あり・送信待ち。 |
| [meetings/1to1/materials/animal_hospital_line_reservation_flyer_202606.md](meetings/1to1/materials/animal_hospital_line_reservation_flyer_202606.md) | **動物病院向け LINE予約チラシ（A4・ビジュアル中心）**。yamabuki 実画面キャプチャ5枚接続済み（v4 2026-06-03）。 |
| [meetings/1to1/materials/screenshot_capture_guide.md](meetings/1to1/materials/screenshot_capture_guide.md) | 上記チラシ用 **yamabuki スクリーンショット取得手順**（LIFF 3枚・管理画面2枚・LINE通知1枚）。 |
| [meetings/1to1/1to1_iida_chiho_sui.md](meetings/1to1/1to1_iida_chiho_sui.md) | **飯田千帆（彗 sui／経営者向け開運占い師／BNI DragonFly）**。**第1回 121 2026-06-12 JST 09:00-10:00 実施済み**・**Religo `one_to_ones.id=69`**。**総合鑑定 2026-06-22 10:00-11:00 実施済み**（メインプレ前日）。**2026-09-01 第220回真正度確認:** 次廣→千帆さん外部RF（顧問税理士＝事務所所長）。業種合わせではなく「意見を聞きすぎて決断がブレる人 × 背中を押す千帆さん」。口頭用・議事録用あり。OCC・WEBマスター・飯田香との同姓区別。
| [meetings/1to1/1to1_kiyohara_kasami_ui.md](meetings/1to1/1to1_kiyohara_kasami_ui.md) | **清原佳彩美（株式会社u\`i／サロン向け育毛機器・商材販売／BNI DragonFly）**。**第1回 2026-06-12 JST 10:00〜実施済み**・**Religo `one_to_ones.id=70`**（終了時刻 TODO・Zoom要約反映）。まつ毛美容液「伸びるラッシュ」、毛根由来幹細胞50%の育毛美容液、育毛マシン、予防育毛、FC展開構想を整理。Zoom誤記校正（宮城→西浦雅、千葉→飯田千帆、松本→増本）。清原×千帆は旧知・入会きっかけ。次廣の業務改善システム説明、6/15メインプレゼンリハ参加、システム相談の再121合意を記録。 |
| [meetings/1to1/1to1_masumoto_shigetaka_pestblock.md](meetings/1to1/1to1_masumoto_shigetaka_pestblock.md) | **増本重孝（プロテクトラボ／害虫ブロック・ピタカット）**。第1〜4回 `#76`/`#127`/`#156`/`#214`。**第5回 2026-12-03 `#243`**: 正式販売 2027-03-08・購入ロック、代理店リスト地域順（静岡は古屋最上位）・問い合わせ両配信、アンバサダー再編、12期役員・積立のトレーニング全額補助。notes 取込済み（2026-12-17）。 |
| [meetings/1to1/1to1_iida_kaori_libero.md](meetings/1to1/1to1_iida_kaori_libero.md) | **飯田香（Libero／グラントイーワンズ代理店／BNI DragonFly）**。**第1回 2026-06-17 実施済み**（Religo `one_to_ones.id=67`）・**第2回 2026-06-25 JST 13:00–14:00 実施済み**。第1回は次廣事業紹介・BCPシステム開発相談。第2回は当日朝の地震対応、ティフォーネット（表記要確認）と **SONAE / LINE公式連携** の安否確認比較、来週LT提案、グラントイーワンズの **ながら健康美容法**（着る・寝る・飲む・入浴する）・機能性インナー/水/睡眠/シャワーヘッド・紹介条件を整理。 |
| [meetings/1to1/1to1_takemura_yuji_onode.md](meetings/1to1/1to1_takemura_yuji_onode.md) | **竹村裕司（株式会社ONODE／コンビニプリント販売・チアプリント／DragonFly メンバー）**。第1回 **2026-06-26 JST 09:00–10:00**（`#88` guest）／第2回 **2026-07-23 JST 20:00–20:30** 緊急相談（`#128` member・manual）／第3回 **2026-10-02 JST 19:00–20:00**（`#167` manual・completed）。第3回は足場レンタルを当面エックスサーバー、決済はDGフィナンシャルテクノロジー軸。対象 [Cheer Print](https://www.cheer-print.com/)。**実行計画 SSOT:** [event_access_plan](proposals/takemura_cheer_print_event_access_plan.md)。外向け: [access_load_proposal](proposals/takemura_cheer_print_access_load_proposal.md)。 |
| [meetings/1to1/1to1_ohta_issei_finebubble.md](meetings/1to1/1to1_ohta_issei_finebubble.md) | **太田一誠（ファインバブル／BNI DragonFly）**。**第1回 2026-05-08 JST 11:00–12:00 実施済み**（Religo id TODO）。NCASプロフィールとZoom要約を統合し、ファインバブル代理店事業、取扱店年間20件・売上1,000万円目標、営業・SNSコンサル経験、次廣の業務改善・Webシステム開発紹介、工務店・建設業・中小企業経営者・士業への相互紹介方針、「雑につなぐ」合意、フィードバック、Action Items を整理。 |
| [meetings/1to1/1to1_matsuura_yugo.md](meetings/1to1/1to1_matsuura_yugo.md) | **松浦有吾（ごっち／非メンバー・守成クラブ静岡の知人／タレント→映像クリエイター→AR）**。**第1回 2026-11-05（木）JST 13:00–14:00 実施済み**（予定枠）。事前台本＋Zoom要約を校正した議事録。AIで作ったショート動画編集アプリ（月額1〜3万円・Stripe・Supabase・代理店20%）。求人テンプレート追加、セキュリティ確認、コンビニプリント（チアプリント）、古屋周治さんへの代理店打診。Religo は `members` 行なし（新規行は作っていない）。 |
| [meetings/1to1/1to1_kumagai_ryusho_lifinity.md](meetings/1to1/1to1_kumagai_ryusho_lifinity.md) | **熊谷龍笙（株式会社Lifinity／通信費削減・長期インターン/創業支援・DragonFlyビジター）**。**第1回 2026-06-17 JST 14:15〜実施済み**（終了時刻・Religo id TODO）。小中貴晃さん紹介。Zoom要約反映。携帯削減はフックで、本体は長期インターン・営業組織づくり・創業支援。新会社ファンダーズ構想、AI系企業への携帯削減訴求、本人入会よりスタッフ入会が自然というBNI判断、次廣の携帯プラン個別相談を整理。 |
| [meetings/1to1/1to1_kadomatsu_naoyuki_sics.md](meetings/1to1/1to1_kadomatsu_naoyuki_sics.md) | **門松直幸（株式会社サイクス／社外情シス担当／BNI EduTech）**。**第1回 2026-06-26 JST 17:00–18:00 実施済み**（Religo id TODO）。NCASプロフィールとZoom要約を統合し、同業者として競合ではなく協業パートナー関係を作る合意、門松さんの社外情シス・Web/アプリ/業務システム開発・EduTech立ち上げ状況、次廣のSE26年・AI駆動開発・価値ベース見積もり・Religo/BNI向け1to1/リファーラル支援システム、BNI向けクラウドサービス案、リージョンフォーラム対面、Action Items、お礼文案を整理。 |
| [meetings/1to1/1to1_fukushi_toshiaki_universe_products.md](meetings/1to1/1to1_fukushi_toshiaki_universe_products.md) | **福士利明（株式会社ユニバースプロダクツ／BNI DragonFly）**。**第1回 2026-06-19 JST 09:00〜実施済み**（終了時刻・Religo id TODO）。Zoom要約反映。BtoC国際物流・中国TikTokライブコマース、コンクリートリバイブ CTP2000（水性コンクリート含浸材・NETIS登録・公共/防水工事/食品工場等の用途）、次廣の業務改善システム構築、福士さん側の5社統合システム相談可能性、名古屋の防水工事業者への打診、資料・7分間ビデオ共有、名刺交換、次回121調整を整理。福士さんへのお礼文案あり。 |
| [meetings/1to1/1to1_hirano_masakuni_biken_tecno.md](meetings/1to1/1to1_hirano_masakuni_biken_tecno.md) | **平野眞邦（有限会社 美研テクノ／BNI クリエーションズ）**。平岡さん紹介・**第1回 2026-07-01 JST 15:00–16:00 実施済み**（6/19 からリスケ）。防水・塗装本業と環境部（害虫ブロック・節電ガラスコート・植物触媒等）、相互紹介合意、福士 CTP2000 施工連携の話題（**次廣からの福士紹介なし・既存接点**）、Pリンク・LINE日報事例共有。Religo `one_to_ones.id=83`。 |
| [meetings/1to1/1to1_yokoyama_taiki_aratas.md](meetings/1to1/1to1_yokoyama_taiki_aratas.md) | **横山大樹（株式会社ARATAS／資金調達に強い税理士事務所・DragonFly）**。第217回 2026-08-04 入会。**第1回 2026-06-19 JST 14:00〜実施済み**（`#81`）。**第2回 2026-10-21 JST 15:00–16:00 実施済み**（`#170` completed／Zoom 88589854655／相手行は visitor `members.id=166`）。紹介フレーズ3つ。大型補助金は外注、市区町村は本人。次回は次廣の事業説明。次廣は TimeRex を送る。お礼は未送信。**今井いずみおつなぎは横山OK（10/15）。投稿は未了。第2回の要約には無い。** メンバー行 `members.id=278`。 |
| [meetings/1to1/1to1_yokoyama_naomu_dashcamp.md](meetings/1to1/1to1_yokoyama_naomu_dashcamp.md) | **横山尚武（ダッシュキャンプ／事業のオンライン展開サポート・BNI DragonFly・スリーバイス）**。**第2回 2026-07-02 JST 10:30–11:30 実施済み**（Zoom要約校正反映）。ダッシュキャンプ一旦ステイ・小中ファシリ役割再整理・DX顧問/OJTモデル・期待値vs基準値・AI活用事例・BNI振り返り・占い鑑定・木村杏那住み分け・累積インサイト・リファーラル戦略。第1回は約3ヶ月前（日時 TODO）。`members.id=15`・`one_to_ones.id=106`。 |
| [meetings/1to1/1to1_umezawa_akihiro_sdgus.md](meetings/1to1/1to1_umezawa_akihiro_sdgus.md) | **梅澤朗広（SDGusサポーターズ／ゲームで学べる脱炭素経営・BNI DragonFly）**。**第1回 2026-07-02 JST 14:00–15:00 実施済み**（Zoom要約反映）。TGX・「知る・測る・減らす」ビジネスチーム・Religo全面協力・製造部品メーカー紹介合意・9/1 MPリリース・更新率46%課題。`members.id=28`・Religo `one_to_ones.id=92`。**第2回 2026-11-26 JST 14:01–14:59 実施済み**（Google Meet）— AXコミュニティは梅澤さん判断で見送り。定例会文字起こしから「つないでほしい方」の見える化を検討、T!GXオンライン版のシステム相談（規模感が出てから）、藤枝商工会議所へのつなぎ。第2回は `one_to_ones.id=218`（manual・Meet）に取込済み。 |
| [meetings/1to1/1to1_kato_ryuta_steakhouse.md](meetings/1to1/1to1_kato_ryuta_steakhouse.md) | **加藤隆太（事務屋／阿久津公一税理士事務所・BNIカテゴリー ステーキハウス）**。**第1回 2026-07-03 JST 09:00–10:00 実施済み**（Zoom詳細要約反映）。事務屋整頓→引き継ぎモデル・FC仕入れ（タミー食品/元気豚/魔王焼酎）・口コミSNS 2,000アカウント・BNI8年部活哲学・別名ビジター・富士宮質屋継承・DragonFly継続検討・次廣へCポイント/朝121助言。Religo `one_to_ones.id=104`。 |
| [meetings/1to1/1to1_nakamura_keigo_shakumoto.md](meetings/1to1/1to1_nakamura_keigo_shakumoto.md) | **中村啓吾（株式会社笏本縫製／SHAKUNONE・つやまスーツ・BNI DragonFly）**。**第1回 2026-05-21 実施済み**（正式時刻 TODO）。次廣事業・予約管理システム・料金パッケージ化・宮城氏（トレスステラ）紹介合意・中村氏新カテゴリー（コンサルではなく日本製ものづくりチーム形成）を整理。 |
| [meetings/1to1/1to1_tabuchi_kyohei_tabuchi_stone.md](meetings/1to1/1to1_tabuchi_kyohei_tabuchi_stone.md) | **田渕恭平（田渕石材株式会社／株式会社TABUCHI・BNI DragonFly）**。**第1回 2026-05-14 JST 17:00–18:00 実施済み**・**Religo `one_to_ones.id=82`**。**第2回 2026-07-18 JST 10:00開始 実施済み**（Religo `one_to_ones.id=118` completed。記録は 2026-11-06 に DB から議事録へ書き戻し）。事前回答：ChatGPT・PLAUD・Google各種・LINE・Messenger分散と横断検索、ドライブ（ローカル／共有／クラウド未確定）整理、Claude Code／Cursor期待。SNSには絞らない。庵治石・紹介方針も整理。 |
| [meetings/1to1/1to1_kuramoto_kenichi_webmaster.md](meetings/1to1/1to1_kuramoto_kenichi_webmaster.md) | **倉持 賢一（WEBマスター／中国向け物販支援）**。**第2回 2026-04-13 JST 11:00–12:00**・Zoom。ITウェブパワーチーム・坂木氏・双葉企画・エアコン案件等。**第1回** 2026-04-02 要約あり。 |
| [meetings/1to1/1to1_funatsu_mariko_aicare_lab.md](meetings/1to1/1to1_funatsu_mariko_aicare_lab.md) | **船津 麻理子（アイケアラボ／眼の整体）**。**第1回 2026-04-13 実施済み**・Zoom（既存記録 14:30–15:30、Zoom要約タイトル 15:37 のため正式時刻 TODO）。予防眼科・視力回復、藤本税理士/秋田財務コンサル紹介、関東圏眼科医紹介検討、FC本部システム化、1on1記録整理・顧客管理（DB `one_to_ones.id` 15）。 |
| [meetings/1to1/1to1_hatakeyama_noriyuki_wagashi_oem.md](meetings/1to1/1to1_hatakeyama_noriyuki_wagashi_oem.md) | **畠山 憲之（和スイーツOEM／BCP担当）**。**第1回 2026-04-13 JST 18:00–19:00**・Zoom。業務課題整理・再1on1合意（DB `one_to_ones.id` 16）。 |
| [meetings/1to1/1to1_fujii_eriko_hiraten.md](meetings/1to1/1to1_fujii_eriko_hiraten.md) | **藤井恵理子（HiraTen／播州織の日傘製造・BNI DragonFly）**。**第1回 2026-05-29 JST 15:00–16:00 実施済み**・**Religo `one_to_ones.id=37`**。キャッチ採用、Religo関心、シフト管理紹介合意、播州織・メンズ日傘・パリ出展・守成5月末退会。 |
| [meetings/1to1/1to1_endo_satomi_mirai_realestate.md](meetings/1to1/1to1_endo_satomi_mirai_realestate.md) | **遠藤聡美（株式会社みらい不動産／BNI SILVIS・11期1to1）**。**第1回 2026-06-04 JST 14:00–15:00 実施済み**（DragonFly×SILVIS）。`one_to_ones.id=72`・`members.id=164`・`workspaces` SILVIS id=11。トレーニング同組・業務改善関心。 |
| [meetings/1to1/1to1_fukuda_kohei_anfunini.md](meetings/1to1/1to1_fukuda_kohei_anfunini.md) | **福田航平（アンフィニ／オンライン家庭教師→塾向けオーダーメイドテキスト・神奈川）**。**越賀淑恵**紹介・**第208回（2026-05-19）DragonFlyビジター**。**第1回 2026-06-04 JST 09:00–10:00 実施済み**・**Religo `one_to_ones.id=42`**。相互紹介合意、スマホ最適化教材・AI（ChatGPT→Claude/Gemini）、子育て/受験・教育業界構造の意見交換。次回はネタあり次第。 |
| [meetings/1to1/1to1_kakiya_naoto_dock.md](meetings/1to1/1to1_kakiya_naoto_dock.md) | **垣谷直人（合同会社 dock.／SEOコンサルタント／BNI KerNel）**。**田村広大**紹介・**第1回 2026-06-04 JST 11:00–12:00 実施済み**（**Religo `one_to_ones.id=71`**）。NCAS反映。CRO/EFO・HP制作会社向けSEO顧問。予約管理×SEO/MEO協業、Contact Circle（広告代理店/HP制作/システム開発）。Zoom表記「柿谷」は誤変換。 |

#### 提案書・その他（docs/meetings/ 直下）

| ファイル | 説明 |
|----------|------|
| [2026-07-23_raikyo_business_hp_consultation.md](meetings/2026-07-23_raikyo_business_hp_consultation.md) | **株式会社雷強ビジネス／張強氏 顧客打合せ**（2026-07-23 10:24:42 JST・現地・PLAUD要約）。HP制作＋問い合わせ獲得。加工機／ロボットブース／HVLS優先。MVP・計測・信頼醸成・ToDo。米澤121（第2回）連携。 |
| [2026-06-11_katana_uchida_ishihara_zoom.md](meetings/2026-06-11_katana_uchida_ishihara_zoom.md) | **KATANA（刀）打田社長・石原氏・次廣 3名Zoom 議事録**（2026-06-11 11:00 JST〜、終了時刻 TODO）。打田康平氏（株式会社J.NOVA / KATANA）は**非BNI会員**。Zoom要約反映済み。経営統合システム「刀」の財務・会計、案件管理、勤怠/業務報告、人事評価、権限管理、AI伴走、社内チャットを整理。次廣の評価・UI/ゲーミフィケーション/疎結合化/データ移行/AI時代の評価制度への提言、BNI東京NEリージョン接続・個別1to1設定の合意を記録。 |
| [2025-03-12_kimura_system_concept_proposal.md](meetings/2025-03-12_kimura_system_concept_proposal.md) | 木村様向け提案書：業務整理と仕組みづくりの構想メモ（2025/3/12）。クライアント共有用。 |
| [2026-03-30_gunji_lstep_webhook_ai_proposal.md](meetings/2026-03-30_gunji_lstep_webhook_ai_proposal.md) | 軍司様向け提案書（2026/3/30）：Lステップ Webhook × AI チャットボット構築・協業（START / GROW / SHIFT プラン・展開）。クライアント／パートナー共有用。 |

### 提案（docs/proposals/）

クライアント／パートナー向けの **提案書・ブリーフ・PDF**。[`meetings/README.md`](meetings/README.md) と役割分担。

| ファイル | 説明 |
|----------|------|
| [proposals/README.md](proposals/README.md) | 本ディレクトリの用途（議事録・1to1 との分離）。 |
| [proposals/takemura_scaffold_rental_aws_hearing_estimate.md](proposals/takemura_scaffold_rental_aws_hearing_estimate.md) | **竹村裕司・足場レンタルAWS（新規）** ヒアリング＋概算（2026-08-25）。構築38万／AWS月3〜6万／保守は稼働維持のみ月1〜2万（システム対応なし）。 |
| [proposals/takemura_cheer_print_loadtest_report_20260808_genspark_slide_prompt.md](proposals/takemura_cheer_print_loadtest_report_20260808_genspark_slide_prompt.md) | **Cheer Print 負荷試験結果スライド用 Gensparkプロンプト**（2026-08-08）。非技術者＋技術者向け15枚。問題→対策→期限。元: [client報告](proposals/takemura_cheer_print_loadtest_report_20260808_client.md)。 |
| [proposals/takemura_cheer_print_loadtest_report_20260808_client.md](proposals/takemura_cheer_print_loadtest_report_20260808_client.md) | **Cheer Print 負荷試験結果・ご報告（非技術者向け）**（2026-08-08 22:39 JST）。総合**危険**（本サイト遅延）／静的入口は問題なし。優先対策・期限・制作会社ToDo。HTML: [同 client.html](proposals/takemura_cheer_print_loadtest_report_20260808_client.html)。 |
| [proposals/takemura_cheer_print_event_access_plan.md](proposals/takemura_cheer_print_event_access_plan.md) | **Cheer Print イベント時アクセス集中対策 — 目的・要件・実施計画（実行 SSOT）**（2026-08-07）。予算税別12万／約2週間／ぴえんシステム連携／FACT・ASSUMPTION・TO CONFIRM／Day1–14／**§H-0 試験項目・想定時間・日時許可どり文面**／Stage A–C。 |
| [proposals/takemura_cheer_print_loadtest_program_requirements.md](proposals/takemura_cheer_print_loadtest_program_requirements.md) | **Cheer Print 負荷試験プログラム要件**（2026-08-07）。k6／さくらのVPS／Stage A–C／静的とWP分離／**自動日本語報告書（FR-7）**。Phase 300。 |
| [proposals/takemura_cheer_print_access_load_proposal.md](proposals/takemura_cheer_print_access_load_proposal.md) | **Cheer Print アクセス集中対策・負荷試験のご提案（外向け提出用）**（竹村裕司・2026-07-23）。6章。まず構成確認→簡易診断3〜5万／負荷試験8〜15万／再試験3〜5万（税別）。実行時は [event_access_plan](proposals/takemura_cheer_print_event_access_plan.md) を優先。 |
| [proposals/takemura_asobisystem_wp_load_test_proposal.md](proposals/takemura_asobisystem_wp_load_test_proposal.md) | **Cheer Print 負荷対策・技術別紙**（詳細・社内用）。冒頭1分まとめ／章別読者ラベル付き。実行計画は [event_access_plan](proposals/takemura_cheer_print_event_access_plan.md)。 |
| [proposals/takemura_cheer_print_load_test_genspark_slide_prompt.md](proposals/takemura_cheer_print_load_test_genspark_slide_prompt.md) | **Cheer Print 外向け提案の Gensparkスライドプロンプト**（12枚前後）。段階見積・役割分担中心。元: [提出用ご提案](proposals/takemura_cheer_print_access_load_proposal.md)。 |
| [proposals/木村さん用/README.md](proposals/木村さん用/README.md) | **木村秀継（国宝社 / BPS木村）共有資料**。7月入口＋2026-08-27 予定表・依頼表＋**2026-10-10 開発会社 CSV 取込資料・生産依頼表 Excel テンプレート・判型リスト・一覧シート**＋**2026-10-26 専門家ヒアリングシート xlsx・現行 VB 受注入力画面スクショ（基本情報・詳細情報）**。注文書.pdf は画像のみ（テキスト層なし）→ OCR＋座標テンプレートで対応の判断。業務データ・公開禁止。 |
| [proposals/木村さん用/注文データ取込プログラム_要望事項イメージ図_20260929.pdf](proposals/木村さん用/注文データ取込プログラム_要望事項イメージ図_20260929.pdf) | **既存システム開発会社（VB側）の CSV 取込 範囲分け資料**。2026-09-29 打合せ。2026-10-10 受領。業務データ・公開禁止。 |
| [proposals/木村さん用/生産依頼表_Excelテンプレート_20261010.png](proposals/木村さん用/生産依頼表_Excelテンプレート_20261010.png) | **生産依頼表 Excel テンプレート**（発注者がメール添付で送るもの）。2026-10-10 受領。業務データ・公開禁止。 |
| [proposals/木村さん用/判型リスト_20261010.png](proposals/木村さん用/判型リスト_20261010.png) | **判型リスト 25種**。2026-10-10 受領。業務データ・公開禁止。 |
| [proposals/木村さん用/生産依頼表_一覧シート_20261010.png](proposals/木村さん用/生産依頼表_一覧シート_20261010.png) | **生産依頼表 一覧シート**。2026-10-10 受領。業務データ・公開禁止。 |
| [proposals/木村さん用/助成金専門家_開発会社を確認するときの観点_花村_20261013_v1.pdf](proposals/木村さん用/助成金専門家_開発会社を確認するときの観点_花村_20261013_v1.pdf) | **助成金 専門家派遣（花村幸一氏）「開発会社を確認するときの観点」v1（25観点）**。2026-10-14 受領。公開禁止。 |
| [proposals/kimura_kokuhosha_subsidy_consultant_checklist_response_20261014.md](proposals/kimura_kokuhosha_subsidy_consultant_checklist_response_20261014.md) | **木村秀継（国宝社）助成金専門家チェックリスト25観点への回答案・打合せ準備**。論点 A〜G、§4-0 予定表への AI 組み込み案（ルール＋AI＋人）、No.1〜25 回答案と要判断、v3 反映リスト、木村さんへの返信文案と候補日。2026-10-14 18:05 JST（18:11 AI 方針で改訂）。 |
| [proposals/kimura_kokuhosha_v3_change_memo_ai_20261014.md](proposals/kimura_kokuhosha_v3_change_memo_ai_20261014.md) | **木村秀継（国宝社）v3 からの変更点メモ（予定表への AI 組み込み）**。木村さん・花村氏向け A4 1枚。外部向け HTML／PDF 同名。2026-10-14 18:21 JST。 |
| [proposals/kimura_kokuhosha_checklist_answers_20261014.html](proposals/kimura_kokuhosha_checklist_answers_20261014.html) | **木村秀継（国宝社）「開発会社を確認するときの観点」25項目への回答一覧（外部向け A4 3枚・PDF 同名）**。回答案から内部メモを除いた提出版。2026-10-14 18:28 JST。**20261026 版に更新済み（履歴）**。 |
| [proposals/木村さん用/助成金専門家_提案書ヒアリングシート_花村_20261013_v1.xlsx](proposals/木村さん用/助成金専門家_提案書ヒアリングシート_花村_20261013_v1.xlsx) | **助成金 専門家（花村氏）「提案書ヒアリングシート」v1 元 xlsx**。シート1 前回伺った内容（1-1〜11-1）＋シート2 25観点。2026-10-26 写し。公開禁止。 |
| [proposals/kimura_kokuhosha_hearing_sheet_answers_20261026.md](proposals/kimura_kokuhosha_hearing_sheet_answers_20261026.md) | **木村秀継（国宝社）専門家ヒアリングシート（シート1・シート2）への tugilo 回答案（v4 整合）**。各回答に v4 資料の参照章、決めていないと明記したもの一覧。回答 xlsx 写し: [kimura_kokuhosha_hearing_sheet_tugilo_answers_20261026.xlsx](proposals/kimura_kokuhosha_hearing_sheet_tugilo_answers_20261026.xlsx)。2026-10-26 作成。 |
| [proposals/kimura_kokuhosha_checklist_answers_20261026.html](proposals/kimura_kokuhosha_checklist_answers_20261026.html) | **木村秀継（国宝社）25項目回答一覧 2026-10-26 版（外部向け A4 4枚・PDF 同名）**。v4 資料に基づき 10/14 版を更新。該当資料の章列つき。実装済み・検証済みと誤読されない注記。2026-10-26 作成。 |
| [proposals/木村さん用/生産依頼表_画面.jpg](proposals/木村さん用/生産依頼表_画面.jpg) | **生産依頼表**（1案件）。2026-08-27 受領。業務データ・公開禁止。 |
| [proposals/木村さん用/製本作業予定表_20260907-0911_手書き.jpg](proposals/木村さん用/製本作業予定表_20260907-0911_手書き.jpg) | **製本作業予定表**（週次印刷＋手書き）。対象 2026-09-07〜11。2026-08-27 受領。業務データ・公開禁止。 |
| [proposals/木村さん用/PDF注文書入力支援システム_ご提案_20260705122750.pdf](proposals/木村さん用/PDF注文書入力支援システム_ご提案_20260705122750.pdf) | **木村秀継（国宝社）向け PDF注文書入力支援 提案スライド（Genspark生成・16枚）**。121合意（社内Web・GWS不採用）、ROI人件費試算、概算パッケージ A〜C。2026-07-05 12:27 出力。 |
| [proposals/kimura_anna_construction_proposal_20261004.md](proposals/kimura_anna_construction_proposal_20261004.md) | **木村杏那案件 建設業向け ご提案（2026-10-04・経営者判断用）**。目的は日報の本人入力・給与集計・今日/今週/今月の予定・書類が揃った人だけ入場。推奨は開発費304万円（要件定義・設計50万円＋土台100万円＋日報・給与・予定）。300万円を4万円超える。LINE級と通知＋WebViewは各300万円で予算外。ROIは転記時間の仮計算。市場・サクミル・受託会社・過去案件との費用感比較、相見積もりで揃える8点、金額以外のtugiloの違いを §6 に収録。第4回合意のマスト／あったらいいな区分を §3 に明記（マストで後回しは現場共有のみ）。 |
| [proposals/kimura_anna_construction_proposal_slides_20261004.html](proposals/kimura_anna_construction_proposal_slides_20261004.html) ／ [PDF](proposals/kimura_anna_construction_proposal_slides_20261004.pdf) | **木村杏那さん向け プレゼン用スライド（HTML・21枚・1280×720・2026-10-04）**。提案書の内容を、目的→困りごと→マスト／あったらいいな→変化→画面イメージ3枚（職人スマホ: 日報・予定/工事情報、事務所PC: 給与集計・利用者登録。CSS で描いた試作前のラフ。PNG 版は `proposals/images/kimura_anna_mock_*_20261004.png`）→金額→現場共有の三択→費用の置き方と相場→「30%の手数料」の定義→他の選び方→金額以外の違い→ROI→アプリ化→おすすめ→決めていただくこと、の順で構成。ブラウザの印刷で PDF 化（PDF は Chrome headless で生成済み）。 |
| [proposals/kimura_anna_construction_app_estimate_20261004.md](proposals/kimura_anna_construction_app_estimate_20261004.md) | **木村杏那案件 建設業向けシステム 概算（機能選択・税別・2026-10-04）**。作る前に要件定義・設計50万円。土台100万円。例2（日報・給与・予定）304万円。通知＋WebViewとLINE級は各300万円で別枠。30%手数料は未適用。 |
| [proposals/kimura_kokuhosha_pdf_order_input_proposal.md](proposals/kimura_kokuhosha_pdf_order_input_proposal.md) | **木村秀継（国宝社）向け PDF注文書入力支援 提案書。** §1–15 は7月入口。**§16** に第3回追加（予定組み・PostgreSQL・Docker／専用PC・助成金計画）。画面モックは未作成。 |
| [proposals/kimura_kokuhosha_pdf_order_input_genspark_slide_prompt.md](proposals/kimura_kokuhosha_pdf_order_input_genspark_slide_prompt.md) | **Genspark用スライド生成プロンプト**。国宝社 PDF入力支援提案書を、木村さん向け14〜16枚の経営者・現場向けスライドに変換。121合意（社内Web・GWS不採用）・ROI試算を反映。出力: [提案スライド PDF](proposals/木村さん用/PDF注文書入力支援システム_ご提案_20260705122750.pdf)。 |
| [proposals/kimura_kokuhosha_pdf_order_input_estimate.md](proposals/kimura_kokuhosha_pdf_order_input_estimate.md) | **木村秀継（国宝社）向け PDF注文書入力支援 概算見積（案・税別・7月入口のみ）**。A〜C（50万〜230万）＋**サーバー構築 30〜38万**。B+箱で約210〜220万。予定組みは未算入。**v3 で組み直し済み。** |
| [proposals/kimura_kokuhosha_proposal_v5_20261026.md](proposals/kimura_kokuhosha_proposal_v5_20261026.md) | **木村秀継（国宝社）改訂提案書 v5（2026-10-26 13:50 JST・提出版候補・送付前）**。v4（AI 必須案）は未提出の社内検討版とし、第4回・第5回を通した内容で v3 を全面改訂。AI なし。OCR＋座標テンプレート、複数ページ分割、再発行差分、製本日入力、VB 項目対応、まとめ製本・週／月切替、人の判断の言語化 → 条件管理画面、助成金起点の日程 2 案、ROI 実測ベース、v3→v5 差分、確認事項 8 件。 |
| [proposals/kimura_kokuhosha_estimate_v5_20261026.md](proposals/kimura_kokuhosha_estimate_v5_20261026.md) | **木村秀継（国宝社）正式見積書 v5（案・2026-10-26 13:50 JST・次廣確定前）**。作業項目ごとの定額（数量 1 式・工数を根拠にしない）。必須 **¥2,835,000**（税込 ¥3,118,500）、M0〜M7・S の作業行と設計書対応章、区分別割合、含む／含まない、任意 O1〜O6、v3 比 +¥185,000 の理由、納品物、支払 30/40/30、条件案（瑕疵 6 か月・権利）、次廣確定事項。 |
| [proposals/kimura_kokuhosha_proposal_v5_slides_20261026.html](proposals/kimura_kokuhosha_proposal_v5_slides_20261026.html) | **木村秀継（国宝社）提案書 v5 HTML スライド 13 枚／[PDF](proposals/kimura_kokuhosha_proposal_v5_slides_20261026.pdf)**（2026-10-26 16:05 JST）。v4 スライドの体裁で v5 md の内容。OCR＋テンプレート、入力項目、予定表（週月・まとめ製本）、条件化、進め方 A/B、¥2,835,000・ROI、助成金、差分、確認事項。送付前。 |
| [proposals/kimura_kokuhosha_estimate_v5_slides_20261026.html](proposals/kimura_kokuhosha_estimate_v5_slides_20261026.html) | **木村秀継（国宝社）見積書 v5 HTML スライド 8 枚／[PDF](proposals/kimura_kokuhosha_estimate_v5_slides_20261026.pdf)**（2026-10-26 16:05 JST）。金額・前提、内訳 2 枚、含む・含まない、任意と v3 差分、納品物・支払・条件、ROI・助成金。「案・送付前」。 |
| [proposals/kimura_kokuhosha_estimate_v5_20261026.html](proposals/kimura_kokuhosha_estimate_v5_20261026.html) | **木村秀継（国宝社）御見積書 v5（案）A4 HTML／[PDF](proposals/kimura_kokuhosha_estimate_v5_20261026.pdf)（3 枚）**。見積書体裁（宛先・税込 ¥3,118,500・内訳 M0-1〜S-2 作業項目ごとの定額・含む／含まない・条件案）。先頭に「案・社内確認用・送付不可」枠。次廣確定後に枠を外して発行。 |
| [proposals/kimura_kokuhosha_proposal_v4_20261026.md](proposals/kimura_kokuhosha_proposal_v4_20261026.md) | **木村秀継（国宝社）改訂提案書 v4（2026-10-26）・AI を入れる場合の参考案**（第5回 2026-10-26 で「今回は AI は不要」と決定。正式見積は v3 必須 ¥2,650,000＋第5回新要件が基準。各 v4 文書に追記済み）。木村さんの AI 意向（10/14）と専門家ヒアリングシート（10/13）を反映。予定表の自動配置を「ルール＋AI＋人」の三層・AI 連携を必須、受領 PDF が画像のみである点の最優先確認、AI に渡す情報と守り方、運営保守体制（特定個人に依存しない）、専門家資料との認識合わせ表、確認事項 13 件。 |
| [proposals/kimura_kokuhosha_proposal_v4_slides_20261026.html](proposals/kimura_kokuhosha_proposal_v4_slides_20261026.html) | **木村秀継（国宝社）改訂提案書 v4 HTML スライド（13枚・PDF 同名 960×540pt）**。v3 スライド（11枚）を v4 内容に更新: AI 三層と渡す情報、発注時期起点の進め方と助成金（要領 2026-10-26 確認）、体制・専門家資料との認識合わせ、必須 ¥2,900,000、差分表、確認事項。2026-10-26 10:51 JST。送付は未。 |
| [proposals/kimura_kokuhosha_estimate_v4_20261026.md](proposals/kimura_kokuhosha_estimate_v4_20261026.md) | **木村秀継（国宝社）機能別見積 v4（税別・概算）**。必須 M0〜M7＋**M6A AI 連携 ¥250,000（旧 O4 移動）**＋サーバー＝**¥2,900,000**（設計 20／開発 215／検証・導入 25／サーバー 30 万円）。任意 O1〜O6（O3 再定義）¥1,100,000〜¥1,160,000、全部 ¥4,000,000〜¥4,060,000（v3 と不変）。M6A 作業内訳 A-1〜A-8、二重計上確認、tugilo 既存 AI 基盤の再利用、価格判断 案A/B/C、API 利用料は未確定、ROI。 |
| [proposals/kimura_kokuhosha_system_architecture_v4_20261026.md](proposals/kimura_kokuhosha_system_architecture_v4_20261026.md) | **木村秀継（国宝社）システム構成図 v4**。AI 連携経路（ルール層・ガード・AI API）、外向き HTTPS 1 宛先、鍵設定、AI 連携シーケンス。Mermaid。 |
| [proposals/kimura_kokuhosha_basic_design_v4_20261026.md](proposals/kimura_kokuhosha_basic_design_v4_20261026.md) | **木村秀継（国宝社）基本設計書 v4**。F-15 必須化・F-17〜F-20、AI 関連テーブル（entity_aliases／instructions／prompt_versions／ai_send_logs）、三層構成、**AI 送信セキュリティ設計方針 §7A（OpenAI 公式条件 2026-10-26 確認、学習不使用≠保存なし）**、納品物一覧、継続体制、未確定事項。 |
| [proposals/kimura_kokuhosha_specification_v4_20261026.md](proposals/kimura_kokuhosha_specification_v4_20261026.md) | **木村秀継（国宝社）仕様書 v4**。PDF 解析方式の前提（テキスト層／画像）、三層処理、言葉での指示の定型範囲①〜⑥・曖昧時確認、AI 入出力の送る／送らない、AI 設定・プロンプト版・鍵・送信ログ管理、例外、検収案 (a)〜(e)。 |
| [proposals/kimura_kokuhosha_schedule_v4_20261026.md](proposals/kimura_kokuhosha_schedule_v4_20261026.md) | **木村秀継（国宝社）スケジュール表 v4**。「10月契約・11/2 着手」は過去計画で未実施。発注可能時期起点の 3 シナリオ（11/16 週／11/30 週／12/14 週以降）、範囲調整案 A〜F、固定点 検収 2/19・運用 2/22・支払 2/26。 |
| [proposals/kimura_kokuhosha_proposal_v3_20261010.md](proposals/kimura_kokuhosha_proposal_v3_20261010.md) | **木村秀継（国宝社）改訂提案書 v3（第4回121 2026-10-05 反映）・履歴版（v4 に更新済み）**。2機能（注文入力・製本作業予定表）、**補助DB→CSV→開発会社の取込プログラム→Oracle**、ルールベース自動配置、Excel 生産依頼表は手動入力から、予定表の印刷・CSV 出力は作らない、10〜12月開発・1月並行テスト・2月検収。7月・8月との差分表。2026-10-10 作成。 |
| [proposals/kimura_kokuhosha_estimate_v3_20261010.md](proposals/kimura_kokuhosha_estimate_v3_20261010.md) | **木村秀継（国宝社）機能別見積 v3（税別・案）・履歴版（v4 に更新済み）**。必須 M0〜M7 アプリ ¥2,350,000＋サーバー ¥300,000＝**¥2,650,000**。あれば便利 O1〜O6（Excel 読込・メール取込・自動配置 v2・AI API・PDF 追加・2台構成）。組み合わせ例、保守、ROI 試算（1日3.5時間・削減率 50/70/85%）、支払案。2026-10-10 作成。 |
| [proposals/kimura_kokuhosha_system_architecture_20261010.md](proposals/kimura_kokuhosha_system_architecture_20261010.md) | **木村秀継（国宝社）システム構成図 v3・履歴版**。データの流れ、CSV 連携シーケンス、置き場所 案A（Hyper-V Ubuntu）／案B（専用PC）、アプリの層、開発会社との境界。Mermaid。2026-10-10 作成。 |
| [proposals/kimura_kokuhosha_basic_design_20261010.md](proposals/kimura_kokuhosha_basic_design_20261010.md) | **木村秀継（国宝社）基本設計書 v3・履歴版**。機能一覧 F-01〜16、画面一覧 S-01〜09、補助DB 主要テーブル、draft 状態遷移、CSV 連携方式と開発会社確認事項への案（結果ファイル・INSERT のみ）、自動配置 v1、権限、非機能、確認事項と期限。2026-10-10 作成。 |
| [proposals/kimura_kokuhosha_specification_20261010.md](proposals/kimura_kokuhosha_specification_20261010.md) | **木村秀継（国宝社）仕様書 v3・履歴版**。注文入力の項目20・ボタン・状態、生産依頼表 手動入力、CSV 出力・再出力・結果反映、CSV レイアウトたたき台 21列、予定表の操作、自動配置ルール v1（6ルール）、判型 25種・作業場所・優先度マスタ、エラー。2026-10-10 作成。 |
| [proposals/kimura_kokuhosha_proposal_v3_slides_20261011.html](proposals/kimura_kokuhosha_proposal_v3_slides_20261011.html) | **木村秀継（国宝社）改訂提案書 v3 HTML スライド（11枚）・履歴版（v4 スライドに更新済み）**。md 版と同内容。1280×720、ブラウザ印刷で PDF 化。上部リンクで6デッキ相互移動。2026-10-11 作成。 |
| [proposals/kimura_kokuhosha_estimate_v3_slides_20261011.html](proposals/kimura_kokuhosha_estimate_v3_slides_20261011.html) | **木村秀継（国宝社）機能別見積 v3 HTML スライド（8枚）**。必須 ¥2,650,000／あれば便利／組み合わせ例／保守／ROI／助成金・支払い。2026-10-11 作成。 |
| [proposals/kimura_kokuhosha_system_architecture_slides_20261011.html](proposals/kimura_kokuhosha_system_architecture_slides_20261011.html) | **木村秀継（国宝社）システム構成図 HTML スライド（7枚）**。全体像・CSV 連携手順・置き場所 案A／B・アプリの層・開発会社との境界を CSS 図で。2026-10-11 作成。 |
| [proposals/kimura_kokuhosha_basic_design_slides_20261011.html](proposals/kimura_kokuhosha_basic_design_slides_20261011.html) | **木村秀継（国宝社）基本設計書 HTML スライド（10枚）**。原則6・機能 F-01〜16・画面 S-01〜09・テーブル・状態遷移・CSV 方式・確認事項への案・自動配置 v1・権限・非機能。2026-10-11 作成。 |
| [proposals/kimura_kokuhosha_specification_slides_20261011.html](proposals/kimura_kokuhosha_specification_slides_20261011.html) | **木村秀継（国宝社）仕様書 HTML スライド（11枚）**。S-02／S-03 ワイヤー・20項目・ボタン・手動入力・CSV 出力・レイアウト21列・予定表操作・自動配置6ルール・判型25種。2026-10-11 作成。 |
| [proposals/kimura_kokuhosha_schedule_slides_20261011.html](proposals/kimura_kokuhosha_schedule_slides_20261011.html) | **木村秀継（国宝社）スケジュール表 HTML スライド（8枚）**。CSS Gantt（2026-10-12〜2027-02-28）・月別週表・マイルストーン・遅れ要因・会議体。2026-10-11 作成。 |
| [proposals/kimura_kokuhosha_proposal_v3_slides_20261011.pdf](proposals/kimura_kokuhosha_proposal_v3_slides_20261011.pdf) ほか5本 | **木村秀継（国宝社）提出用 PDF 6本**（提案書11・見積8・構成図7・基本設計10・仕様11・スケジュール8ページ）。HTML スライドを Chrome headless で出力。2026-10-12 01:19 JST。送付は未。 |
| [proposals/kimura_kokuhosha_schedule_20261010.md](proposals/kimura_kokuhosha_schedule_20261010.md) | **木村秀継（国宝社）スケジュール表 v3・履歴版**。2026-10-12〜2027-02-28 の週別（tugilo／国宝社／開発会社）、Gantt、マイルストーン（10/30 CSV レイアウト・12/25 取込口・12/28 テスト準備・1/5 並行テスト・2/19 検収・2/22 運用開始）、遅れ要因、会議体。2026-10-10 作成。 |
| [proposals/sonae_bcp_proposal_iida_kaori.md](proposals/sonae_bcp_proposal_iida_kaori.md) | **SONAE 飯田香さん向け提案書**。DragonFly BCP担当・役員向けに、BCP担当の人力依存、半期交代による属人化、SONAEを「人を支える運営の土台」とする思想、DragonFlyをモデルチャプターにしたPoC開発、気象庁連携、LINE通知、訓練、回答集計、チャプターごとの独立性を整理。根拠: [`SSOT/SONAE_REQUIREMENTS.md`](SSOT/SONAE_REQUIREMENTS.md)。 |
| [proposals/sonae_bcp_proposal_iida_kaori_genspark_slide_prompt.md](proposals/sonae_bcp_proposal_iida_kaori_genspark_slide_prompt.md) | **SONAE 飯田香さん向け Gensparkスライド生成プロンプト**。最新提案書をもとに、属人化から仕組み化、人に頼る運営から人を支える運営への転換、PoC開発を伝えるPowerPoint向けスライド構成・デザイン・禁止事項を整理。 |
| [proposals/sonae_proposal.pdf](proposals/sonae_proposal.pdf) | **SONAE 最新PDF提案書（PoC版）**。飯田香さん・DragonFly BCP担当向けの16枚スライド版。DragonFlyをモデルチャプターにしたPoCとして、人力依存から人を支える運営への転換、LINE回答、気象庁情報による自動発報、PoCで作る範囲、開発費・利用料請求なしを視覚化。 |
| [proposals/sonae_proposal3.pdf](proposals/sonae_proposal3.pdf) | **SONAE 旧PDF提案書（v3）**。飯田香さん・DragonFly BCP担当向けの16枚スライド版。PoC版作成前の参考資料。 |
| [proposals/myria_mu_exterior_referral_system_initial_proposal.md](proposals/myria_mu_exterior_referral_system_initial_proposal.md) | **Myria-mu 外構紹介管理システム 初期導入版提案書（提出用）**。YUINIWA（ユイニワ）向け。西浦さんの初期相談に合わせ、160〜180万円程度の初期導入プランを本命として提示。Myria-mu担当者・施工店・インフルエンサーの3者が利用するWebシステムで、顧客は問い合わせフォーム/アンケートフォームのみ利用する構成を明記。 |
| [proposals/myria_mu_initial_proposal_genspark_slide_prompt.md](proposals/myria_mu_initial_proposal_genspark_slide_prompt.md) | **Myria-mu 初期導入版提案書 Gensparkスライド生成プロンプト**。YUINIWA（ユイニワ）の提出用初期導入版提案書を元に、西浦さん向けの8〜10枚程度の分かりやすいスライドをGensparkで生成するためのプロンプト。160〜180万円程度の初期導入、対象利用者、含める範囲/含めない範囲、将来拡張を控えめに伝える構成。 |
| [../www/public/mock/yuiniwa-proposal-mock.html](../www/public/mock/yuiniwa-proposal-mock.html) | **YUINIWA 外構紹介管理システム クリッカブルモック（商談用）**。初期導入版提案書を元にした単一HTMLモック。タブで Myria-mu管理画面 / 案件詳細 / 施工店ポータル / インフルエンサーマイページ を切替。実体: `www/public/mock/yuiniwa-proposal-mock.html`。ローカル確認: http://localhost:86/mock/yuiniwa-proposal-mock.html 。 |
| [proposals/myria_mu_exterior_referral_system_proposal.md](proposals/myria_mu_exterior_referral_system_proposal.md) | **Myria-mu 外構紹介プラットフォーム構築提案（内部資料・将来構想版）**。要件定義書を根拠に、インフルエンサー・顧客・施工店パートナー・顧客満足・施工事例・データ活用が循環する紹介ネットワークとして整理。商談で相手が将来構想に乗ってきた場合のバックポケット資料。 |
| [proposals/printing_business_improvement_overview.md](proposals/printing_business_improvement_overview.md) | **印刷業向け 業務改善・システム化整理資料**（芳賀さん共有・非技術者向け）。要件と提案書の中間、補助金説明にも流用可。根拠: `requirements/printing_order_management_system_requirements_final.md` 等。 |
| [proposals/printing_business_improvement_estimate.md](proposals/printing_business_improvement_estimate.md) | **印刷業向け 業務改善システム 概算見積（案・税別）**。クライアント＝**ワーカーブロス・粕谷竜**。2026-09-28 第2回打合せで**受注**（基本＋ヤマト送り状CSV）。正式見積作成中。overview / PDF スライドと対。 |
| [proposals/printing_worker_bros_excel_function_inventory_20260927.md](proposals/printing_worker_bros_excel_function_inventory_20260927.md) | **ワーカーブロス 既存Excelツール 機能棚卸し**（VBA・数式・マスタ解析）。加工料金は料金表で自動計算済み、粗利ルールとB1埋め込み、月次請求・売上台帳のファイル名／セル番地依存、ボディーマスタの表記ゆれ、新システムへの引き継ぎ方針、確認事項、ChatGPT解析との照合（注文書なし・対象月で絞り込まない・VBA stomping警告）。 |
| [proposals/worker_bros_system_flow_mock_20260928.html](proposals/worker_bros_system_flow_mock_20260928.html) | **ワーカーブロス 受注・見積・請求システム 画面イメージ**（第2回打合せ用 HTML の動くデモ）。公開URL: [https://tugilo.com/mock/wb/](https://tugilo.com/mock/wb/)（noindex・閲覧パスワード demo1234 の入力画面あり）。ログイン → マイページ（やること・進み具合・見積のWeb承認）→ **いつもの注文フォーム（現行 order.php の全項目・挙動を再現：入稿データ、商品表は現行と同じ列構成＋品番検索、加工方法別のプリントカラー/刺繍カラー/白引き列、色見本57色/53色、インクの種類、持ち込み注意書き、直接入力商品、ネーム加工6種、出荷人、注意事項同意、不備一覧）**／4ステップ注文（複数商品・複数カラー×サイズ別枚数・プリントごとの対象商品・商品ごとの別デザイン・画像添付・再注文）→ 受注一覧（検索）→ 見積作成（現行料金表で自動計算）→ 帳票4種の送付・印刷と状態進行 → 月次締め一括請求・売上台帳CSV が一連で動く。各画面に「今／これから」。 |
| [proposals/printing_worker_bros_meeting2_prep_20260928.md](proposals/printing_worker_bros_meeting2_prep_20260928.md) | **ワーカーブロス（粕谷さん）第2回打合せ 事前アクション**（2026-09-28 18:30）。到達点、明日までのタスク、機能メニュー確定案（基本約156万＋オプションA〜E、おすすめ構成 約164〜169万、旧概算との差 +36万）、望月・芳賀・LINE送信文案、当日進行。 |
| [proposals/printing_worker_bros_meeting3_minutes_20261022.md](proposals/printing_worker_bros_meeting3_minutes_20261022.md) | **ワーカーブロス（粕谷さん）第3回打合せ 議事録**（2026-10-22 18:00〜19:00 Zoom）。再提出デモへの改修点を合意（アイコン化・画像追加ボタン・おまかせ同列・進捗表示削除・項目再編⑦⑧⑨・加工方法ごとの出し分け・注意事項同意ポップアップ・持ち込み注意書き・ネーム加工オプション・ヘッダー継承）。自由度維持（必須強制なし・ブロックなし）、マスタ外は「その他」。概算は約159〜161万円（税別）のまま変更なし（税込で約180万円の感覚を粕谷さんが確認）。アクション・保留事項。 |
| [proposals/printing_worker_bros_form_fit_gap_20261022.md](proposals/printing_worker_bros_form_fit_gap_20261022.md) | **現行注文フォーム × モック Fit & Gap**（2026-10-22）。workerbros.jp/order.php を実操作で確認した挙動（新規で入稿データ表示、シルク→インクの種類、刺繍→刺繍カラー列、持ち込み→納入予定日、ネーム加工6種など）と、モック「いつもの注文フォーム」を29項目で比較。基本方針「現行フォームの仕様に沿う」（現行の項目は残し、変更は10/22合意分のみ）。修正版デモの作業リストと粕谷さんへの確認事項3件。 |
| [proposals/printing_worker_bros_line_demo_rev_20261024.md](proposals/printing_worker_bros_line_demo_rev_20261024.md) | **粕谷さんへの LINE 文案（修正版デモ案内）**（2026-10-24 10:05 JST）。10/21 デモからの変更点7つ・未反映（アイコン・ヘッダー・文面）・確認3点（新規アイコン文言／⑦⑧⑨の並び／下部の不要項目）。コピー用本文つき。 |
| [proposals/printing_worker_bros_meeting3_script_20261022.md](proposals/printing_worker_bros_meeting3_script_20261022.md) | ワーカーブロス 第3回打合せ 進行原稿（2026-10-22）。粕谷さんのLINE返信を受けた聞き取り中心の構成。 |
| [proposals/printing_worker_bros_existing_form_policy_20261021.md](proposals/printing_worker_bros_existing_form_policy_20261021.md) | **ワーカーブロス 注文フォーム「既存のお客様向けに今の形を残す」要望の整理**（2026-10-21）。9/7「廃止」→9/28「レイアウトをできるだけ残す」の経緯、現行 order.php の項目14と並び、解釈A（並行運用）／B（新システム内に既存準拠の1枚フォーム・推奨）／C（2モード）、費用への影響、粕谷さんへの確認6点。 |
| [proposals/printing_worker_bros_meeting2_minutes_20260928.md](proposals/printing_worker_bros_meeting2_minutes_20260928.md) | **ワーカーブロス（粕谷さん）第2回打合せ 議事録**（2026-09-28 18:30〜19:30）。**受注**。課題再確認、画面イメージへの要望（加工情報を先に・注文／見積依頼の選択・複数商品追加UI・既存フォーム準拠の別案）、代理注文、オプション選定（基本＋Cのみ採用）、助成金（業務改善助成金は今年度対象外見込み／働き方改革推進支援助成金を検討）、受注時の注意、アクション。 |
| [proposals/printing_worker_bros_meeting2_script_20260928.md](proposals/printing_worker_bros_meeting2_script_20260928.md) | **ワーカーブロス様 第2回打合せ 進行原稿**（2026-09-28 18:30・60分）。スライド別の話す内容、デモ操作手順（お客様側・社内側）、費用と旧概算との差の説明、想定される反応と返し方、助成金の伝え方、締め、当日メモ欄。 |
| [proposals/printing_worker_bros_proposal_20260928.md](proposals/printing_worker_bros_proposal_20260928.md) | **ワーカーブロス様 受注・見積・請求システム ご提案（お客様提示用・第2回打合せ）**。内部情報を除いた最新版。前回のお困りごと・合意、Excel確認結果、いま→これから、デモURL、機能メニュー（基本約156万＋オプションA〜E・組み合わせ例）、旧概算との差、助成金論点、スケジュール、当日の相談事項。 |
| [proposals/printing_worker_bros_genspark_prompt_20260928.md](proposals/printing_worker_bros_genspark_prompt_20260928.md) | **Genspark用スライド生成プロンプト（ワーカーブロス様 第2回）**。お客様提示用提案資料を16枚のスライドにするための貼り付け用プロンプト（数字固定・断定禁止ルール・デザイン指定）と生成後チェックリスト。 |
| [proposals/printing_worker_bros_hearing_20260907.md](proposals/printing_worker_bros_hearing_20260907.md) | **ワーカーブロス（粕谷さん）初回ヒアリング議事録**（2026-09-07 18:30 Zoom）。業務課題・ログイン付きWeb合意・スコープ内外・Excel共有・次アクション。 |
| [proposals/2026-04-14_sato_brightlink_listing_pipeline_proposal_brief.md](proposals/2026-04-14_sato_brightlink_listing_pipeline_proposal_brief.md) | **佐藤拓斗（BrightLink）向け・提案書素案用ブリーフ。** テレアポ用リスティング自動化の目的・手段・効果・リスク・未確認事項。根拠: `meetings/1to1/1to1_sato_takuto_brightlink.md`。 |
| [proposals/ilc_monthly_report_automation_proposal_imanishi.md](proposals/ilc_monthly_report_automation_proposal_imanishi.md) | **AiLC 月次集計表作成 自動化提案メモ**。今西さん向け。検証結果（51 TSV・76,628行）、削減効果、AI駆動Web MVP、概算費用、ROI、返信案を整理。根拠: `consultations/ILC/consultation_imanishi_monthly_report_automation.md`。 |
| [proposals/ilc_monthly_report_automation_genspark_slide_prompt.md](proposals/ilc_monthly_report_automation_genspark_slide_prompt.md) | **Genspark用スライド生成プロンプト**。AiLC 月次集計表作成 自動化提案メモを、経営者向け10〜12枚の提案スライドに変換するためのプロンプト。 |
| [proposals/l_step_webhook_ai_chatbot_proposal_20260331025854.pdf](proposals/l_step_webhook_ai_chatbot_proposal_20260331025854.pdf) | Lステップ × AI チャットボット関連 PDF（既存）。 |

### メンバー相談（docs/consultations/）

メンバーから受けた細かい相談事を、調査・検討・次アクションに整理するための中間置き場。1to1 の関係履歴や共有用提案書とは分離する。

| ファイル | 説明 |
|----------|------|
| [consultations/README.md](consultations/README.md) | **メンバー相談メモの運用ルール**。置くもの・置かないもの、命名規約、推奨フォーマット、1to1 / proposals / SSOT との役割分担を定義。 |
| [consultations/ILC/README.md](consultations/ILC/README.md) | **AiLC 相談データ**。今西さんからの加盟店向け月次集計表作成簡略化相談に関するデータ置き場。 |
| [consultations/ILC/consultation_imanishi_monthly_report_automation.md](consultations/ILC/consultation_imanishi_monthly_report_automation.md) | **今西さん AiLC 月次集計表作成簡略化相談**。TSV・Excel・手順 PDF の初期検証、自動化可能性、対応案、追加確認事項を整理。 |

### ワークショップ（docs/workshop/）

| ファイル | 説明 |
|----------|------|
| [workshop/README.md](workshop/README.md) | 本ディレクトリの用途（研修・WS向けメモ。SSOT とは分離）。 |
| [workshop/BNI_VisitorInvitation_workshop_notes_20260512.md](workshop/BNI_VisitorInvitation_workshop_notes_20260512.md) | **BNI ビジター招待ワークショップ受講メモ**（2026-05-12 18:00-20:00 JST）。本日のアジェンダ、講義メモ、今日から変える行動、招待候補・声かけ文を記録する当日用ノート。 |
| [workshop/BNI_KeySkills_Referral_Workshop_Prep_Tsugihiro_202604.md](workshop/BNI_KeySkills_Referral_Workshop_Prep_Tsugihiro_202604.md) | **KeySkills・リファーラルWS 実戦用台本**（即答・10/30/1分・紹介文型・RP）。**§⑧ 事例と効果**、個人事業主ターゲット。**1to1WSとは別。** |
| [workshop/BNI_DragonFly_BO_Step1_Referral_Minutes_20260402.md](workshop/BNI_DragonFly_BO_Step1_Referral_Minutes_20260402.md) | WS **ステップ1 BO** リファー視点議事録（紹介矢印・L推定・次廣アクション）。 |
| [workshop/BNI_KeySkills_Lesson2_Referral_Script_Tsugihiro_202604.md](workshop/BNI_KeySkills_Lesson2_Referral_Script_Tsugihiro_202604.md) | WS **レッスン2** 第三者紹介文（**AI業務改善システム構築の次廣**）。個人事業主・**事例と効果**の型。 |
| [workshop/BNI_KeySkills_Lesson2_Referral_Workflow_Tsugihiro_202604.md](workshop/BNI_KeySkills_Lesson2_Referral_Workflow_Tsugihiro_202604.md) | WS **レッスン2** 進め方4問（■①〜④）・**ウィークリー§2.1**・Script／事例参照。 |

### アカデミー（docs/academy/）

BNI アカデミー資料・受講用メモ（KeySkills 等）。教材 PDF と併せて参照。

| ファイル | 説明 |
|----------|------|
| [academy/キースキルズ/メインプレゼン/BNI_KeySkills_MainPresentation_5min_Tsugihiro_202604.md](academy/キースキルズ/メインプレゼン/BNI_KeySkills_MainPresentation_5min_Tsugihiro_202604.md) | **KeySkills・メインプレゼン（5分）**（次廣／tugilo）。**§4.1 リハ版（2026-06-08）** — 3部構成・**一人称「私」**・運命的な出会い／専門用語を社長の言葉に翻訳するSEを軸に5分へ圧縮。自己紹介末尾の重複を調整。今日のアジェンダ、事例改善効果（増本さん害虫ブロックFC・取扱店200社超→500店舗規模の土台・推薦文／防水工事LINE日報・請求/給与計算接続）、**§4.1.1 Gensark資料化プロンプト**（表紙カテゴリ・氏名、赤→グレー、成果物画像、文字少なめ・図多め）を追加。藤井さん **「あったらいいなを形にしてくれる」**。§4確定稿・PG・**DragonFly 本番 2026-06-23**・リハ 6/8・6/15（各20:00 JST）。**関連:** [BNI_Tsugihiro_Atsushi_Intro_Living_Document.md](strategy/networking/BNI_Tsugihiro_Atsushi_Intro_Living_Document.md)。 |
| [academy/キースキルズ/メインプレゼン/BNI_MainPresentation_PopQuiz_Answers.md](academy/キースキルズ/メインプレゼン/BNI_MainPresentation_PopQuiz_Answers.md) | **メインプレゼン受講者ガイド・抜き打ちテスト**（5問）正解：**4／3／6／5／2週間前**（問題順）。時系列メモ付き。 |
| [academy/004_メンバーアクセラレーター/BNI_MemberAccelerator_workshop_notes_20260416.md](academy/004_メンバーアクセラレーター/BNI_MemberAccelerator_workshop_notes_20260416.md) | **メンバー・アクセラレーター WS 用メモ**（2026-04-16）。PDF「本日のアジェンダ」6項目ごとにメモ欄＋受講者ガイドのトピック目安。教材: [受講者ガイド PDF](academy/004_メンバーアクセラレーター/BNIメンバー・アクセラレーター（受講者ガイド）ver.1.0.pdf)。 |
| [academy/キースキルズ/ウィークリープレゼン/BNI_WeeklyPresentation_workshop_notes_20260424.md](academy/キースキルズ/ウィークリープレゼン/BNI_WeeklyPresentation_workshop_notes_20260424.md) | **KeySkills・ウィークリープレゼンテーション WS 用メモ**（2026-04-24）。受講者ガイドに沿って、**4つの要素・VCP・信頼構築・抜き打ちテスト4問・3分説明ワーク・次回改善** をそのまま書き込めるテンプレート。 |
| [academy/キースキルズ/ベーシック/BNI_BasicTraining_workshop_notes_20260427.md](academy/キースキルズ/ベーシック/BNI_BasicTraining_workshop_notes_20260427.md) | **BNI ベーシックトレーニング受講メモ**（2026-04-27）。スライドPDF（202405）のスライド番号1〜86ごとにメモ欄を用意し、ハンドブック10項目・5年後ビジョン・研修後アクションまで記録できる当日用テンプレート。 |
| [academy/005_パワーチームワークショップ/BNI_PowerTeam_workshop_notes_20260610.md](academy/005_パワーチームワークショップ/BNI_PowerTeam_workshop_notes_20260610.md) | **パワーチーム WS 受講メモ・議事録**（2026-06-10 **15:00–17:30 JST**、講師: 山崎勇一 ARD）。**ver3.1（27枚）** SSOT: [配布用 PDF](academy/005_パワーチームワークショップ/%E9%85%8D%E5%B8%83%E7%94%A8_Power%20Team%20Workshop%20ver3.1%EF%BC%88%E5%8F%97%E8%AC%9B%E8%80%85%E7%94%A8%EF%BC%89.pdf)。ThreeBiz TM・PALMS MTLR候補・初回1to1・BNI外招待ルール・9ステップ面談・目標2/6/7採用・Zoom文字起こし要約。チャプター外候補に石原氏・打田康平氏（KATANA・非BNI）を記録。教材: ターゲットマーケットWS・Referral Hub・スクリプト・プランニング・目標設定シート。 |
| [academy/006_パスポートプログラム/BNI_Passport_workshop_notes_20260629.md](academy/006_パスポートプログラム/BNI_Passport_workshop_notes_20260629.md) | **パスポートプログラム WS 受講メモ・議事録**（2026-06-29 **14:00–16:30 JST**、CEU3）。配布資料 **Ver.013-NE（全27ページ／スライド通番〜98）** に沿ったスライド単位メモ。Zoom文字起こし要約を反映し、更新率データ・早期介入・**メンター＝次期リーダー育成**・トラフィックライト活用・ビジター招待・ケアコール・研修後アクションを記録。教材: [配布資料 PDF](academy/006_パスポートプログラム/NEBNI-Passport-WS-%E9%85%8D%E5%B8%83%E8%B3%87%E6%96%99.pdf)。 |
| [academy/TLT/BNI_TLT_support_team_training_notes_20261001.md](academy/TLT/BNI_TLT_support_team_training_notes_20261001.md) | **チームリーダーズ・トレーニング サポートチーム受講議事録**（2026-10-01 **13:00–15:00 JST**・オンライン）。自己紹介、教材PDF全23ページ、Zoom要約を収録。初年度定着率46%・研修目標52%、加入審査、カテゴリー決定、7か月レビュー、重点募集、管理書簡、Webマス等の役割とアクションを整理。教材: [2026.09TLT.pdf](academy/TLT/2026.09TLT.pdf)。 |
| [academy/トレーニングのおすすめ順番.docx](academy/トレーニングのおすすめ順番.docx) | BNI トレーニングのおすすめ順番（Word）。 |

### tugilo AI DevOS v4.3

| ファイル | 説明 |
|----------|------|
| [.cursor/rules/devos-v4.mdc](../.cursor/rules/devos-v4.mdc) | DevOS 本体ルール（alwaysApply: true）。Phase 管理・SSOT 起点・Merge Evidence。**プロジェクト共有ルールとして repo 管理。** |

### 仕様（docs/02_specifications/）

| ファイル | 説明 |
|----------|------|
| [SSOT_REGISTRY.md](02_specifications/SSOT_REGISTRY.md) | 仕様一覧（SSOT の起点）。AI は仕様参照時必ずここから。 |
| [workspace_vs_chapter_fit_gap_20260403.md](02_specifications/workspace_vs_chapter_fit_gap_20260403.md) | **調査:** `workspace` と **Chapter** を常に同義としない Fit & Gap。**前提:** Member は **1 Chapter にのみ所属**（複数兼務は現スコープ外）・Country>Region>Chapter。案A/B・推奨段階。**記録:** [PHASE_WORKSPACE_CHAPTER_FIT_GAP_P1_REPORT.md](process/phases/PHASE_WORKSPACE_CHAPTER_FIT_GAP_P1_REPORT.md)（2026-04-17 業務ルール追記）。 |

### アーキテクチャ（docs/01_architecture/）

| ファイル | 説明 |
|----------|------|
| [README.md](01_architecture/README.md) | アーキテクチャ関連ドキュメントの格納先。 |

### 運用（docs/03_operations/）

| ファイル | 説明 |
|----------|------|
| [README.md](03_operations/README.md) | 運用・デプロイ・監視ドキュメントの格納先。 |

### Git 運用（docs/git/）

| ファイル | 説明 |
|----------|------|
| [BRANCH_STRATEGY.md](git/BRANCH_STRATEGY.md) | ブランチ規約（main / develop / feature/phaseXXX-name）。DevOS v4.3。 |
| [PRLESS_MERGE_FLOW.md](git/PRLESS_MERGE_FLOW.md) | PR を介さない取り込みフロー（feature → develop のローカル merge、証跡の残し方、禁止事項、トラブル時）。 |

### SSOT（docs/SSOT/）

| ファイル | 説明 |
|----------|------|
| [DRAGONFLY_TERM11_OPERATING_PHILOSOPHY.md](SSOT/DRAGONFLY_TERM11_OPERATING_PHILOSOPHY.md) | **DragonFly 第11期 運営思想**（小中所信表明動画・2026-08-14）。成果→誇り→誘う→60。上質な1to1。KPI 更新70%/入会8%。WMは棚卸し先行。Religo/施策の9観点評価。数値は [方針レポート](meetings/chapter/chapter_term11_policy_20260731.md)。 |
| [DATA_MODEL.md](SSOT/DATA_MODEL.md) | Religo 会の地図（Relationship Map）データモデル。エンティティ・テーブル定義・**Workspace と User（BNI 1 user = 1 workspace）**・`users.religo_role`（SPEC-010）・派生指標・Phase 対応の SSOT。 |
| [MEMBERS_REQUIREMENTS.md](SSOT/MEMBERS_REQUIREMENTS.md) | Religo Members（メンバー一覧・詳細）要件の SSOT。List/Show/Edit の表示項目・操作・メモ・1to1・役職履歴・権限・非目標・DoD。 |
| [MEMBERS_REQUIREMENTS_REVIEW.md](SSOT/MEMBERS_REQUIREMENTS_REVIEW.md) | Members 要件整理結果。要件サマリ・現状との差分・不明点・推奨設計。実装前の参照用。 |
| [MEMBERS_MOCK_VS_UI_SUMMARY.md](SSOT/MEMBERS_MOCK_VS_UI_SUMMARY.md) | Members のモックと実装の差・要件まとめ。差分一覧・要件対応・チェックリスト。 |
| [ADMIN_UI_THEME_SSOT.md](SSOT/ADMIN_UI_THEME_SSOT.md) | Religo 管理画面 UI Theme の SSOT。Typography / Shape / Spacing / Components override / ReactAdmin ルール。 |
| [AUTH_LOGIN_AND_OWNER_BINDING_REQUIREMENTS.md](SSOT/AUTH_LOGIN_AND_OWNER_BINDING_REQUIREMENTS.md) | **SPEC-010** — ユーザーログイン導入時に **ログインアカウントと Owner（`users.owner_member_id`）を一貫**させる要件（認証・Authorization・UI・移行・DoD）。**active**／記録: Phase 126。 |
| [AUTH_REGISTRATION_EMAIL_REQUIREMENTS.md](SSOT/AUTH_REGISTRATION_EMAIL_REQUIREMENTS.md) | **SPEC-011** — 初回アカウント登録（members.email 照合）の **確認コードメール送信**要件。本番 `.env` MAIL 設定前提・debug_code 抑止・送信失敗時の扱い。**active**／記録: Phase 147。 |
| [ZOOM_ONETOONE_SYNC_REQUIREMENTS.md](SSOT/ZOOM_ONETOONE_SYNC_REQUIREMENTS.md) | **SPEC-012** — Zoom 連携による **1 to 1 の予定起票・実績時刻反映・要約取得・相手の手動正規化**の要件整理。Zoom を正の情報源に二重入力と時刻 TODO を削減。相手未登録は M7/M8（CSV 取込）・SPEC-008 を流用し人の確認必須。カレンダー連携は当面非採用。段階1（読取取込）→2（要約）→3（Webhook）。**active**（実装: Phase 152・189 で per-user app credentials）。 |
| [ONETOONE_PREP_PROFILE_REQUIREMENTS.md](SSOT/ONETOONE_PREP_PROFILE_REQUIREMENTS.md) | **SPEC-013** — 1 to 1 事前準備。相手プロフィール（**PDF D&D / NCAS URL**）を 1to1 に添付・テキスト化し、**ユーザーごとの AI（BYO key・OpenAI 実装）**で原稿（基本プロフィール/共通点/リファーラル戦略/台本/次アクション）を生成→notes/メモ保存。Cursor のローカル md 作成を Religo サーバ上で再現。**active**（P1+P2・OpenAI）／記録: Phase 155。 |
| [ONETOONE_REFERRAL_SUGGESTION_REQUIREMENTS.md](SSOT/ONETOONE_REFERRAL_SUGGESTION_REQUIREMENTS.md) | **SPEC-015** — 121 **リファーラル提案**。§3.4 実践シナリオ（他チャプター／ゲスト・COMMON §0.9）。MVP 190–192 済。 |
| [CHAPTER_MEETING_REFERRAL_SUGGESTION_REQUIREMENTS.md](SSOT/CHAPTER_MEETING_REFERRAL_SUGGESTION_REQUIREMENTS.md) | **SPEC-016** — 定例会議事録からのリファーラル提案。Meetings 入口・`meeting_id` 付き登録。MVP 190–192 済。COMMON §0.8 同様。 |
| [SONAE_REQUIREMENTS.md](SSOT/SONAE_REQUIREMENTS.md) | **SPEC-017** — SONAE 要件定義。Religo オプション・`sonae_*` DB・Member Roster Policy・JMAXML 9種・発報条件 UI・PoC L1/L2・将来の地域別回答義務。 |
| [SONAE_WALL_BOUNCE_DECISIONS.md](SSOT/SONAE_WALL_BOUNCE_DECISIONS.md) | **SPEC-017 補足** — PoC 着手前の壁打ち合意事項（Religo/単体両対応、members sync、JMA、閾値 UI、将来拡張）。 |
| [SONAE_IMPLEMENTATION_PLAN.md](SSOT/SONAE_IMPLEMENTATION_PLAN.md) | **SPEC-017 実装計画** — Religo 疎結合・tugilo Phase 244–252 ロードマップ（L1/L2・機能別分割）。 |
| [SONAE_POC_RUNBOOK.md](SSOT/SONAE_POC_RUNBOOK.md) | **SPEC-017 PoC Runbook** — DragonFly 導入5ステップ実行手順・fixture JMA 運用・L1/L2 達成基準。Phase 252。 |
| [SONAE_DEV_ENV_SETUP.md](SSOT/SONAE_DEV_ENV_SETUP.md) | **SPEC-017 開発環境手順** — religo-dev へのデプロイ・`db-replicate-prod-to-dev`・開発用 LINE（LIFF 不要）・L1/L2 検証の順序付き手順。 |
| [REFERRAL_SUGGESTION_COMMON.md](SSOT/REFERRAL_SUGGESTION_COMMON.md) | **リファーラル提案 共通 SSOT**（SPEC-015/016）。§0 理想・§0.5・§0.7・§0.8・**§0.9 実践シナリオ**（他チャプター→自章／ゲスト→紹介者経由・Phase 327）。MVP 190–192 済 → [ロードマップ](process/phases/REFERRAL_SUGGESTION_PHASE_ROADMAP.md)。 |
| [FIT_AND_GAP_REFERRAL_SUGGESTION_PRACTICE.md](SSOT/FIT_AND_GAP_REFERRAL_SUGGESTION_PRACTICE.md) | **実践ルール vs 現行実装 Fit&Gap**（砂山 `#230`・紹介者除外・他チャプター／ゲスト）。Phase 327 SSOT、**Phase 328 implement**（P0–P1 反映済み）。 |
| [CONNECTION_PREPARATION_REQUIREMENTS.md](SSOT/CONNECTION_PREPARATION_REQUIREMENTS.md) | **SPEC-022** — つなぐ準備（候補行ごと「紹介文を作成」・A/B 手動指定・了承依頼/グループ投稿コピペ）。Phase 274 実装済み。 |
| [FIT_AND_GAP_REFERRAL_SUGGESTION_SELF_CONNECTOR.md](SSOT/FIT_AND_GAP_REFERRAL_SUGGESTION_SELF_CONNECTOR.md) | **リファーラル提案の自己つなぎ手誤提案 Fit&Gap**。`via_connector` で requester 本人が connector になる Gap（海沼功 121 run #19）を、COMMON §0.8 / SPEC-015 / SPEC-016 / SPEC-022 と現行実装で比較。Phase 276 PLAN の根拠。 |
| [CHAPTER_MINUTES_REQUIREMENTS.md](SSOT/CHAPTER_MINUTES_REQUIREMENTS.md) | **SPEC-014** — チャプター定例会議事録の DB 化。`meeting_minutes`（meetings 1:1）、Markdown file→DB 一方向、`dragonfly:import-chapter-minutes`、Meetings 閲覧。**active**／記録: Phase 180。 |
| [TEAM_MEETING_MINUTES_REQUIREMENTS.md](SSOT/TEAM_MEETING_MINUTES_REQUIREMENTS.md) | **SPEC-018** — チーム MTG 議事録 DB 化。`meeting_types` マスタ、`meetings.team_id`、`dragonfly:import-team-minutes`、Meetings 種別/チーム履歴フィルタ。**active（要件確定・実装未着手）**／記録: Phase 234。 |
| [ONETOONE_MULTI_SESSION_IMPORT_REQUIREMENTS.md](SSOT/ONETOONE_MULTI_SESSION_IMPORT_REQUIREMENTS.md) | **SPEC-019** — 1to1 議事録の **マルチセッション取り込み**。1相手1ファイル・`### 【第N回】` ごとに `one_to_ones` 行を更新/作成（`dragonfly:import-1to1-notes` 拡張、`--create-missing`・セクション単位 `notes`）。**draft（要件確定・実装未着手）**。 |
| [ONBOARDING_AND_ACCOUNT_PROVISIONING.md](SSOT/ONBOARDING_AND_ACCOUNT_PROVISIONING.md) | **オンボーディング & アカウント発行**（SPEC-020 Phase E / 順位 9）。自己登録（email 一致 + 確認コード + owner 自動紐付け）を正式採用。admin による `members.email` 整備が前提。PoC 配布チェックリスト・Fit&Gap を記載。記録: Phase 266。 |
| [TEST_USER_ONBOARDING_FLOW.md](SSOT/TEST_USER_ONBOARDING_FLOW.md) | **テストユーザー追加 — 運用フロー & 要件**。管理者による `members.email` 登録 → ログイン案内 → 初回確認コードメール → パスワード作成 → 初回ログイン。Member 編集での email 設定可否・パスワード再発行 Gap・案内文テンプレート・エラー対応を記載。2026-06-27。 |
| [FIT_AND_GAP_MEMBER_EMAIL_REGISTRATION.md](SSOT/FIT_AND_GAP_MEMBER_EMAIL_REGISTRATION.md) | **メンバー email 登録機能の Fit&Gap**。UI（`MemberEdit`）/DataProvider（PUT members）/API（`DragonFlyMemberController::update`・workspace 内 unique）/テスト（`DragonFlyMemberEmailTest`）の全層を検証。**実装済み（Fit）**、Gap は一覧ドロワーからの直接編集導線のみ（軽微）。2026-06-27。 |
| [ONETOONE_MULTIUSER_MINUTES_REQUIREMENTS.md](SSOT/ONETOONE_MULTIUSER_MINUTES_REQUIREMENTS.md) | **SPEC-020** — 1to1 **実施後記録のマルチユーザー化**。要約コピペ（MVP）・Zoom API 取得（拡張）・**AI 校正（BYO key 設定者のみ）**・DB プライベート保存。「誰といつ 1to1」は本人のみ。定例会議事録は管理者運用のまま。**§11** に Religo 権限構造 As-Is（`religo_role` 適用範囲・未認証 fallback・Default user risk）、メンバー展開ブロッカー、優先順位（P0-A/B/C・順位1〜15）、フェーズ分割案、他チャプター・東京NE展開条件を記載。**draft**／記録: 2026-06-27 要件整理。 |
| [FIT_AND_GAP_ONETOONE_MULTIUSER_MINUTES.md](SSOT/FIT_AND_GAP_ONETOONE_MULTIUSER_MINUTES.md) | **SPEC-020** 実装比較。`one_to_ones`・Zoom/AI 基盤は Fit。認可境界・実施後記録 UX・`raw_summary`・`religo_role` 実効範囲が Gap。**§2.2.1 / §6** に権限構造・DragonFly メンバー展開時の横断問題、**§4** に優先順位（P0-A/B/C・順位1〜15）とフェーズ別実装計画案を整理。 |
| [REGION_CHAPTER_MASTER_CROSS_CHAPTER_1TO1_REQUIREMENTS.md](SSOT/REGION_CHAPTER_MASTER_CROSS_CHAPTER_1TO1_REQUIREMENTS.md) | **SPEC-021** — リージョン・チャプターマスタとクロスチャプター 1to1 相手選択。全国は事前登録せず **東京 NE を第一シード**、NE以外は正しいリージョンを確認して登録。EduTech（東京NE・立ち上げ中）、大人なじみ（東京南）、クリエーションズ（千葉セントラル）、インフィニティ（静岡セントラル）を反映。**T6（Phase 302）:** 他チャプター登録済み相手を氏名・チャプター名・カテゴリで検索。 |
| [FIT_AND_GAP_REGION_CHAPTER_MASTER_CROSS_CHAPTER_1TO1.md](SSOT/FIT_AND_GAP_REGION_CHAPTER_MASTER_CROSS_CHAPTER_1TO1.md) | **SPEC-021** 実装比較。Phase 272 後は東京NE 25（EduTech含む）+ 既存121由来のNE外3チャプターを正規化。田辺光さんは BNI会員外として workspace/region 未設定。G13（登録済み相手の検索）は Phase 302 で Fit。 |
| [MEETING_DOMAIN_IA.md](SSOT/MEETING_DOMAIN_IA.md) | 集会ドメイン IA（種別横断）。Meeting=集約ルート、Connections=BO 編集面（chapter_* のみ）、Meetings=管理ハブ（種別フィルタ・議事録モーダル）。SPEC-014 / SPEC-018 関連。 |
| [ZOOM_IMPORT_MEMBER_RESOLUTION_FIT_AND_GAP.md](SSOT/ZOOM_IMPORT_MEMBER_RESOLUTION_FIT_AND_GAP.md) | **Zoom 取り込み — 未登録相手の新規メンバー作成 & 過去履歴 Fit&Gap**。実機調査（過去は取得済み・未登録相手で `held`）、新規作成フロー案A/B/C・相手名推定改善・Open Questions。 |
| [ZOOM_IMPORT_DEDUP_REQUIREMENTS.md](SSOT/ZOOM_IMPORT_DEDUP_REQUIREMENTS.md) | **Zoom 取り込みと既存DBの重複解消 要件**。実機調査（セッション重複8組・メンバー重複〔御手洗等〕）、原因（zoom_* 一致のみ・氏名完全一致のみ）、再発防止（owner+target+同日 検知）＋クリーンアップ（member統合・重複1to1整理）・Open Questions。 §11（2026-11-06・Phase 323）: 登録経路と ID の正、衝突しない仕組みの調査・ギャップ G1〜G6。 |
| [ZOOM_INTEGRATION_SETUP.md](SSOT/ZOOM_INTEGRATION_SETUP.md) | **SPEC-012 運用手順（Runbook）** — Zoom Marketplace OAuth アプリ作成・最小スコープ・Redirect/Webhook 登録、HTTPS トンネル（ngrok）、`.env` 安全設定（`php -r`・手動編集禁止）、連携→取得→複数選択→1to1 登録→要約→Webhook 検証、運用注意・トラブルシュート。記録: Phase 153。 |
| [ADMIN_GLOBAL_OWNER_SELECTION.md](SSOT/ADMIN_GLOBAL_OWNER_SELECTION.md) | **グローバルヘッダーでの Owner 選択**（SPEC-003）・全画面で同一 `owner_member_id` を基準にする要件。**記録:** [PHASE_ADMIN_GLOBAL_OWNER_SPEC003_FOLLOWUP_REPORT.md](process/phases/PHASE_ADMIN_GLOBAL_OWNER_SPEC003_FOLLOWUP_REPORT.md)（実装・`ReligoOwnerContext`・follow-up 一括取り込み）。 |
| [MOCK_UI_VERIFICATION.md](SSOT/MOCK_UI_VERIFICATION.md) | モック比較による UI 検証ルール。手順・チェックリスト・参照 URL。UI 改修 Phase は PLAN に「モック比較」を必須。 |
| [FIT_AND_GAP_MOCK_VS_UI.md](SSOT/FIT_AND_GAP_MOCK_VS_UI.md) | モック vs 実装 UI のフィット＆ギャップ一覧（画面別）。 |
| [FIT_AND_GAP_BO_COPY_FROM_PREVIOUS.md](SSOT/FIT_AND_GAP_BO_COPY_FROM_PREVIOUS.md) | Connections **BO 追加時の直前 BO からメンバーコピー** Fit/Gap。**Phase 219:** BO3+ 永続化・コピー一般化済み。 |
| [FIT_AND_GAP_MENU_HEADER.md](SSOT/FIT_AND_GAP_MENU_HEADER.md) | メニュー・ヘッダーに特化したフィット＆ギャップ（モック v2 基準）。**2026-04-06:** カスタム AppBar・グローバル Owner（SPEC-003）・`/settings` ゲート例外を §4.1 に反映。 |
| [FIT_AND_GAP_MEETINGS.md](SSOT/FIT_AND_GAP_MEETINGS.md) | Meetings 画面のモック vs 実装のフィット＆ギャップ調査（#/meetings 基準）。 |
| [FIT_AND_GAP_MARKDOWN_VIEWER.md](SSOT/FIT_AND_GAP_MARKDOWN_VIEWER.md) | **Markdown ビューア**（議事録・1to1 notes・例会メモ・履歴メモ）の Fit/Gap。`MarkdownView` + `remark-gfm`（Phase 181–182）。P3: 相対リンク方針。 |
| [MEETINGS_CREATE_FIT_AND_GAP.md](SSOT/MEETINGS_CREATE_FIT_AND_GAP.md) | Meetings 例会マスタ（新規作成・編集・削除）の要否・現状実装・Fit/Gap・案A/B/C・推奨方針（調査 SSOT）。 |
| [MEETINGS_DELETE_FIT_AND_GAP.md](SSOT/MEETINGS_DELETE_FIT_AND_GAP.md) | Meetings **削除**の業務要否・子データ/FK影響・案A〜E・推奨・実装前の決定事項（調査のみ・コード変更なし）。 |
| [MEETINGS_ARCHIVE_FIT_AND_GAP.md](SSOT/MEETINGS_ARCHIVE_FIT_AND_GAP.md) | Meetings **Archive**（非表示/論理無効化/履歴保持）の要否・Delete 代替との関係・子データ/一覧/stats/Drawer 影響・設計案A〜F・推奨・実装前の決定事項。**補足前提:** 初回は `archived_at` のみ・`show` 非破壊・`next_meeting` は未アーカイブのみ・初回 restore 不要（調査のみ・コード変更なし）。 |
| [ONETOONES_DELETE_REQUIREMENTS.md](SSOT/ONETOONES_DELETE_REQUIREMENTS.md) | 1 to 1 **削除不採用**の製品方針・`canceled` の業務定義・`exclude_canceled` 一覧既定・物理削除を見送る理由（SSOT）。 |
| [ONETOONES_CANCEL_FIT_AND_GAP.md](SSOT/ONETOONES_CANCEL_FIT_AND_GAP.md) | 1 to 1 **予定キャンセル** Fit/Gap + **§10 合意済み**（POST cancel・専用列・UI「キャンセル」）。Phase 184 で DATA_MODEL / DELETE ポリシーへ反映。 |
| [ONETOONES_CREATE_UX_REQUIREMENTS.md](SSOT/ONETOONES_CREATE_UX_REQUIREMENTS.md) | 1 to 1 **Create** UX：相手サマリ・予定開始＋所要時間・例会 Autocomplete。Create P1 実装済み（要件 SSOT）。 |
| [ONETOONES_EDIT_UI_FIT_AND_GAP.md](SSOT/ONETOONES_EDIT_UI_FIT_AND_GAP.md) | 1 to 1 **Edit** 画面を Create と比較した Fit/Gap。**ONETOONES_EDIT_UX_P2** で主要 Gap を解消（§8）。 |
| [ONETOONES_QUICK_CREATE_UI_FIT_AND_GAP.md](SSOT/ONETOONES_QUICK_CREATE_UI_FIT_AND_GAP.md) | 1 to 1 **一覧 Quick Create Dialog** の Fit/Gap。**ONETOONES_QUICK_CREATE_UX_P3** で Create と同一フォーム・同一 payload に統一。 |
| [ONETOONES_TARGET_PREFILL_FIT_AND_GAP.md](SSOT/ONETOONES_TARGET_PREFILL_FIT_AND_GAP.md) | 1 to 1 作成時の **`target_member_id` プリフィル**（URL クエリ）。**ONETOONES_DASHBOARD_TARGET_PREFILL_P4**（Create 検証・Tasks・Quick Create）。 |
| [ONETOONES_CROSS_CHAPTER_REQUIREMENTS.md](SSOT/ONETOONES_CROSS_CHAPTER_REQUIREMENTS.md) | **SPEC-006** — チャプター外 1 to 1 の **解釈A（記録コンテキスト）**・**国/リージョン/チャプター階層**・API/UI。**R2 一覧フィルタは Phase 303 で実装**（`cross_chapter` 等・常時表示フィルターバー）。**記録:** [PHASE_ONETOONES_CROSS_CHAPTER_WS_HIERARCHY_P1_REPORT.md](process/phases/PHASE_ONETOONES_CROSS_CHAPTER_WS_HIERARCHY_P1_REPORT.md)。 |
| [DASHBOARD_REQUIREMENTS.md](SSOT/DASHBOARD_REQUIREMENTS.md) | ダッシュボード画面をモック（religo-admin-mock2.html）に合わせるための要件。構成・ブロック・データ・チェックリスト。 |
| [DASHBOARD_DATA_SSOT.md](SSOT/DASHBOARD_DATA_SSOT.md) | Dashboard のデータ定義 SSOT。stats/tasks/activity の定義・owner_member_id（**SPA はクエリで owner を付与**）・**未接触 peer は owner と同一 workspace・guest/visitor 除外**・件数上限・実装紐づけ・**§6 実数検証**。今月1to1実施数は `COALESCE(started_at, scheduled_at, updated_at)`；`last_contact` の 1to1 は `created_at` フォールバック。 |
| [DASHBOARD_TASK_SOURCE_ANALYSIS.md](SSOT/DASHBOARD_TASK_SOURCE_ANALYSIS.md) | 「今日やること（Tasks）」の取得元トレース（UI・API・DashboardService・DB・workspace 未適用・SSOT ギャップ）。 |
| [DASHBOARD_FIT_AND_GAP.md](SSOT/DASHBOARD_FIT_AND_GAP.md) | Dashboard のモック v2 構造分解・データ要件・現行実装との Fit & Gap・実装方針・次 Phase。 |
| [DASHBOARD_WEEKLY_PRESENTATION_REQUIREMENTS.md](SSOT/DASHBOARD_WEEKLY_PRESENTATION_REQUIREMENTS.md) | **SPEC-004** — Dashboard に **ウィークリープレゼン（例:25秒）/ スタートダッシュ原稿**を表示する要件。Owner 紐づけ・UI 配置・タブ切替・データ案・DoD。 |
| [DASHBOARD_ONETOONE_LEADS_REQUIREMENTS.md](SSOT/DASHBOARD_ONETOONE_LEADS_REQUIREMENTS.md) | **SPEC-005** — Dashboard **次の1to1候補**の **カテゴリ表示**・API `category_label`・絞り込み・**guest/visitor を対象外**。 |
| [CONTACT_LOGIC_ALIGNMENT.md](SSOT/CONTACT_LOGIC_ALIGNMENT.md) | 接触ロジック整合（`last_contact_at`・**BO 同一ルーム同席＝接触**・999・1to1 completed のみ・改善 A/B/C）。 |
| [BO_AUDIT_LOG_DESIGN.md](SSOT/BO_AUDIT_LOG_DESIGN.md) | BO（breakout）割当保存の監査ログ設計・Dashboard `bo_assigned` のイベント源（BO-AUDIT-P1〜）。 |
| [USER_ME_AND_ACTOR_RESOLUTION.md](SSOT/USER_ME_AND_ACTOR_RESOLUTION.md) | `/api/users/me`・BO 監査 actor・**所属チャプター**（workspace）解決の SSOT（BO-AUDIT-P3〜P4・WORKSPACE-SINGLE-CHAPTER-ASSUMPTION）。 |
| [WORKSPACE_RESOLUTION_POLICY.md](SSOT/WORKSPACE_RESOLUTION_POLICY.md) | `workspace_id` 解決順（**所属** `default_workspace_id` → legacy 補完 → システムフォールバック）。BNI 1 user = 1 workspace 前提（BO-AUDIT-P4 / WORKSPACE-SINGLE-CHAPTER-ASSUMPTION）。 |
| [MEMBERS_WORKSPACE_ASSIGNMENT_POLICY.md](SSOT/MEMBERS_WORKSPACE_ASSIGNMENT_POLICY.md) | **`members.workspace_id`**（所属チャプター）の意味・backfill 順序・null。MEMBERS-WORKSPACE-BACKFILL-P1。 |
| [CONNECTIONS_REQUIREMENTS.md](SSOT/CONNECTIONS_REQUIREMENTS.md) | Connections 画面（会の地図）をモックに合わせるための要件。3 ペイン構成・Members/Meeting+BO/Relationship Log・チェックリスト。 |
| [CONNECTIONS_BO_MEMBER_CATEGORY_DISPLAY.md](SSOT/CONNECTIONS_BO_MEMBER_CATEGORY_DISPLAY.md) | Connections の BO 割当・Relationship Log 見出しで **メンバー名に加えカテゴリ表示**する要件・Fit/Gap（左ペインは既存 Fit）。 |
| [CONNECTIONS_INTELLIGENCE_SSOT.md](SSOT/CONNECTIONS_INTELLIGENCE_SSOT.md) | Connections 関係の知性（Relationship Summary / Next Action）の SSOT。表示項目・ルール・データソース・UI 配置。C-6。 |
| [MEMBERS_VISITOR_GUEST_PROXY_CONNECTIONS_POLICY.md](SSOT/MEMBERS_VISITOR_GUEST_PROXY_CONNECTIONS_POLICY.md) | **SPEC-007** — ビジター／ゲストの入会時の `members`／`participants` 方針、**代理出席**（`guest`/`proxy`）と BO の関係、Connections 左ペイン（`meeting_id` スコープ・5.4 表）・BO 保存との整合。**§0 Phase 0〜6**（整備の到達点・CONN-/MEMBERS- Phase ID 対応表）。 |
| [MEMBERS_DEDUPLICATION_RUNBOOK.md](SSOT/MEMBERS_DEDUPLICATION_RUNBOOK.md) | **SPEC-008** — `members` 重複の発生条件・業務影響・マージ運用（案 A/B/C）。§7.1 **MEMBERS-MERGE-ASSIST-P1**（トークン API・`/member-merge`）。**自動マージ・推測確定は対象外**。 |
| [RELATIONSHIP_SCORE_SSOT.md](SSOT/RELATIONSHIP_SCORE_SSOT.md) | Relationship Score（関係温度 0〜5・★表示）の SSOT。計算ルール・データソース・UI 配置。C-7。 |
| [REFERRAL_RECORDING_REQUIREMENTS.md](SSOT/REFERRAL_RECORDING_REQUIREMENTS.md) | **SPEC-009** — リファーラル記録（外部／内部）。§2.1 **Givers Gain・つなぎ手 from=A**（COMMON 連携）。Phase 122。提案 MVP 190–192 連携。 |
| [INTRODUCTION_HINT_SSOT.md](SSOT/INTRODUCTION_HINT_SSOT.md) | Introduction Hint（紹介候補・業種→業種 最大3件）の SSOT。members summary_lite と C-7 スコア利用。C-8。 |
| [ROADMAP.md](SSOT/ROADMAP.md) | Religo 全体ロードマップ SSOT。Phase 順序・DoD・依存・スコープロック・テスト規約・Execution Playbook・Next 3。 |
| [MEETINGS_PARTICIPANTS_PDF_REQUIREMENTS.md](SSOT/MEETINGS_PARTICIPANTS_PDF_REQUIREMENTS.md) | Meetings 参加者PDF取込の要件整理たたき台。業務フロー A/B/C・画面・データ・Phase 案・リスク・推奨方針。実装前参照用。 |
| [MEETINGS_PARTICIPANTS_CSV_REQUIREMENTS.md](SSOT/MEETINGS_PARTICIPANTS_CSV_REQUIREMENTS.md) | Meetings 参加者CSV取込（ChatGPT作成CSV連携）の要件整理たたき台。業務フロー・画面・データ・CSV仕様・既存連携・フェーズ案。実装前参照用。 |
| [MEETINGS_PARTICIPANTS_DIFF_UPDATE_REQUIREMENTS.md](SSOT/MEETINGS_PARTICIPANTS_DIFF_UPDATE_REQUIREMENTS.md) | Meetings 参加者CSV反映の差分更新方式の要件整理。全置換 vs 差分更新・BO保護・判定キー・UI/UX・フェーズ案。実装前参照用。 |
| [MEETINGS_PARTICIPANTS_MEMBER_ROLE_REQUIREMENTS.md](SSOT/MEETINGS_PARTICIPANTS_MEMBER_ROLE_REQUIREMENTS.md) | Meetings 参加者CSV反映の participants 差分更新 + members 更新 + Role History 連携の要件整理。反映対象3層・members項目分類・カテゴリー・役割履歴・フェーズ案。実装前参照用。 |

### プロダクト要件（docs/product/）

| ファイル | 説明 |
|----------|------|
| [DRAGONFLY_REQUIREMENTS.md](product/DRAGONFLY_REQUIREMENTS.md) | DragonFly 要件定義（目的・Phase・UX・技術構成・Cursor 向けルール）。 |

### 詳細資料（docs/process/）

Phase 別の詳細な PLAN / WORKLOG / REPORT を置く場合は docs/process/ を使用し、この一覧に追記する。**develop への取り込み後**は REPORT に「取り込み証跡」を記録する。DevOS v4.3: 次番号は [PHASE_REGISTRY.md](process/PHASE_REGISTRY.md)、仕様起点は [SSOT_REGISTRY.md](02_specifications/SSOT_REGISTRY.md)。

| ファイル | 説明 |
|----------|------|
| [README.md](process/README.md) | process/ の必須ルール（進捗・INDEX 更新・**日付は時刻まで**・Phase 完了時は **develop merge 後に `git push origin develop`**・取得コマンド例）。 |
| [PROMPT_SSOT_IMPROVEMENT.md](process/PROMPT_SSOT_IMPROVEMENT.md) | **SSOT 改善用プロンプト**（実装ブレ防止・観点7・出力形式3部・任意のバグ想定オプション）。Cursor/人間レビュー兼用。 |
| [PROMPT_ADMIN_GLOBAL_OWNER_SSOT_IMPROVEMENT.md](process/PROMPT_ADMIN_GLOBAL_OWNER_SSOT_IMPROVEMENT.md) | **ADMIN_GLOBAL_OWNER_SELECTION 専用**の改善プロンプト（未設定・初期ロード・dataProvider・禁止パターン・Phase 順・出力4部）。 |
| [PHASE_REGISTRY.md](process/PHASE_REGISTRY.md) | Phase 履歴（全 Phase 一覧）。次番号取得はここを参照。 |
| [FEATURE_BRANCH_MERGE_PLAN.md](process/FEATURE_BRANCH_MERGE_PLAN.md) | feature/* 棚卸しと develop 取り込み計画（merge は実行しない）。 |
| [PHASE12T_AND_M4_MERGE_VERIFICATION_REPORT.md](process/PHASE12T_AND_M4_MERGE_VERIFICATION_REPORT.md) | phase12t 取り込み可否および M4D〜M4L Git 実態の最終確認報告（merge/push 未実行）。 |
| [templates/PHASE_REPORT_TEMPLATE.md](process/templates/PHASE_REPORT_TEMPLATE.md) | Phase REPORT の証跡欄テンプレート（merge commit id・変更ファイル一覧・テスト結果等）。 |
| [templates/TEMPLATE_PHASE_PLAN.md](process/templates/TEMPLATE_PHASE_PLAN.md) | Phase PLAN テンプレート（DevOS v4.3）。 |
| [templates/TEMPLATE_PHASE_WORKLOG.md](process/templates/TEMPLATE_PHASE_WORKLOG.md) | Phase WORKLOG テンプレート（DevOS v4.3）。 |
| [templates/TEMPLATE_PHASE_REPORT.md](process/templates/TEMPLATE_PHASE_REPORT.md) | Phase REPORT テンプレート（DevOS v4.3・Merge Evidence 含む）。 |
| [phases/PHASE_221_claude_code_setup_PLAN.md](process/phases/PHASE_221_claude_code_setup_PLAN.md) | Phase 221: Claude Code セットアップ（AI_TOOLING / CLAUDE.md / .claude）PLAN。 |
| [phases/PHASE_221_claude_code_setup_WORKLOG.md](process/phases/PHASE_221_claude_code_setup_WORKLOG.md) | Phase 221: 同 WORKLOG。 |
| [phases/PHASE_221_claude_code_setup_REPORT.md](process/phases/PHASE_221_claude_code_setup_REPORT.md) | Phase 221: 同 REPORT。 |
| [phases/PHASE_222_kumagai_ryusho_121_prep_PLAN.md](process/phases/PHASE_222_kumagai_ryusho_121_prep_PLAN.md) | Phase 222: 熊谷龍笙 121事前準備（株式会社Lifinity／通信費削減）PLAN。 |
| [phases/PHASE_222_kumagai_ryusho_121_prep_WORKLOG.md](process/phases/PHASE_222_kumagai_ryusho_121_prep_WORKLOG.md) | Phase 222: 同 WORKLOG。 |
| [phases/PHASE_222_kumagai_ryusho_121_prep_REPORT.md](process/phases/PHASE_222_kumagai_ryusho_121_prep_REPORT.md) | Phase 222: 同 REPORT。 |
| [phases/PHASE_223_kumagai_ryusho_121_minutes_PLAN.md](process/phases/PHASE_223_kumagai_ryusho_121_minutes_PLAN.md) | Phase 223: 熊谷龍笙 第1回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_223_kumagai_ryusho_121_minutes_WORKLOG.md](process/phases/PHASE_223_kumagai_ryusho_121_minutes_WORKLOG.md) | Phase 223: 同 WORKLOG。 |
| [phases/PHASE_223_kumagai_ryusho_121_minutes_REPORT.md](process/phases/PHASE_223_kumagai_ryusho_121_minutes_REPORT.md) | Phase 223: 同 REPORT。 |
| [phases/PHASE_224_sonae_requirements_PLAN.md](process/phases/PHASE_224_sonae_requirements_PLAN.md) | Phase 224: SONAE 要件定義 PLAN。 |
| [phases/PHASE_224_sonae_requirements_WORKLOG.md](process/phases/PHASE_224_sonae_requirements_WORKLOG.md) | Phase 224: 同 WORKLOG。 |
| [phases/PHASE_224_sonae_requirements_REPORT.md](process/phases/PHASE_224_sonae_requirements_REPORT.md) | Phase 224: 同 REPORT。 |
| [phases/PHASE_225_sonae_iida_kaori_proposal_PLAN.md](process/phases/PHASE_225_sonae_iida_kaori_proposal_PLAN.md) | Phase 225: SONAE 飯田香さん向け提案書 PLAN。 |
| [phases/PHASE_225_sonae_iida_kaori_proposal_WORKLOG.md](process/phases/PHASE_225_sonae_iida_kaori_proposal_WORKLOG.md) | Phase 225: 同 WORKLOG。 |
| [phases/PHASE_225_sonae_iida_kaori_proposal_REPORT.md](process/phases/PHASE_225_sonae_iida_kaori_proposal_REPORT.md) | Phase 225: 同 REPORT。 |
| [phases/PHASE_226_fukushi_toshiaki_121_prep_PLAN.md](process/phases/PHASE_226_fukushi_toshiaki_121_prep_PLAN.md) | Phase 226: 福士利明 121事前準備（株式会社ユニバースプロダクツ／コンクリート内部防水テクノロジー）PLAN。 |
| [phases/PHASE_226_fukushi_toshiaki_121_prep_WORKLOG.md](process/phases/PHASE_226_fukushi_toshiaki_121_prep_WORKLOG.md) | Phase 226: 同 WORKLOG。 |
| [phases/PHASE_226_fukushi_toshiaki_121_prep_REPORT.md](process/phases/PHASE_226_fukushi_toshiaki_121_prep_REPORT.md) | Phase 226: 同 REPORT。 |
| [phases/PHASE_227_fukushi_toshiaki_121_minutes_PLAN.md](process/phases/PHASE_227_fukushi_toshiaki_121_minutes_PLAN.md) | Phase 227: 福士利明 第1回121 Zoom要約反映（CTP2000・国際物流・システム相談）PLAN。 |
| [phases/PHASE_227_fukushi_toshiaki_121_minutes_WORKLOG.md](process/phases/PHASE_227_fukushi_toshiaki_121_minutes_WORKLOG.md) | Phase 227: 同 WORKLOG。 |
| [phases/PHASE_227_fukushi_toshiaki_121_minutes_REPORT.md](process/phases/PHASE_227_fukushi_toshiaki_121_minutes_REPORT.md) | Phase 227: 同 REPORT。 |
| [phases/PHASE_228_hirano_masakuni_121_prep_PLAN.md](process/phases/PHASE_228_hirano_masakuni_121_prep_PLAN.md) | Phase 228: 平野眞邦 121事前準備（有限会社 美研テクノ／防水工事・害虫ブロック）PLAN。 |
| [phases/PHASE_228_hirano_masakuni_121_prep_WORKLOG.md](process/phases/PHASE_228_hirano_masakuni_121_prep_WORKLOG.md) | Phase 228: 同 WORKLOG。 |
| [phases/PHASE_228_hirano_masakuni_121_prep_REPORT.md](process/phases/PHASE_228_hirano_masakuni_121_prep_REPORT.md) | Phase 228: 同 REPORT。 |
| [phases/PHASE_229_yokoyama_taiki_121_prep_PLAN.md](process/phases/PHASE_229_yokoyama_taiki_121_prep_PLAN.md) | Phase 229: 横山太樹 121事前準備（株式会社ARATAS／資金調達支援）PLAN。 |
| [phases/PHASE_229_yokoyama_taiki_121_prep_WORKLOG.md](process/phases/PHASE_229_yokoyama_taiki_121_prep_WORKLOG.md) | Phase 229: 同 WORKLOG。 |
| [phases/PHASE_229_yokoyama_taiki_121_prep_REPORT.md](process/phases/PHASE_229_yokoyama_taiki_121_prep_REPORT.md) | Phase 229: 同 REPORT。 |
| [phases/PHASE_230_yokoyama_taiki_121_minutes_PLAN.md](process/phases/PHASE_230_yokoyama_taiki_121_minutes_PLAN.md) | Phase 230: 横山太樹 第1回121 Zoom要約反映（ARATAS財務顧問・法人化相談・DragonFly入会検討）PLAN。 |
| [phases/PHASE_230_yokoyama_taiki_121_minutes_WORKLOG.md](process/phases/PHASE_230_yokoyama_taiki_121_minutes_WORKLOG.md) | Phase 230: 同 WORKLOG。 |
| [phases/PHASE_230_yokoyama_taiki_121_minutes_REPORT.md](process/phases/PHASE_230_yokoyama_taiki_121_minutes_REPORT.md) | Phase 230: 同 REPORT。 |
| [phases/PHASE_231_dragonfly_weekly_20260623_minutes_PLAN.md](process/phases/PHASE_231_dragonfly_weekly_20260623_minutes_PLAN.md) | Phase 231: DragonFly 定例会 2026-06-23 議事録保存 PLAN。 |
| [phases/PHASE_231_dragonfly_weekly_20260623_minutes_WORKLOG.md](process/phases/PHASE_231_dragonfly_weekly_20260623_minutes_WORKLOG.md) | Phase 231: 同 WORKLOG。 |
| [phases/PHASE_231_dragonfly_weekly_20260623_minutes_REPORT.md](process/phases/PHASE_231_dragonfly_weekly_20260623_minutes_REPORT.md) | Phase 231: 同 REPORT。 |
| [phases/PHASE_232_sonae_community_strategy_update_PLAN.md](process/phases/PHASE_232_sonae_community_strategy_update_PLAN.md) | Phase 232: SONAE Community 戦略反映 PLAN。 |
| [phases/PHASE_232_sonae_community_strategy_update_WORKLOG.md](process/phases/PHASE_232_sonae_community_strategy_update_WORKLOG.md) | Phase 232: 同 WORKLOG。 |
| [phases/PHASE_232_sonae_community_strategy_update_REPORT.md](process/phases/PHASE_232_sonae_community_strategy_update_REPORT.md) | Phase 232: 同 REPORT。 |
| [phases/PHASE_233_threebiz_yokoyama_personal_axis_minutes_PLAN.md](process/phases/PHASE_233_threebiz_yokoyama_personal_axis_minutes_PLAN.md) | Phase 233: スリーバイス 2026-06-23 横山尚武 パーソナル軸議事録 PLAN。 |
| [phases/PHASE_233_threebiz_yokoyama_personal_axis_minutes_WORKLOG.md](process/phases/PHASE_233_threebiz_yokoyama_personal_axis_minutes_WORKLOG.md) | Phase 233: 同 WORKLOG。 |
| [phases/PHASE_233_threebiz_yokoyama_personal_axis_minutes_REPORT.md](process/phases/PHASE_233_threebiz_yokoyama_personal_axis_minutes_REPORT.md) | Phase 233: 同 REPORT。 |
| [phases/PHASE_234_team_meeting_minutes_requirements_PLAN.md](process/phases/PHASE_234_team_meeting_minutes_requirements_PLAN.md) | Phase 234: チームMTG議事録 DB 化 要件整理（SPEC-018）PLAN。 |
| [phases/PHASE_234_team_meeting_minutes_requirements_WORKLOG.md](process/phases/PHASE_234_team_meeting_minutes_requirements_WORKLOG.md) | Phase 234: 同 WORKLOG。 |
| [phases/PHASE_234_team_meeting_minutes_requirements_REPORT.md](process/phases/PHASE_234_team_meeting_minutes_requirements_REPORT.md) | Phase 234: 同 REPORT。 |
| [phases/PHASE_235_meeting_types_db_PLAN.md](process/phases/PHASE_235_meeting_types_db_PLAN.md) | Phase 235: meeting_types DB（SPEC-018 Phase A）PLAN。 |
| [phases/PHASE_235_meeting_types_db_WORKLOG.md](process/phases/PHASE_235_meeting_types_db_WORKLOG.md) | Phase 235: 同 WORKLOG。 |
| [phases/PHASE_235_meeting_types_db_REPORT.md](process/phases/PHASE_235_meeting_types_db_REPORT.md) | Phase 235: 同 REPORT。 |
| [phases/PHASE_236_import_team_minutes_PLAN.md](process/phases/PHASE_236_import_team_minutes_PLAN.md) | Phase 236: import-team-minutes（SPEC-018 Phase B）PLAN。 |
| [phases/PHASE_236_import_team_minutes_WORKLOG.md](process/phases/PHASE_236_import_team_minutes_WORKLOG.md) | Phase 236: 同 WORKLOG。 |
| [phases/PHASE_236_import_team_minutes_REPORT.md](process/phases/PHASE_236_import_team_minutes_REPORT.md) | Phase 236: 同 REPORT。 |
| [phases/PHASE_237_meetings_api_filters_PLAN.md](process/phases/PHASE_237_meetings_api_filters_PLAN.md) | Phase 237: Meetings API 種別フィルタ（SPEC-018 Phase C）PLAN。 |
| [phases/PHASE_237_meetings_api_filters_WORKLOG.md](process/phases/PHASE_237_meetings_api_filters_WORKLOG.md) | Phase 237: 同 WORKLOG。 |
| [phases/PHASE_237_meetings_api_filters_REPORT.md](process/phases/PHASE_237_meetings_api_filters_REPORT.md) | Phase 237: 同 REPORT。 |
| [phases/PHASE_238_meetings_list_ui_PLAN.md](process/phases/PHASE_238_meetings_list_ui_PLAN.md) | Phase 238: MeetingsList UI 種別対応（SPEC-018 Phase D）PLAN。 |
| [phases/PHASE_238_meetings_list_ui_WORKLOG.md](process/phases/PHASE_238_meetings_list_ui_WORKLOG.md) | Phase 238: 同 WORKLOG。 |
| [phases/PHASE_238_meetings_list_ui_REPORT.md](process/phases/PHASE_238_meetings_list_ui_REPORT.md) | Phase 238: 同 REPORT。 |
| [phases/PHASE_239_team_meeting_docs_sync_PLAN.md](process/phases/PHASE_239_team_meeting_docs_sync_PLAN.md) | Phase 239: チームMTG docs 同期（SPEC-018 Phase E）PLAN。 |
| [phases/PHASE_239_team_meeting_docs_sync_WORKLOG.md](process/phases/PHASE_239_team_meeting_docs_sync_WORKLOG.md) | Phase 239: 同 WORKLOG。 |
| [phases/PHASE_239_team_meeting_docs_sync_REPORT.md](process/phases/PHASE_239_team_meeting_docs_sync_REPORT.md) | Phase 239: 同 REPORT。 |
| [phases/PHASE_240_onetoone_multi_session_import_PLAN.md](process/phases/PHASE_240_onetoone_multi_session_import_PLAN.md) | Phase 240: 1to1 マルチセッション import + 一覧共通メモモーダル（SPEC-019 P1・P3）PLAN。 |
| [phases/PHASE_240_onetoone_multi_session_import_WORKLOG.md](process/phases/PHASE_240_onetoone_multi_session_import_WORKLOG.md) | Phase 240: 同 WORKLOG。 |
| [phases/PHASE_240_onetoone_multi_session_import_REPORT.md](process/phases/PHASE_240_onetoone_multi_session_import_REPORT.md) | Phase 240: 同 REPORT。 |
| [phases/PHASE_241_sonae_poc_proposal_sync_PLAN.md](process/phases/PHASE_241_sonae_poc_proposal_sync_PLAN.md) | Phase 241: SONAE PoC 提案同期 PLAN。 |
| [phases/PHASE_241_sonae_poc_proposal_sync_WORKLOG.md](process/phases/PHASE_241_sonae_poc_proposal_sync_WORKLOG.md) | Phase 241: 同 WORKLOG。 |
| [phases/PHASE_241_sonae_poc_proposal_sync_REPORT.md](process/phases/PHASE_241_sonae_poc_proposal_sync_REPORT.md) | Phase 241: 同 REPORT。 |
| [phases/PHASE_243_sonae_requirements_wall_bounce_PLAN.md](process/phases/PHASE_243_sonae_requirements_wall_bounce_PLAN.md) | Phase 243: SONAE 壁打ち要件 SSOT 反映 PLAN。 |
| [phases/PHASE_243_sonae_requirements_wall_bounce_WORKLOG.md](process/phases/PHASE_243_sonae_requirements_wall_bounce_WORKLOG.md) | Phase 243: 同 WORKLOG。 |
| [phases/PHASE_243_sonae_requirements_wall_bounce_REPORT.md](process/phases/PHASE_243_sonae_requirements_wall_bounce_REPORT.md) | Phase 243: 同 REPORT。 |
| [phases/PHASE_242_sonae_p1_db_foundation_PLAN.md](process/phases/PHASE_242_sonae_p1_db_foundation_PLAN.md) | Phase 242: SONAE P1 DB 基盤 PLAN。 |
| [phases/PHASE_242_sonae_p1_db_foundation_WORKLOG.md](process/phases/PHASE_242_sonae_p1_db_foundation_WORKLOG.md) | Phase 242: 同 WORKLOG。 |
| [phases/PHASE_242_sonae_p1_db_foundation_REPORT.md](process/phases/PHASE_242_sonae_p1_db_foundation_REPORT.md) | Phase 242: 同 REPORT。 |
| [phases/PHASE_244_sonae_roster_core_PLAN.md](process/phases/PHASE_244_sonae_roster_core_PLAN.md) | Phase 244: SONAE Roster Core（名簿 API・CSV・閾値マスタ）PLAN。 |
| [phases/PHASE_244_sonae_roster_core_WORKLOG.md](process/phases/PHASE_244_sonae_roster_core_WORKLOG.md) | Phase 244: 同 WORKLOG。 |
| [phases/PHASE_244_sonae_roster_core_REPORT.md](process/phases/PHASE_244_sonae_roster_core_REPORT.md) | Phase 244: 同 REPORT。 |
| [phases/PHASE_245_sonae_line_integration_PLAN.md](process/phases/PHASE_245_sonae_line_integration_PLAN.md) | Phase 245: SONAE LINE 連携 PLAN。 |
| [phases/PHASE_245_sonae_line_integration_WORKLOG.md](process/phases/PHASE_245_sonae_line_integration_WORKLOG.md) | Phase 245: 同 WORKLOG。 |
| [phases/PHASE_245_sonae_line_integration_REPORT.md](process/phases/PHASE_245_sonae_line_integration_REPORT.md) | Phase 245: 同 REPORT。 |
| [phases/PHASE_249_sonae_jma_fetch_PLAN.md](process/phases/PHASE_249_sonae_jma_fetch_PLAN.md) | Phase 249: SONAE JMA 取得基盤 PLAN。 |
| [phases/PHASE_249_sonae_jma_fetch_WORKLOG.md](process/phases/PHASE_249_sonae_jma_fetch_WORKLOG.md) | Phase 249: 同 WORKLOG。 |
| [phases/PHASE_249_sonae_jma_fetch_REPORT.md](process/phases/PHASE_249_sonae_jma_fetch_REPORT.md) | Phase 249: 同 REPORT。 |
| [phases/PHASE_250_sonae_jma_ingest_PLAN.md](process/phases/PHASE_250_sonae_jma_ingest_PLAN.md) | Phase 250: SONAE JMA Normalizer + Ingest PLAN。 |
| [phases/PHASE_250_sonae_jma_ingest_WORKLOG.md](process/phases/PHASE_250_sonae_jma_ingest_WORKLOG.md) | Phase 250: 同 WORKLOG。 |
| [phases/PHASE_250_sonae_jma_ingest_REPORT.md](process/phases/PHASE_250_sonae_jma_ingest_REPORT.md) | Phase 250: 同 REPORT。 |
| [phases/PHASE_251_sonae_alert_auto_dispatch_PLAN.md](process/phases/PHASE_251_sonae_alert_auto_dispatch_PLAN.md) | Phase 251: SONAE 発報条件 + 自動発報 PLAN。 |
| [phases/PHASE_251_sonae_alert_auto_dispatch_WORKLOG.md](process/phases/PHASE_251_sonae_alert_auto_dispatch_WORKLOG.md) | Phase 251: 同 WORKLOG。 |
| [phases/PHASE_251_sonae_alert_auto_dispatch_REPORT.md](process/phases/PHASE_251_sonae_alert_auto_dispatch_REPORT.md) | Phase 251: 同 REPORT。 |
| [phases/PHASE_252_sonae_poc_runbook_PLAN.md](process/phases/PHASE_252_sonae_poc_runbook_PLAN.md) | Phase 252: SONAE PoC Runbook PLAN。 |
| [phases/PHASE_252_sonae_poc_runbook_WORKLOG.md](process/phases/PHASE_252_sonae_poc_runbook_WORKLOG.md) | Phase 252: 同 WORKLOG。 |
| [phases/PHASE_252_sonae_poc_runbook_REPORT.md](process/phases/PHASE_252_sonae_poc_runbook_REPORT.md) | Phase 252: 同 REPORT。 |
| [phases/PHASE_253_threebiz_religo_main_speaker_prep_PLAN.md](process/phases/PHASE_253_threebiz_religo_main_speaker_prep_PLAN.md) | Phase 253: スリーバイス 2026-06-30 Religo共有 メインスピーカー準備 PLAN。 |
| [phases/PHASE_253_threebiz_religo_main_speaker_prep_WORKLOG.md](process/phases/PHASE_253_threebiz_religo_main_speaker_prep_WORKLOG.md) | Phase 253: 同 WORKLOG。 |
| [phases/PHASE_253_threebiz_religo_main_speaker_prep_REPORT.md](process/phases/PHASE_253_threebiz_religo_main_speaker_prep_REPORT.md) | Phase 253: 同 REPORT。 |
| [phases/PHASE_254_takemura_yuji_onode_121_PLAN.md](process/phases/PHASE_254_takemura_yuji_onode_121_PLAN.md) | Phase 254: 竹村裕司 第1回121 Zoom要約反映（ONODE／チアプリント）PLAN。 |
| [phases/PHASE_254_takemura_yuji_onode_121_WORKLOG.md](process/phases/PHASE_254_takemura_yuji_onode_121_WORKLOG.md) | Phase 254: 同 WORKLOG。 |
| [phases/PHASE_254_takemura_yuji_onode_121_REPORT.md](process/phases/PHASE_254_takemura_yuji_onode_121_REPORT.md) | Phase 254: 同 REPORT。 |
| [phases/PHASE_255_kimura_kengo_second_121_PLAN.md](process/phases/PHASE_255_kimura_kengo_second_121_PLAN.md) | Phase 255: 木村健悟 第2回121 Zoom要約反映（ハート・プランニング／Tシャツプリント・Religo・社内システム相談）PLAN。 |
| [phases/PHASE_255_kimura_kengo_second_121_WORKLOG.md](process/phases/PHASE_255_kimura_kengo_second_121_WORKLOG.md) | Phase 255: 同 WORKLOG。 |
| [phases/PHASE_255_kimura_kengo_second_121_REPORT.md](process/phases/PHASE_255_kimura_kengo_second_121_REPORT.md) | Phase 255: 同 REPORT。 |
| [phases/PHASE_256_ohta_issei_121_PLAN.md](process/phases/PHASE_256_ohta_issei_121_PLAN.md) | Phase 256: 太田一誠 第1回121 Zoom要約反映（ファインバブル／雑につなぐ相互紹介）PLAN。 |
| [phases/PHASE_256_ohta_issei_121_WORKLOG.md](process/phases/PHASE_256_ohta_issei_121_WORKLOG.md) | Phase 256: 同 WORKLOG。 |
| [phases/PHASE_256_ohta_issei_121_REPORT.md](process/phases/PHASE_256_ohta_issei_121_REPORT.md) | Phase 256: 同 REPORT。 |
| [phases/PHASE_257_gunji_atsuya_first_121_PLAN.md](process/phases/PHASE_257_gunji_atsuya_first_121_PLAN.md) | Phase 257: 軍司敦哉 第1回121 Zoom要約反映（Conduct／LINE公式アカウント運用代行・AIチャットボット協業）PLAN。 |
| [phases/PHASE_257_gunji_atsuya_first_121_WORKLOG.md](process/phases/PHASE_257_gunji_atsuya_first_121_WORKLOG.md) | Phase 257: 同 WORKLOG。 |
| [phases/PHASE_257_gunji_atsuya_first_121_REPORT.md](process/phases/PHASE_257_gunji_atsuya_first_121_REPORT.md) | Phase 257: 同 REPORT。 |
| [phases/PHASE_258_gunji_atsuya_second_121_PLAN.md](process/phases/PHASE_258_gunji_atsuya_second_121_PLAN.md) | Phase 258: 軍司敦哉 第2回121 Zoom要約反映（リンクアットジャパン／Lステップ + AIチャットボット提案）PLAN。 |
| [phases/PHASE_258_gunji_atsuya_second_121_WORKLOG.md](process/phases/PHASE_258_gunji_atsuya_second_121_WORKLOG.md) | Phase 258: 同 WORKLOG。 |
| [phases/PHASE_258_gunji_atsuya_second_121_REPORT.md](process/phases/PHASE_258_gunji_atsuya_second_121_REPORT.md) | Phase 258: 同 REPORT。 |
| [phases/PHASE_259_takatsuki_yuuka_121_PLAN.md](process/phases/PHASE_259_takatsuki_yuuka_121_PLAN.md) | Phase 259: 髙月佑果 第1回121 Zoom要約反映（イートムラボ／ロジカルクッキング・包丁の持ち方レッスン）PLAN。 |
| [phases/PHASE_259_takatsuki_yuuka_121_WORKLOG.md](process/phases/PHASE_259_takatsuki_yuuka_121_WORKLOG.md) | Phase 259: 同 WORKLOG。 |
| [phases/PHASE_259_takatsuki_yuuka_121_REPORT.md](process/phases/PHASE_259_takatsuki_yuuka_121_REPORT.md) | Phase 259: 同 REPORT。 |
| [phases/PHASE_260_tabuchi_kyohei_121_PLAN.md](process/phases/PHASE_260_tabuchi_kyohei_121_PLAN.md) | Phase 260: 田渕恭平 第1回121 Zoom要約反映（田渕石材／庵治石・令和の新石器時代）PLAN。 |
| [phases/PHASE_260_tabuchi_kyohei_121_WORKLOG.md](process/phases/PHASE_260_tabuchi_kyohei_121_WORKLOG.md) | Phase 260: 同 WORKLOG。 |
| [phases/PHASE_260_tabuchi_kyohei_121_REPORT.md](process/phases/PHASE_260_tabuchi_kyohei_121_REPORT.md) | Phase 260: 同 REPORT。 |
| [phases/PHASE_261_kadomatsu_naoyuki_121_PLAN.md](process/phases/PHASE_261_kadomatsu_naoyuki_121_PLAN.md) | Phase 261: 門松直幸 初回121事前準備（株式会社サイクス／社外情シス担当・同業協業）PLAN。 |
| [phases/PHASE_261_kadomatsu_naoyuki_121_WORKLOG.md](process/phases/PHASE_261_kadomatsu_naoyuki_121_WORKLOG.md) | Phase 261: 同 WORKLOG。 |
| [phases/PHASE_261_kadomatsu_naoyuki_121_REPORT.md](process/phases/PHASE_261_kadomatsu_naoyuki_121_REPORT.md) | Phase 261: 同 REPORT。 |
| [phases/PHASE_262_auth_boundary_hardening_PLAN.md](process/phases/PHASE_262_auth_boundary_hardening_PLAN.md) | Phase 262: Auth Boundary Hardening（SPEC-020 Phase A・sanctum 化）PLAN。 |
| [phases/PHASE_262_auth_boundary_hardening_WORKLOG.md](process/phases/PHASE_262_auth_boundary_hardening_WORKLOG.md) | Phase 262: 同 WORKLOG。 |
| [phases/PHASE_262_auth_boundary_hardening_REPORT.md](process/phases/PHASE_262_auth_boundary_hardening_REPORT.md) | Phase 262: 同 REPORT。 |
| [phases/PHASE_263_owner_enforcement_PLAN.md](process/phases/PHASE_263_owner_enforcement_PLAN.md) | Phase 263: Owner Enforcement（SPEC-020 Phase B・owner サーバ固定/route model 403）PLAN。 |
| [phases/PHASE_263_owner_enforcement_WORKLOG.md](process/phases/PHASE_263_owner_enforcement_WORKLOG.md) | Phase 263: 同 WORKLOG。 |
| [phases/PHASE_263_owner_enforcement_REPORT.md](process/phases/PHASE_263_owner_enforcement_REPORT.md) | Phase 263: 同 REPORT。 |
| [phases/PHASE_264_admin_role_enforcement_PLAN.md](process/phases/PHASE_264_admin_role_enforcement_PLAN.md) | Phase 264: Admin API Role Enforcement（SPEC-020 Phase C・編集系 admin 限定）PLAN。 |
| [phases/PHASE_264_admin_role_enforcement_WORKLOG.md](process/phases/PHASE_264_admin_role_enforcement_WORKLOG.md) | Phase 264: 同 WORKLOG。 |
| [phases/PHASE_264_admin_role_enforcement_REPORT.md](process/phases/PHASE_264_admin_role_enforcement_REPORT.md) | Phase 264: 同 REPORT。 |
| [phases/PHASE_265_member_ui_separation_PLAN.md](process/phases/PHASE_265_member_ui_separation_PLAN.md) | Phase 265: Member UI Separation（SPEC-020 Phase D・role で UI 分離）PLAN。 |
| [phases/PHASE_265_member_ui_separation_WORKLOG.md](process/phases/PHASE_265_member_ui_separation_WORKLOG.md) | Phase 265: 同 WORKLOG。 |
| [phases/PHASE_265_member_ui_separation_REPORT.md](process/phases/PHASE_265_member_ui_separation_REPORT.md) | Phase 265: 同 REPORT。 |
| [phases/PHASE_266_onboarding_preparation_PLAN.md](process/phases/PHASE_266_onboarding_preparation_PLAN.md) | Phase 266: Onboarding Preparation（SPEC-020 Phase E・自己登録方式確定）PLAN。 |
| [phases/PHASE_266_onboarding_preparation_WORKLOG.md](process/phases/PHASE_266_onboarding_preparation_WORKLOG.md) | Phase 266: 同 WORKLOG。 |
| [phases/PHASE_266_onboarding_preparation_REPORT.md](process/phases/PHASE_266_onboarding_preparation_REPORT.md) | Phase 266: 同 REPORT。 |
| [phases/PHASE_267_onetoone_minutes_mvp_PLAN.md](process/phases/PHASE_267_onetoone_minutes_mvp_PLAN.md) | Phase 267: 1to1 Minutes MVP（SPEC-020 Phase F・コピペ → notes 保存・owner 本人固定）PLAN。 |
| [phases/PHASE_267_onetoone_minutes_mvp_WORKLOG.md](process/phases/PHASE_267_onetoone_minutes_mvp_WORKLOG.md) | Phase 267: 同 WORKLOG。 |
| [phases/PHASE_267_onetoone_minutes_mvp_REPORT.md](process/phases/PHASE_267_onetoone_minutes_mvp_REPORT.md) | Phase 267: 同 REPORT。 |
| [phases/PHASE_268_remove_global_owner_selector_PLAN.md](process/phases/PHASE_268_remove_global_owner_selector_PLAN.md) | Phase 268: グローバル Owner セレクタ廃止（ログインユーザー固定）PLAN。 |
| [phases/PHASE_268_remove_global_owner_selector_WORKLOG.md](process/phases/PHASE_268_remove_global_owner_selector_WORKLOG.md) | Phase 268: 同 WORKLOG。 |
| [phases/PHASE_268_remove_global_owner_selector_REPORT.md](process/phases/PHASE_268_remove_global_owner_selector_REPORT.md) | Phase 268: 同 REPORT。 |
| [phases/PHASE_269_matsukura_kenji_121_PLAN.md](process/phases/PHASE_269_matsukura_kenji_121_PLAN.md) | Phase 269: 松倉健治 第1回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_269_matsukura_kenji_121_WORKLOG.md](process/phases/PHASE_269_matsukura_kenji_121_WORKLOG.md) | Phase 269: 同 WORKLOG。 |
| [phases/PHASE_269_matsukura_kenji_121_REPORT.md](process/phases/PHASE_269_matsukura_kenji_121_REPORT.md) | Phase 269: 同 REPORT。 |
| [phases/PHASE_270_member_email_drawer_edit_PLAN.md](process/phases/PHASE_270_member_email_drawer_edit_PLAN.md) | Phase 270: メンバー詳細ドロワーからの email インライン編集（Fit&Gap G1 解消）PLAN。 |
| [phases/PHASE_270_member_email_drawer_edit_WORKLOG.md](process/phases/PHASE_270_member_email_drawer_edit_WORKLOG.md) | Phase 270: 同 WORKLOG。 |
| [phases/PHASE_270_member_email_drawer_edit_REPORT.md](process/phases/PHASE_270_member_email_drawer_edit_REPORT.md) | Phase 270: 同 REPORT。 |
| [phases/PHASE_271_member_email_drawer_permission_fix_PLAN.md](process/phases/PHASE_271_member_email_drawer_permission_fix_PLAN.md) | Phase 271: Members ドロワー email 編集の admin 判定安定化 PLAN。 |
| [phases/PHASE_271_member_email_drawer_permission_fix_WORKLOG.md](process/phases/PHASE_271_member_email_drawer_permission_fix_WORKLOG.md) | Phase 271: 同 WORKLOG。 |
| [phases/PHASE_271_member_email_drawer_permission_fix_REPORT.md](process/phases/PHASE_271_member_email_drawer_permission_fix_REPORT.md) | Phase 271: 同 REPORT。 |
| [phases/PHASE_272_tokyo_ne_region_chapter_1to1_PLAN.md](process/phases/PHASE_272_tokyo_ne_region_chapter_1to1_PLAN.md) | Phase 272: 東京 NE リージョン・チャプターマスタシードと 1to1 相手選択 PLAN（SPEC-021）。 |
| [phases/PHASE_272_tokyo_ne_region_chapter_1to1_WORKLOG.md](process/phases/PHASE_272_tokyo_ne_region_chapter_1to1_WORKLOG.md) | Phase 272: 同 WORKLOG。 |
| [phases/PHASE_272_tokyo_ne_region_chapter_1to1_REPORT.md](process/phases/PHASE_272_tokyo_ne_region_chapter_1to1_REPORT.md) | Phase 272: 同 REPORT。 |
| [phases/PHASE_273_weekly_presentation_plain_PLAN.md](process/phases/PHASE_273_weekly_presentation_plain_PLAN.md) | Phase 273: ウィークリープレゼン リテラシ配慮版へ差し替え PLAN（症状型・member 37 weekly_presentation_body）。 |
| [phases/PHASE_273_weekly_presentation_plain_WORKLOG.md](process/phases/PHASE_273_weekly_presentation_plain_WORKLOG.md) | Phase 273: 同 WORKLOG。 |
| [phases/PHASE_273_weekly_presentation_plain_REPORT.md](process/phases/PHASE_273_weekly_presentation_plain_REPORT.md) | Phase 273: 同 REPORT。 |
| （必要に応じて PHASE_<内容>_PLAN.md 等を追加） | |
| [phases/PHASE_120_1TO1_DB_REGISTRATION_PLAN.md](process/phases/PHASE_120_1TO1_DB_REGISTRATION_PLAN.md) | Phase 120: 1to1議事録のDB登録 PLAN。 |
| [phases/PHASE_120_1TO1_DB_REGISTRATION_WORKLOG.md](process/phases/PHASE_120_1TO1_DB_REGISTRATION_WORKLOG.md) | Phase 120: 1to1議事録のDB登録 WORKLOG。 |
| [phases/PHASE_120_1TO1_DB_REGISTRATION_REPORT.md](process/phases/PHASE_120_1TO1_DB_REGISTRATION_REPORT.md) | Phase 120: 1to1議事録のDB登録 REPORT。 |
| [phases/PHASE_131_1TO1_DB_REGISTRATION_FOLLOWUP_PLAN.md](process/phases/PHASE_131_1TO1_DB_REGISTRATION_FOLLOWUP_PLAN.md) | Phase 131: 1to1議事録のDB登録フォローアップ PLAN。 |
| [phases/PHASE_131_1TO1_DB_REGISTRATION_FOLLOWUP_WORKLOG.md](process/phases/PHASE_131_1TO1_DB_REGISTRATION_FOLLOWUP_WORKLOG.md) | Phase 131: 1to1議事録のDB登録フォローアップ WORKLOG。 |
| [phases/PHASE_131_1TO1_DB_REGISTRATION_FOLLOWUP_REPORT.md](process/phases/PHASE_131_1TO1_DB_REGISTRATION_FOLLOWUP_REPORT.md) | Phase 131: 1to1議事録のDB登録フォローアップ REPORT。 |
| [phases/PHASE_132_CROSS_CHAPTER_WORKSPACE_CORRECTION_PLAN.md](process/phases/PHASE_132_CROSS_CHAPTER_WORKSPACE_CORRECTION_PLAN.md) | Phase 132: 他チャプター1to1相手の所属補正 PLAN。 |
| [phases/PHASE_132_CROSS_CHAPTER_WORKSPACE_CORRECTION_WORKLOG.md](process/phases/PHASE_132_CROSS_CHAPTER_WORKSPACE_CORRECTION_WORKLOG.md) | Phase 132: 他チャプター1to1相手の所属補正 WORKLOG。 |
| [phases/PHASE_132_CROSS_CHAPTER_WORKSPACE_CORRECTION_REPORT.md](process/phases/PHASE_132_CROSS_CHAPTER_WORKSPACE_CORRECTION_REPORT.md) | Phase 132: 他チャプター1to1相手の所属補正 REPORT。 |
| [phases/PHASE_133_TSUJI_TRESTELLA_WORKSPACE_CORRECTION_PLAN.md](process/phases/PHASE_133_TSUJI_TRESTELLA_WORKSPACE_CORRECTION_PLAN.md) | Phase 133: 辻亮さん所属チャプター補正 PLAN。 |
| [phases/PHASE_133_TSUJI_TRESTELLA_WORKSPACE_CORRECTION_WORKLOG.md](process/phases/PHASE_133_TSUJI_TRESTELLA_WORKSPACE_CORRECTION_WORKLOG.md) | Phase 133: 辻亮さん所属チャプター補正 WORKLOG。 |
| [phases/PHASE_133_TSUJI_TRESTELLA_WORKSPACE_CORRECTION_REPORT.md](process/phases/PHASE_133_TSUJI_TRESTELLA_WORKSPACE_CORRECTION_REPORT.md) | Phase 133: 辻亮さん所属チャプター補正 REPORT。 |
| [phases/PHASE_134_MITARAI_FUDOTECH_1TO1_PREP_PLAN.md](process/phases/PHASE_134_MITARAI_FUDOTECH_1TO1_PREP_PLAN.md) | Phase 134: 御手洗さん 1to1 事前準備 PLAN。 |
| [phases/PHASE_134_MITARAI_FUDOTECH_1TO1_PREP_WORKLOG.md](process/phases/PHASE_134_MITARAI_FUDOTECH_1TO1_PREP_WORKLOG.md) | Phase 134: 御手洗さん 1to1 事前準備 WORKLOG。 |
| [phases/PHASE_134_MITARAI_FUDOTECH_1TO1_PREP_REPORT.md](process/phases/PHASE_134_MITARAI_FUDOTECH_1TO1_PREP_REPORT.md) | Phase 134: 御手洗さん 1to1 事前準備 REPORT。 |
| [phases/PHASE_135_MITARAI_FUDOTECH_1TO1_MINUTES_PLAN.md](process/phases/PHASE_135_MITARAI_FUDOTECH_1TO1_MINUTES_PLAN.md) | Phase 135: 御手洗さん 1to1 実施後議事録 PLAN。 |
| [phases/PHASE_135_MITARAI_FUDOTECH_1TO1_MINUTES_WORKLOG.md](process/phases/PHASE_135_MITARAI_FUDOTECH_1TO1_MINUTES_WORKLOG.md) | Phase 135: 御手洗さん 1to1 実施後議事録 WORKLOG。 |
| [phases/PHASE_135_MITARAI_FUDOTECH_1TO1_MINUTES_REPORT.md](process/phases/PHASE_135_MITARAI_FUDOTECH_1TO1_MINUTES_REPORT.md) | Phase 135: 御手洗さん 1to1 実施後議事録 REPORT。 |
| [phases/PHASE_136_MITARAI_FUDOTECH_1TO1_DB_REGISTRATION_PLAN.md](process/phases/PHASE_136_MITARAI_FUDOTECH_1TO1_DB_REGISTRATION_PLAN.md) | Phase 136: 御手洗さん 1to1 DB登録 + 西岡さん紹介進行記録 PLAN。 |
| [phases/PHASE_136_MITARAI_FUDOTECH_1TO1_DB_REGISTRATION_WORKLOG.md](process/phases/PHASE_136_MITARAI_FUDOTECH_1TO1_DB_REGISTRATION_WORKLOG.md) | Phase 136: 御手洗さん 1to1 DB登録 + 西岡さん紹介進行記録 WORKLOG。 |
| [phases/PHASE_136_MITARAI_FUDOTECH_1TO1_DB_REGISTRATION_REPORT.md](process/phases/PHASE_136_MITARAI_FUDOTECH_1TO1_DB_REGISTRATION_REPORT.md) | Phase 136: 御手洗さん 1to1 DB登録 + 西岡さん紹介進行記録 REPORT。 |
| [phases/PHASE_138_BNI_ENTRY_DESIGN_PLAN.md](process/phases/PHASE_138_BNI_ENTRY_DESIGN_PLAN.md) | Phase 138: Living Document §10.3 入口設計追記 PLAN。 |
| [phases/PHASE_138_BNI_ENTRY_DESIGN_WORKLOG.md](process/phases/PHASE_138_BNI_ENTRY_DESIGN_WORKLOG.md) | Phase 138: Living Document §10.3 入口設計追記 WORKLOG。 |
| [phases/PHASE_138_BNI_ENTRY_DESIGN_REPORT.md](process/phases/PHASE_138_BNI_ENTRY_DESIGN_REPORT.md) | Phase 138: Living Document §10.3 入口設計追記 REPORT。 |
| [phases/PHASE_139_BNI_WEEKLY_EXPERIMENT_CYCLE_PLAN.md](process/phases/PHASE_139_BNI_WEEKLY_EXPERIMENT_CYCLE_PLAN.md) | Phase 139: Living Document §10.7 今週の実験サイクル PLAN。 |
| [phases/PHASE_139_BNI_WEEKLY_EXPERIMENT_CYCLE_WORKLOG.md](process/phases/PHASE_139_BNI_WEEKLY_EXPERIMENT_CYCLE_WORKLOG.md) | Phase 139: Living Document §10.7 今週の実験サイクル WORKLOG。 |
| [phases/PHASE_139_BNI_WEEKLY_EXPERIMENT_CYCLE_REPORT.md](process/phases/PHASE_139_BNI_WEEKLY_EXPERIMENT_CYCLE_REPORT.md) | Phase 139: Living Document §10.7 今週の実験サイクル REPORT。 |
| [phases/PHASE_121_CROSS_CHAPTER_MEMBER_WORKSPACE_BACKFILL_PLAN.md](process/phases/PHASE_121_CROSS_CHAPTER_MEMBER_WORKSPACE_BACKFILL_PLAN.md) | Phase 121: チャプター外1to1相手の所属チャプター補正 PLAN。 |
| [phases/PHASE_121_CROSS_CHAPTER_MEMBER_WORKSPACE_BACKFILL_WORKLOG.md](process/phases/PHASE_121_CROSS_CHAPTER_MEMBER_WORKSPACE_BACKFILL_WORKLOG.md) | Phase 121: チャプター外1to1相手の所属チャプター補正 WORKLOG。 |
| [phases/PHASE_121_CROSS_CHAPTER_MEMBER_WORKSPACE_BACKFILL_REPORT.md](process/phases/PHASE_121_CROSS_CHAPTER_MEMBER_WORKSPACE_BACKFILL_REPORT.md) | Phase 121: チャプター外1to1相手の所属チャプター補正 REPORT。 |
| [phases/PHASE_122_REFERRAL_SPEC009_DATAMODEL_PLAN.md](process/phases/PHASE_122_REFERRAL_SPEC009_DATAMODEL_PLAN.md) | Phase 122: SPEC-009 製品既定 + DATA_MODEL（internal_referrals）PLAN。 |
| [phases/PHASE_122_REFERRAL_SPEC009_DATAMODEL_WORKLOG.md](process/phases/PHASE_122_REFERRAL_SPEC009_DATAMODEL_WORKLOG.md) | Phase 122: 同 WORKLOG。 |
| [phases/PHASE_123_REFERRAL_API_IMPLEMENT_PLAN.md](process/phases/PHASE_123_REFERRAL_API_IMPLEMENT_PLAN.md) | Phase 123: SPEC-009 リファーラル API・マイグレーション PLAN。 |
| [phases/PHASE_123_REFERRAL_API_IMPLEMENT_WORKLOG.md](process/phases/PHASE_123_REFERRAL_API_IMPLEMENT_WORKLOG.md) | Phase 123: 同 WORKLOG。 |
| [phases/PHASE_123_REFERRAL_API_IMPLEMENT_REPORT.md](process/phases/PHASE_123_REFERRAL_API_IMPLEMENT_REPORT.md) | Phase 123: 同 REPORT。 |
| [phases/PHASE_124_BO_OWNER_AUTO_INCLUDE_PLAN.md](process/phases/PHASE_124_BO_OWNER_AUTO_INCLUDE_PLAN.md) | Phase 124: Connections BO 保存時 Owner を BO1 に自動追加 PLAN。 |
| [phases/PHASE_124_BO_OWNER_AUTO_INCLUDE_WORKLOG.md](process/phases/PHASE_124_BO_OWNER_AUTO_INCLUDE_WORKLOG.md) | Phase 124: 同 WORKLOG。 |
| [phases/PHASE_124_BO_OWNER_AUTO_INCLUDE_REPORT.md](process/phases/PHASE_124_BO_OWNER_AUTO_INCLUDE_REPORT.md) | Phase 124: 同 REPORT。 |
| [phases/PHASE_125_CONTACT_CHANNELS_SUMMARY_LITE_PLAN.md](process/phases/PHASE_125_CONTACT_CHANNELS_SUMMARY_LITE_PLAN.md) | Phase 125: summary_lite に BO/1to1/メモの最終日時 PLAN。 |
| [phases/PHASE_125_CONTACT_CHANNELS_SUMMARY_LITE_WORKLOG.md](process/phases/PHASE_125_CONTACT_CHANNELS_SUMMARY_LITE_WORKLOG.md) | Phase 125: 同 WORKLOG。 |
| [phases/PHASE_125_CONTACT_CHANNELS_SUMMARY_LITE_REPORT.md](process/phases/PHASE_125_CONTACT_CHANNELS_SUMMARY_LITE_REPORT.md) | Phase 125: 同 REPORT。 |
| [phases/PHASE_126_AUTH_SPEC010_OWNER_BINDING_PLAN.md](process/phases/PHASE_126_AUTH_SPEC010_OWNER_BINDING_PLAN.md) | Phase 126: SPEC-010 ログインと Owner 紐づけ要件の Registry 同期・**active** 化 PLAN。 |
| [phases/PHASE_126_AUTH_SPEC010_OWNER_BINDING_WORKLOG.md](process/phases/PHASE_126_AUTH_SPEC010_OWNER_BINDING_WORKLOG.md) | Phase 126: 同 WORKLOG。 |
| [phases/PHASE_126_AUTH_SPEC010_OWNER_BINDING_REPORT.md](process/phases/PHASE_126_AUTH_SPEC010_OWNER_BINDING_REPORT.md) | Phase 126: 同 REPORT。 |
| [phases/PHASE_147_AUTH_REGISTRATION_EMAIL_PLAN.md](process/phases/PHASE_147_AUTH_REGISTRATION_EMAIL_PLAN.md) | Phase 147: SPEC-011 初回登録 — 確認コードメール送信要件 PLAN。 |
| [phases/PHASE_147_AUTH_REGISTRATION_EMAIL_WORKLOG.md](process/phases/PHASE_147_AUTH_REGISTRATION_EMAIL_WORKLOG.md) | Phase 147: 同 WORKLOG。 |
| [phases/PHASE_147_AUTH_REGISTRATION_EMAIL_REPORT.md](process/phases/PHASE_147_AUTH_REGISTRATION_EMAIL_REPORT.md) | Phase 147: 同 REPORT。 |
| [phases/PHASE_148_AUTH_REGISTRATION_EMAIL_PLAN.md](process/phases/PHASE_148_AUTH_REGISTRATION_EMAIL_PLAN.md) | Phase 148: SPEC-011 確認コードメール送信 implement PLAN。 |
| [phases/PHASE_148_AUTH_REGISTRATION_EMAIL_WORKLOG.md](process/phases/PHASE_148_AUTH_REGISTRATION_EMAIL_WORKLOG.md) | Phase 148: 同 WORKLOG。 |
| [phases/PHASE_148_AUTH_REGISTRATION_EMAIL_REPORT.md](process/phases/PHASE_148_AUTH_REGISTRATION_EMAIL_REPORT.md) | Phase 148: 同 REPORT。 |
| [phases/PHASE_149_REGISTER_UNKNOWN_EMAIL_ERROR_PLAN.md](process/phases/PHASE_149_REGISTER_UNKNOWN_EMAIL_ERROR_PLAN.md) | Phase 149: member 未一致 — 初回登録 422 エラー表示要件 PLAN。 |
| [phases/PHASE_149_REGISTER_UNKNOWN_EMAIL_ERROR_WORKLOG.md](process/phases/PHASE_149_REGISTER_UNKNOWN_EMAIL_ERROR_WORKLOG.md) | Phase 149: 同 WORKLOG。 |
| [phases/PHASE_149_REGISTER_UNKNOWN_EMAIL_ERROR_REPORT.md](process/phases/PHASE_149_REGISTER_UNKNOWN_EMAIL_ERROR_REPORT.md) | Phase 149: 同 REPORT。 |
| [phases/PHASE_150_REGISTER_UNKNOWN_EMAIL_ERROR_PLAN.md](process/phases/PHASE_150_REGISTER_UNKNOWN_EMAIL_ERROR_PLAN.md) | Phase 150: member 未一致 422 implement PLAN。 |
| [phases/PHASE_150_REGISTER_UNKNOWN_EMAIL_ERROR_WORKLOG.md](process/phases/PHASE_150_REGISTER_UNKNOWN_EMAIL_ERROR_WORKLOG.md) | Phase 150: 同 WORKLOG。 |
| [phases/PHASE_150_REGISTER_UNKNOWN_EMAIL_ERROR_REPORT.md](process/phases/PHASE_150_REGISTER_UNKNOWN_EMAIL_ERROR_REPORT.md) | Phase 150: 同 REPORT。 |
| [phases/PHASE_151_ZOOM_ONETOONE_SYNC_REQUIREMENTS_PLAN.md](process/phases/PHASE_151_ZOOM_ONETOONE_SYNC_REQUIREMENTS_PLAN.md) | Phase 151: SPEC-012 Zoom 連携 1to1 予定・実施・要約取り込み 要件整理 PLAN。 |
| [phases/PHASE_151_ZOOM_ONETOONE_SYNC_REQUIREMENTS_WORKLOG.md](process/phases/PHASE_151_ZOOM_ONETOONE_SYNC_REQUIREMENTS_WORKLOG.md) | Phase 151: 同 WORKLOG。 |
| [phases/PHASE_151_ZOOM_ONETOONE_SYNC_REQUIREMENTS_REPORT.md](process/phases/PHASE_151_ZOOM_ONETOONE_SYNC_REQUIREMENTS_REPORT.md) | Phase 151: 同 REPORT。 |
| [phases/PHASE_152_ZOOM_ONETOONE_SYNC_IMPLEMENT_PLAN.md](process/phases/PHASE_152_ZOOM_ONETOONE_SYNC_IMPLEMENT_PLAN.md) | Phase 152: SPEC-012 Zoom 連携 implement（OAuth・取り込み・要約・Webhook）PLAN。 |
| [phases/PHASE_152_ZOOM_ONETOONE_SYNC_IMPLEMENT_WORKLOG.md](process/phases/PHASE_152_ZOOM_ONETOONE_SYNC_IMPLEMENT_WORKLOG.md) | Phase 152: 同 WORKLOG。 |
| [phases/PHASE_152_ZOOM_ONETOONE_SYNC_IMPLEMENT_REPORT.md](process/phases/PHASE_152_ZOOM_ONETOONE_SYNC_IMPLEMENT_REPORT.md) | Phase 152: 同 REPORT。 |
| [phases/PHASE_153_ZOOM_INTEGRATION_SETUP_DOC_PLAN.md](process/phases/PHASE_153_ZOOM_INTEGRATION_SETUP_DOC_PLAN.md) | Phase 153: SPEC-012 Zoom 連携 セットアップ・運用手順（Runbook）PLAN。 |
| [phases/PHASE_153_ZOOM_INTEGRATION_SETUP_DOC_WORKLOG.md](process/phases/PHASE_153_ZOOM_INTEGRATION_SETUP_DOC_WORKLOG.md) | Phase 153: 同 WORKLOG。 |
| [phases/PHASE_153_ZOOM_INTEGRATION_SETUP_DOC_REPORT.md](process/phases/PHASE_153_ZOOM_INTEGRATION_SETUP_DOC_REPORT.md) | Phase 153: 同 REPORT。 |
| [phases/PHASE_154_ZOOM_PER_USER_ACCESS_PLAN.md](process/phases/PHASE_154_ZOOM_PER_USER_ACCESS_PLAN.md) | Phase 154: Zoom アクセスをユーザー単位（auth:sanctum）PLAN/WORKLOG/REPORT。 |
| [phases/PHASE_189_ZOOM_USER_CREDENTIALS_PLAN.md](process/phases/PHASE_189_ZOOM_USER_CREDENTIALS_PLAN.md) | Phase 189: Zoom ユーザー資格情報（BYO app credentials・暗号化）PLAN。 |
| [phases/PHASE_189_ZOOM_USER_CREDENTIALS_WORKLOG.md](process/phases/PHASE_189_ZOOM_USER_CREDENTIALS_WORKLOG.md) | Phase 189: 同 WORKLOG。 |
| [phases/PHASE_189_ZOOM_USER_CREDENTIALS_REPORT.md](process/phases/PHASE_189_ZOOM_USER_CREDENTIALS_REPORT.md) | Phase 189: 同 REPORT。 |
| [phases/REFERRAL_SUGGESTION_PHASE_ROADMAP.md](process/phases/REFERRAL_SUGGESTION_PHASE_ROADMAP.md) | **リファーラル提案 ロードマップ**（190–195・§0.8.6 二経路・§0.8.7 Givers Gain・195 DoD）。 |
| [phases/PHASE_190_REFERRAL_SUGGESTION_MVP_API_PLAN.md](process/phases/PHASE_190_REFERRAL_SUGGESTION_MVP_API_PLAN.md) | Phase 190: リファーラル提案 MVP API（121＋定例会）PLAN。 |
| [phases/PHASE_190_REFERRAL_SUGGESTION_MVP_API_WORKLOG.md](process/phases/PHASE_190_REFERRAL_SUGGESTION_MVP_API_WORKLOG.md) | Phase 190: 同 WORKLOG。 |
| [phases/PHASE_190_REFERRAL_SUGGESTION_MVP_API_REPORT.md](process/phases/PHASE_190_REFERRAL_SUGGESTION_MVP_API_REPORT.md) | Phase 190: 同 REPORT。 |
| [phases/PHASE_191_REFERRAL_SUGGESTION_MVP_UI_PLAN.md](process/phases/PHASE_191_REFERRAL_SUGGESTION_MVP_UI_PLAN.md) | Phase 191: リファーラル提案 MVP UI PLAN。 |
| [phases/PHASE_191_REFERRAL_SUGGESTION_MVP_UI_WORKLOG.md](process/phases/PHASE_191_REFERRAL_SUGGESTION_MVP_UI_WORKLOG.md) | Phase 191: 同 WORKLOG。 |
| [phases/PHASE_191_REFERRAL_SUGGESTION_MVP_UI_REPORT.md](process/phases/PHASE_191_REFERRAL_SUGGESTION_MVP_UI_REPORT.md) | Phase 191: 同 REPORT。 |
| [phases/PHASE_192_REFERRAL_SUGGESTION_REGISTER_STALE_PLAN.md](process/phases/PHASE_192_REFERRAL_SUGGESTION_REGISTER_STALE_PLAN.md) | Phase 192: register-introduction・stale・過去 run PLAN。 |
| [phases/PHASE_192_REFERRAL_SUGGESTION_REGISTER_STALE_WORKLOG.md](process/phases/PHASE_192_REFERRAL_SUGGESTION_REGISTER_STALE_WORKLOG.md) | Phase 192: 同 WORKLOG。 |
| [phases/PHASE_192_REFERRAL_SUGGESTION_REGISTER_STALE_REPORT.md](process/phases/PHASE_192_REFERRAL_SUGGESTION_REGISTER_STALE_REPORT.md) | Phase 192: 同 REPORT。 |
| [phases/PHASE_193_REFERRAL_SUGGESTION_REPORTING_PLAN.md](process/phases/PHASE_193_REFERRAL_SUGGESTION_REPORTING_PLAN.md) | Phase 193: レポート・フィルタ PLAN。 |
| [phases/PHASE_193_REFERRAL_SUGGESTION_REPORTING_WORKLOG.md](process/phases/PHASE_193_REFERRAL_SUGGESTION_REPORTING_WORKLOG.md) | Phase 193: 同 WORKLOG。 |
| [phases/PHASE_193_REFERRAL_SUGGESTION_REPORTING_REPORT.md](process/phases/PHASE_193_REFERRAL_SUGGESTION_REPORTING_REPORT.md) | Phase 193: 同 REPORT。 |
| [phases/PHASE_194_REFERRAL_SUGGESTION_RULES_P2_PLAN.md](process/phases/PHASE_194_REFERRAL_SUGGESTION_RULES_P2_PLAN.md) | Phase 194: ルール前処理 P2 PLAN。 |
| [phases/PHASE_194_REFERRAL_SUGGESTION_RULES_P2_WORKLOG.md](process/phases/PHASE_194_REFERRAL_SUGGESTION_RULES_P2_WORKLOG.md) | Phase 194: 同 WORKLOG。 |
| [phases/PHASE_194_REFERRAL_SUGGESTION_RULES_P2_REPORT.md](process/phases/PHASE_194_REFERRAL_SUGGESTION_RULES_P2_REPORT.md) | Phase 194: 同 REPORT。 |
| [phases/PHASE_195_REFERRAL_SUGGESTION_CROSS_MATCH_PLAN.md](process/phases/PHASE_195_REFERRAL_SUGGESTION_CROSS_MATCH_PLAN.md) | Phase 195: 横断マッチング・共有同意・つなぎ手経由 PLAN。 |
| [phases/PHASE_195_REFERRAL_SUGGESTION_CROSS_MATCH_WORKLOG.md](process/phases/PHASE_195_REFERRAL_SUGGESTION_CROSS_MATCH_WORKLOG.md) | Phase 195: 同 WORKLOG。 |
| [phases/PHASE_195_REFERRAL_SUGGESTION_CROSS_MATCH_REPORT.md](process/phases/PHASE_195_REFERRAL_SUGGESTION_CROSS_MATCH_REPORT.md) | Phase 195: 同 REPORT。 |
| [phases/PHASE_274_referral_connect_copy_PLAN.md](process/phases/PHASE_274_referral_connect_copy_PLAN.md) | Phase 274: リファーラル提案 — 紹介文作成（つなぐ準備・コピペ）PLAN。 |
| [phases/PHASE_274_referral_connect_copy_WORKLOG.md](process/phases/PHASE_274_referral_connect_copy_WORKLOG.md) | Phase 274: 同 WORKLOG。 |
| [phases/PHASE_274_referral_connect_copy_REPORT.md](process/phases/PHASE_274_referral_connect_copy_REPORT.md) | Phase 274: 同 REPORT。 |
| [phases/PHASE_276_referral_suggestion_self_connector_guard_PLAN.md](process/phases/PHASE_276_referral_suggestion_self_connector_guard_PLAN.md) | Phase 276: リファーラル提案 — 自己つなぎ手誤提案ガード PLAN。 |
| [phases/PHASE_276_referral_suggestion_self_connector_guard_WORKLOG.md](process/phases/PHASE_276_referral_suggestion_self_connector_guard_WORKLOG.md) | Phase 276: 同 WORKLOG。 |
| [phases/PHASE_276_referral_suggestion_self_connector_guard_REPORT.md](process/phases/PHASE_276_referral_suggestion_self_connector_guard_REPORT.md) | Phase 276: 同 REPORT。 |
| [phases/PHASE_277_shizuoka_joint_social_roster_requirements_PLAN.md](process/phases/PHASE_277_shizuoka_joint_social_roster_requirements_PLAN.md) | Phase 277: 静岡合同懇親会 参加者名簿要件整理 PLAN。 |
| [phases/PHASE_277_shizuoka_joint_social_roster_requirements_WORKLOG.md](process/phases/PHASE_277_shizuoka_joint_social_roster_requirements_WORKLOG.md) | Phase 277: 同 WORKLOG。 |
| [phases/PHASE_277_shizuoka_joint_social_roster_requirements_REPORT.md](process/phases/PHASE_277_shizuoka_joint_social_roster_requirements_REPORT.md) | Phase 277: 同 REPORT。 |
| [phases/PHASE_278_shizuoka_joint_social_roster_outputs_PLAN.md](process/phases/PHASE_278_shizuoka_joint_social_roster_outputs_PLAN.md) | Phase 278: 静岡合同懇親会 参加者名簿作成 PLAN。 |
| [phases/PHASE_278_shizuoka_joint_social_roster_outputs_WORKLOG.md](process/phases/PHASE_278_shizuoka_joint_social_roster_outputs_WORKLOG.md) | Phase 278: 同 WORKLOG。 |
| [phases/PHASE_278_shizuoka_joint_social_roster_outputs_REPORT.md](process/phases/PHASE_278_shizuoka_joint_social_roster_outputs_REPORT.md) | Phase 278: 同 REPORT。 |
| [phases/PHASE_279_referral_suggestion_force_regenerate_PLAN.md](process/phases/PHASE_279_referral_suggestion_force_regenerate_PLAN.md) | Phase 279: リファーラル提案 — 再生成 force PLAN。 |
| [phases/PHASE_279_referral_suggestion_force_regenerate_WORKLOG.md](process/phases/PHASE_279_referral_suggestion_force_regenerate_WORKLOG.md) | Phase 279: 同 WORKLOG。 |
| [phases/PHASE_279_referral_suggestion_force_regenerate_REPORT.md](process/phases/PHASE_279_referral_suggestion_force_regenerate_REPORT.md) | Phase 279: 同 REPORT。 |
| [phases/PHASE_280_morita_yoshiaki_121_prep_PLAN.md](process/phases/PHASE_280_morita_yoshiaki_121_prep_PLAN.md) | Phase 280: 森田悦章 初回121事前準備 PLAN。 |
| [phases/PHASE_280_morita_yoshiaki_121_prep_WORKLOG.md](process/phases/PHASE_280_morita_yoshiaki_121_prep_WORKLOG.md) | Phase 280: 同 WORKLOG。 |
| [phases/PHASE_280_morita_yoshiaki_121_prep_REPORT.md](process/phases/PHASE_280_morita_yoshiaki_121_prep_REPORT.md) | Phase 280: 同 REPORT。 |
| [phases/PHASE_281_makita_sanako_121_prep_PLAN.md](process/phases/PHASE_281_makita_sanako_121_prep_PLAN.md) | Phase 281: 牧田佐奈子 初回121事前準備 PLAN。 |
| [phases/PHASE_281_makita_sanako_121_prep_WORKLOG.md](process/phases/PHASE_281_makita_sanako_121_prep_WORKLOG.md) | Phase 281: 同 WORKLOG。 |
| [phases/PHASE_281_makita_sanako_121_prep_REPORT.md](process/phases/PHASE_281_makita_sanako_121_prep_REPORT.md) | Phase 281: 同 REPORT。 |
| [phases/PHASE_282_imamura_chie_121_prep_PLAN.md](process/phases/PHASE_282_imamura_chie_121_prep_PLAN.md) | Phase 282: 今村千絵 初回121事前準備 PLAN。 |
| [phases/PHASE_282_imamura_chie_121_prep_WORKLOG.md](process/phases/PHASE_282_imamura_chie_121_prep_WORKLOG.md) | Phase 282: 同 WORKLOG。 |
| [phases/PHASE_282_imamura_chie_121_prep_REPORT.md](process/phases/PHASE_282_imamura_chie_121_prep_REPORT.md) | Phase 282: 同 REPORT。 |
| [phases/PHASE_283_makita_sanako_121_minutes_PLAN.md](process/phases/PHASE_283_makita_sanako_121_minutes_PLAN.md) | Phase 283: 牧田佐奈子 第1回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_283_makita_sanako_121_minutes_WORKLOG.md](process/phases/PHASE_283_makita_sanako_121_minutes_WORKLOG.md) | Phase 283: 同 WORKLOG。 |
| [phases/PHASE_283_makita_sanako_121_minutes_REPORT.md](process/phases/PHASE_283_makita_sanako_121_minutes_REPORT.md) | Phase 283: 同 REPORT。 |
| [phases/PHASE_284_tabuchi_kyohei_121_prep_PLAN.md](process/phases/PHASE_284_tabuchi_kyohei_121_prep_PLAN.md) | Phase 284: 田渕恭平 第2回121事前準備 PLAN。 |
| [phases/PHASE_284_tabuchi_kyohei_121_prep_WORKLOG.md](process/phases/PHASE_284_tabuchi_kyohei_121_prep_WORKLOG.md) | Phase 284: 同 WORKLOG。 |
| [phases/PHASE_284_tabuchi_kyohei_121_prep_REPORT.md](process/phases/PHASE_284_tabuchi_kyohei_121_prep_REPORT.md) | Phase 284: 同 REPORT。 |
| [phases/PHASE_285_nishihara_kaisei_121_second_prep_PLAN.md](process/phases/PHASE_285_nishihara_kaisei_121_second_prep_PLAN.md) | Phase 285: 西原海成 第2回121予定・Zoom要約反映 PLAN。 |
| [phases/PHASE_285_nishihara_kaisei_121_second_prep_WORKLOG.md](process/phases/PHASE_285_nishihara_kaisei_121_second_prep_WORKLOG.md) | Phase 285: 同 WORKLOG。 |
| [phases/PHASE_285_nishihara_kaisei_121_second_prep_REPORT.md](process/phases/PHASE_285_nishihara_kaisei_121_second_prep_REPORT.md) | Phase 285: 同 REPORT。 |
| [phases/PHASE_286_sawada_kosuke_121_prep_PLAN.md](process/phases/PHASE_286_sawada_kosuke_121_prep_PLAN.md) | Phase 286: 澤田行助 初回121事前準備 PLAN。 |
| [phases/PHASE_286_sawada_kosuke_121_prep_WORKLOG.md](process/phases/PHASE_286_sawada_kosuke_121_prep_WORKLOG.md) | Phase 286: 同 WORKLOG。 |
| [phases/PHASE_286_sawada_kosuke_121_prep_REPORT.md](process/phases/PHASE_286_sawada_kosuke_121_prep_REPORT.md) | Phase 286: 同 REPORT。 |
| [phases/PHASE_287_sawada_kosuke_121_minutes_PLAN.md](process/phases/PHASE_287_sawada_kosuke_121_minutes_PLAN.md) | Phase 287: 澤田行助 第1回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_287_sawada_kosuke_121_minutes_WORKLOG.md](process/phases/PHASE_287_sawada_kosuke_121_minutes_WORKLOG.md) | Phase 287: 同 WORKLOG。 |
| [phases/PHASE_287_sawada_kosuke_121_minutes_REPORT.md](process/phases/PHASE_287_sawada_kosuke_121_minutes_REPORT.md) | Phase 287: 同 REPORT。 |
| [phases/PHASE_288_koshiga_toshie_121_prep_PLAN.md](process/phases/PHASE_288_koshiga_toshie_121_prep_PLAN.md) | Phase 288: 越賀淑恵 初回121事前準備 PLAN。 |
| [phases/PHASE_288_koshiga_toshie_121_prep_WORKLOG.md](process/phases/PHASE_288_koshiga_toshie_121_prep_WORKLOG.md) | Phase 288: 同 WORKLOG。 |
| [phases/PHASE_288_koshiga_toshie_121_prep_REPORT.md](process/phases/PHASE_288_koshiga_toshie_121_prep_REPORT.md) | Phase 288: 同 REPORT。 |
| [phases/PHASE_289_koshiga_toshie_121_minutes_PLAN.md](process/phases/PHASE_289_koshiga_toshie_121_minutes_PLAN.md) | Phase 289: 越賀淑恵 第1回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_289_koshiga_toshie_121_minutes_WORKLOG.md](process/phases/PHASE_289_koshiga_toshie_121_minutes_WORKLOG.md) | Phase 289: 同 WORKLOG。 |
| [phases/PHASE_289_koshiga_toshie_121_minutes_REPORT.md](process/phases/PHASE_289_koshiga_toshie_121_minutes_REPORT.md) | Phase 289: 同 REPORT。 |
| [phases/PHASE_290_tabuchi_kyohei_121_second_minutes_PLAN.md](process/phases/PHASE_290_tabuchi_kyohei_121_second_minutes_PLAN.md) | Phase 290: 田渕恭平 第2回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_290_tabuchi_kyohei_121_second_minutes_WORKLOG.md](process/phases/PHASE_290_tabuchi_kyohei_121_second_minutes_WORKLOG.md) | Phase 290: 同 WORKLOG。 |
| [phases/PHASE_290_tabuchi_kyohei_121_second_minutes_REPORT.md](process/phases/PHASE_290_tabuchi_kyohei_121_second_minutes_REPORT.md) | Phase 290: 同 REPORT。 |
| [phases/PHASE_291_konaka_takaaki_121_second_prep_PLAN.md](process/phases/PHASE_291_konaka_takaaki_121_second_prep_PLAN.md) | Phase 291: 小中貴晃 第2回121事前準備（AI使い方の情報交換・tugilo-os）PLAN。 |
| [phases/PHASE_291_konaka_takaaki_121_second_prep_WORKLOG.md](process/phases/PHASE_291_konaka_takaaki_121_second_prep_WORKLOG.md) | Phase 291: 同 WORKLOG。 |
| [phases/PHASE_291_konaka_takaaki_121_second_prep_REPORT.md](process/phases/PHASE_291_konaka_takaaki_121_second_prep_REPORT.md) | Phase 291: 同 REPORT。 |
| [phases/PHASE_292_konaka_takaaki_121_second_minutes_PLAN.md](process/phases/PHASE_292_konaka_takaaki_121_second_minutes_PLAN.md) | Phase 292: 小中貴晃 第2回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_292_konaka_takaaki_121_second_minutes_WORKLOG.md](process/phases/PHASE_292_konaka_takaaki_121_second_minutes_WORKLOG.md) | Phase 292: 同 WORKLOG。 |
| [phases/PHASE_292_konaka_takaaki_121_second_minutes_REPORT.md](process/phases/PHASE_292_konaka_takaaki_121_second_minutes_REPORT.md) | Phase 292: 同 REPORT。 |
| [phases/PHASE_293_izumo_haruko_121_minutes_PLAN.md](process/phases/PHASE_293_izumo_haruko_121_minutes_PLAN.md) | Phase 293: 出雲暖子 第1回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_293_izumo_haruko_121_minutes_WORKLOG.md](process/phases/PHASE_293_izumo_haruko_121_minutes_WORKLOG.md) | Phase 293: 同 WORKLOG。 |
| [phases/PHASE_293_izumo_haruko_121_minutes_REPORT.md](process/phases/PHASE_293_izumo_haruko_121_minutes_REPORT.md) | Phase 293: 同 REPORT。 |
| [phases/PHASE_294_yonezawa_yuka_121_second_prep_PLAN.md](process/phases/PHASE_294_yonezawa_yuka_121_second_prep_PLAN.md) | Phase 294: 米澤侑桂 第2回121事前準備（雷強／みつナビ／協業）PLAN。 |
| [phases/PHASE_294_yonezawa_yuka_121_second_prep_WORKLOG.md](process/phases/PHASE_294_yonezawa_yuka_121_second_prep_WORKLOG.md) | Phase 294: 同 WORKLOG。 |
| [phases/PHASE_294_yonezawa_yuka_121_second_prep_REPORT.md](process/phases/PHASE_294_yonezawa_yuka_121_second_prep_REPORT.md) | Phase 294: 同 REPORT。 |
| [phases/PHASE_295_yonezawa_yuka_121_second_minutes_PLAN.md](process/phases/PHASE_295_yonezawa_yuka_121_second_minutes_PLAN.md) | Phase 295: 米澤侑桂 第2回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_295_yonezawa_yuka_121_second_minutes_WORKLOG.md](process/phases/PHASE_295_yonezawa_yuka_121_second_minutes_WORKLOG.md) | Phase 295: 同 WORKLOG。 |
| [phases/PHASE_295_yonezawa_yuka_121_second_minutes_REPORT.md](process/phases/PHASE_295_yonezawa_yuka_121_second_minutes_REPORT.md) | Phase 295: 同 REPORT。 |
| [phases/PHASE_296_matsushita_yasushi_121_minutes_PLAN.md](process/phases/PHASE_296_matsushita_yasushi_121_minutes_PLAN.md) | Phase 296: 松下靖 第1回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_296_matsushita_yasushi_121_minutes_WORKLOG.md](process/phases/PHASE_296_matsushita_yasushi_121_minutes_WORKLOG.md) | Phase 296: 同 WORKLOG。 |
| [phases/PHASE_296_matsushita_yasushi_121_minutes_REPORT.md](process/phases/PHASE_296_matsushita_yasushi_121_minutes_REPORT.md) | Phase 296: 同 REPORT。 |
| [phases/PHASE_297_nagahashi_mutsumi_121_prep_PLAN.md](process/phases/PHASE_297_nagahashi_mutsumi_121_prep_PLAN.md) | Phase 297: 長橋睦 初回121事前準備 PLAN。 |
| [phases/PHASE_297_nagahashi_mutsumi_121_prep_WORKLOG.md](process/phases/PHASE_297_nagahashi_mutsumi_121_prep_WORKLOG.md) | Phase 297: 同 WORKLOG。 |
| [phases/PHASE_297_nagahashi_mutsumi_121_prep_REPORT.md](process/phases/PHASE_297_nagahashi_mutsumi_121_prep_REPORT.md) | Phase 297: 同 REPORT。 |
| [phases/PHASE_298_urano_kanta_121_minutes_PLAN.md](process/phases/PHASE_298_urano_kanta_121_minutes_PLAN.md) | Phase 298: 浦野歓太 第1回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_298_urano_kanta_121_minutes_WORKLOG.md](process/phases/PHASE_298_urano_kanta_121_minutes_WORKLOG.md) | Phase 298: 同 WORKLOG。 |
| [phases/PHASE_298_urano_kanta_121_minutes_REPORT.md](process/phases/PHASE_298_urano_kanta_121_minutes_REPORT.md) | Phase 298: 同 REPORT。 |
| [phases/PHASE_299_chapter_1tomany_minutes_import_PLAN.md](process/phases/PHASE_299_chapter_1tomany_minutes_import_PLAN.md) | Phase 299: 1toMany 議事録 DB 取り込み（chapter_1tomany）PLAN。 |
| [phases/PHASE_299_chapter_1tomany_minutes_import_WORKLOG.md](process/phases/PHASE_299_chapter_1tomany_minutes_import_WORKLOG.md) | Phase 299: 同 WORKLOG。 |
| [phases/PHASE_299_chapter_1tomany_minutes_import_REPORT.md](process/phases/PHASE_299_chapter_1tomany_minutes_import_REPORT.md) | Phase 299: 同 REPORT（ローカル＋prod push）。 |
| [phases/PHASE_300_cheer_print_loadtest_program_PLAN.md](process/phases/PHASE_300_cheer_print_loadtest_program_PLAN.md) | Phase 300: Cheer Print 負荷試験プログラム作成（k6・さくらのVPS）PLAN。 |
| [phases/PHASE_300_cheer_print_loadtest_program_WORKLOG.md](process/phases/PHASE_300_cheer_print_loadtest_program_WORKLOG.md) | Phase 300: 同 WORKLOG。 |
| [phases/PHASE_300_cheer_print_loadtest_program_REPORT.md](process/phases/PHASE_300_cheer_print_loadtest_program_REPORT.md) | Phase 300: 同 REPORT。 |
| [phases/PHASE_301_participants_pdf_csv_cursor_skill_PLAN.md](process/phases/PHASE_301_participants_pdf_csv_cursor_skill_PLAN.md) | Phase 301: 参加者PDF→CSV→ローカル取込（Cursorスキル）PLAN。 |
| [phases/PHASE_301_participants_pdf_csv_cursor_skill_WORKLOG.md](process/phases/PHASE_301_participants_pdf_csv_cursor_skill_WORKLOG.md) | Phase 301: 同 WORKLOG。 |
| [phases/PHASE_301_participants_pdf_csv_cursor_skill_REPORT.md](process/phases/PHASE_301_participants_pdf_csv_cursor_skill_REPORT.md) | Phase 301: 同 REPORT。 |
| [phases/PHASE_302_one_to_one_target_search_PLAN.md](process/phases/PHASE_302_one_to_one_target_search_PLAN.md) | Phase 302: 1to1 相手検索（他チャプター登録済み相手をチャプター・氏名・カテゴリで検索・members API `q_extended`/`exclude_workspace_id`/`limit`）PLAN。SPEC-021 T6。 |
| [phases/PHASE_302_one_to_one_target_search_WORKLOG.md](process/phases/PHASE_302_one_to_one_target_search_WORKLOG.md) | Phase 302: 同 WORKLOG（既存 `q` を変えず opt-in 拡張にした判断など）。 |
| [phases/PHASE_302_one_to_one_target_search_REPORT.md](process/phases/PHASE_302_one_to_one_target_search_REPORT.md) | Phase 302: 同 REPORT。 |
| [phases/PHASE_303_one_to_one_list_filters_PLAN.md](process/phases/PHASE_303_one_to_one_list_filters_PLAN.md) | Phase 303: 1to1 一覧フィルターバー（常時表示・相手チャプター／カテゴリ／自他チャプター・未描画バグ解消・API `cross_chapter` 等）PLAN。SPEC-006 R2。 |
| [phases/PHASE_303_one_to_one_list_filters_WORKLOG.md](process/phases/PHASE_303_one_to_one_list_filters_WORKLOG.md) | Phase 303: 同 WORKLOG（未描画原因の切り分け・target 側パラメータ命名・cross_chapter 定義）。 |
| [phases/PHASE_303_one_to_one_list_filters_REPORT.md](process/phases/PHASE_303_one_to_one_list_filters_REPORT.md) | Phase 303: 同 REPORT。 |
| [phases/PHASE_304_one_to_one_filter_autocomplete_PLAN.md](process/phases/PHASE_304_one_to_one_filter_autocomplete_PLAN.md) | Phase 304: 1to1 一覧フィルターの相手チャプター・カテゴリをワード検索 Autocomplete に（大カテゴリ／カテゴリ 1 欄統合）PLAN。 |
| [phases/PHASE_304_one_to_one_filter_autocomplete_WORKLOG.md](process/phases/PHASE_304_one_to_one_filter_autocomplete_WORKLOG.md) | Phase 304: 同 WORKLOG（2 欄統合の判断・「大カテゴリすべて」の出し方・MUI Autocomplete 入力消失の回避）。 |
| [phases/PHASE_304_one_to_one_filter_autocomplete_REPORT.md](process/phases/PHASE_304_one_to_one_filter_autocomplete_REPORT.md) | Phase 304: 同 REPORT。 |
| [phases/PHASE_305_kumagai_takayuki_121_prep_PLAN.md](process/phases/PHASE_305_kumagai_takayuki_121_prep_PLAN.md) | Phase 305: 熊谷貴之 初回121事前準備（ENFUSIA／AI伴走支援）PLAN。 |
| [phases/PHASE_305_kumagai_takayuki_121_prep_WORKLOG.md](process/phases/PHASE_305_kumagai_takayuki_121_prep_WORKLOG.md) | Phase 305: 同 WORKLOG（聞き役固定・既存 `#152`・龍笙と区別）。 |
| [phases/PHASE_305_kumagai_takayuki_121_prep_REPORT.md](process/phases/PHASE_305_kumagai_takayuki_121_prep_REPORT.md) | Phase 305: 同 REPORT。 |
| [phases/PHASE_306_kumagai_takayuki_121_minutes_PLAN.md](process/phases/PHASE_306_kumagai_takayuki_121_minutes_PLAN.md) | Phase 306: 熊谷貴之 第1回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_306_kumagai_takayuki_121_minutes_WORKLOG.md](process/phases/PHASE_306_kumagai_takayuki_121_minutes_WORKLOG.md) | Phase 306: 同 WORKLOG（年号・小中・芳賀・堀切の校正判断）。 |
| [phases/PHASE_306_kumagai_takayuki_121_minutes_REPORT.md](process/phases/PHASE_306_kumagai_takayuki_121_minutes_REPORT.md) | Phase 306: 同 REPORT。 |
| [phases/PHASE_307_weekly_presentation_patterns_PLAN.md](process/phases/PHASE_307_weekly_presentation_patterns_PLAN.md) | Phase 307: ウィークリー稿のパターン切替と利用履歴 PLAN。 |
| [phases/PHASE_307_weekly_presentation_patterns_WORKLOG.md](process/phases/PHASE_307_weekly_presentation_patterns_WORKLOG.md) | Phase 307: 同 WORKLOG（切替は表示のみ。利用記録は例会後ボタン）。 |
| [phases/PHASE_307_weekly_presentation_patterns_REPORT.md](process/phases/PHASE_307_weekly_presentation_patterns_REPORT.md) | Phase 307: 同 REPORT。 |
| [phases/PHASE_308_takeuchi_shunta_121_second_prep_PLAN.md](process/phases/PHASE_308_takeuchi_shunta_121_second_prep_PLAN.md) | Phase 308: 竹内駿太 第2回121事前準備（インタビュー協力）PLAN。 |
| [phases/PHASE_308_takeuchi_shunta_121_second_prep_WORKLOG.md](process/phases/PHASE_308_takeuchi_shunta_121_second_prep_WORKLOG.md) | Phase 308: 同 WORKLOG（答え役固定・既存 `#18`・第2回行は作らない）。 |
| [phases/PHASE_308_takeuchi_shunta_121_second_prep_REPORT.md](process/phases/PHASE_308_takeuchi_shunta_121_second_prep_REPORT.md) | Phase 308: 同 REPORT。 |
| [phases/PHASE_309_yamamoto_yoko_121_second_prep_PLAN.md](process/phases/PHASE_309_yamamoto_yoko_121_second_prep_PLAN.md) | Phase 309: 山本葉子 第2回121事前準備（聞き役・事業深掘り）PLAN。 |
| [phases/PHASE_309_yamamoto_yoko_121_second_prep_WORKLOG.md](process/phases/PHASE_309_yamamoto_yoko_121_second_prep_WORKLOG.md) | Phase 309: 同 WORKLOG（聞き役固定・既存 `#159`・チラシは1文）。 |
| [phases/PHASE_309_yamamoto_yoko_121_second_prep_REPORT.md](process/phases/PHASE_309_yamamoto_yoko_121_second_prep_REPORT.md) | Phase 309: 同 REPORT。 |
| [phases/PHASE_310_yamamoto_yoko_121_second_minutes_PLAN.md](process/phases/PHASE_310_yamamoto_yoko_121_second_minutes_PLAN.md) | Phase 310: 山本葉子 第2回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_310_yamamoto_yoko_121_second_minutes_WORKLOG.md](process/phases/PHASE_310_yamamoto_yoko_121_second_minutes_WORKLOG.md) | Phase 310: 同 WORKLOG（`#159` completed・聞き役成果・チラシは未言及）。 |
| [phases/PHASE_310_yamamoto_yoko_121_second_minutes_REPORT.md](process/phases/PHASE_310_yamamoto_yoko_121_second_minutes_REPORT.md) | Phase 310: 同 REPORT。 |
| [phases/PHASE_311_kuribayashi_chiyoko_121_prep_PLAN.md](process/phases/PHASE_311_kuribayashi_chiyoko_121_prep_PLAN.md) | Phase 311: 栗林千代子 初回121事前準備（Webデザイン／平岡紹介ビジター）PLAN。 |
| [phases/PHASE_311_kuribayashi_chiyoko_121_prep_WORKLOG.md](process/phases/PHASE_311_kuribayashi_chiyoko_121_prep_WORKLOG.md) | Phase 311: 同 WORKLOG（聞き役固定・`members.id=346`・`one_to_ones` 新規行なし）。 |
| [phases/PHASE_311_kuribayashi_chiyoko_121_prep_REPORT.md](process/phases/PHASE_311_kuribayashi_chiyoko_121_prep_REPORT.md) | Phase 311: 同 REPORT。 |
| [phases/PHASE_312_kuribayashi_chiyoko_121_minutes_PLAN.md](process/phases/PHASE_312_kuribayashi_chiyoko_121_minutes_PLAN.md) | Phase 312: 栗林千代子 第1回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_312_kuribayashi_chiyoko_121_minutes_WORKLOG.md](process/phases/PHASE_312_kuribayashi_chiyoko_121_minutes_WORKLOG.md) | Phase 312: 同 WORKLOG（ビジター校正・米澤／ファボローネ／杏那・`one_to_ones` 新規行なし）。 |
| [phases/PHASE_312_kuribayashi_chiyoko_121_minutes_REPORT.md](process/phases/PHASE_312_kuribayashi_chiyoko_121_minutes_REPORT.md) | Phase 312: 同 REPORT。 |
| [phases/PHASE_313_kimura_anna_121_fourth_minutes_PLAN.md](process/phases/PHASE_313_kimura_anna_121_fourth_minutes_PLAN.md) | Phase 313: 木村杏那 第4回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_313_kimura_anna_121_fourth_minutes_WORKLOG.md](process/phases/PHASE_313_kimura_anna_121_fourth_minutes_WORKLOG.md) | Phase 313: 同 WORKLOG（Web優先・300万円は制約・第4回 id 未採番）。 |
| [phases/PHASE_313_kimura_anna_121_fourth_minutes_REPORT.md](process/phases/PHASE_313_kimura_anna_121_fourth_minutes_REPORT.md) | Phase 313: 同 REPORT。 |
| [phases/PHASE_314_tlt_support_team_training_notes_PLAN.md](process/phases/PHASE_314_tlt_support_team_training_notes_PLAN.md) | Phase 314: TLTサポートチーム オンライントレーニング議事録 PLAN。 |
| [phases/PHASE_314_tlt_support_team_training_notes_WORKLOG.md](process/phases/PHASE_314_tlt_support_team_training_notes_WORKLOG.md) | Phase 314: 同 WORKLOG（PDF全23ページ・資料要約と当日発言を分離）。 |
| [phases/PHASE_314_tlt_support_team_training_notes_REPORT.md](process/phases/PHASE_314_tlt_support_team_training_notes_REPORT.md) | Phase 314: 同 REPORT。 |
| [phases/PHASE_316_kimura_anna_construction_estimate_PLAN.md](process/phases/PHASE_316_kimura_anna_construction_estimate_PLAN.md) | Phase 316: 木村杏那 建設業向け 機能選択の概算見積 PLAN。 |
| [phases/PHASE_316_kimura_anna_construction_estimate_WORKLOG.md](process/phases/PHASE_316_kimura_anna_construction_estimate_WORKLOG.md) | Phase 316: 同 WORKLOG（土台は固定、ネイティブは1行、30%は未適用）。 |
| [phases/PHASE_316_kimura_anna_construction_estimate_REPORT.md](process/phases/PHASE_316_kimura_anna_construction_estimate_REPORT.md) | Phase 316: 同 REPORT。 |
| [phases/PHASE_318_takemura_yuji_121_third_PLAN.md](process/phases/PHASE_318_takemura_yuji_121_third_PLAN.md) | Phase 318: 竹村裕司 第3回121 Zoom要約反映 PLAN。 |
| [phases/PHASE_318_takemura_yuji_121_third_WORKLOG.md](process/phases/PHASE_318_takemura_yuji_121_third_WORKLOG.md) | Phase 318: 同 WORKLOG。 |
| [phases/PHASE_318_takemura_yuji_121_third_REPORT.md](process/phases/PHASE_318_takemura_yuji_121_third_REPORT.md) | Phase 318: 同 REPORT。 |
| [phases/PHASE_317_kimura_kokuhosha_proposal_v3_PLAN.md](process/phases/PHASE_317_kimura_kokuhosha_proposal_v3_PLAN.md) | Phase 317: 国宝社 第4回121反映 改訂提案 v3・機能別見積・構成図・基本設計・仕様・スケジュール PLAN。 |
| [phases/PHASE_317_kimura_kokuhosha_proposal_v3_WORKLOG.md](process/phases/PHASE_317_kimura_kokuhosha_proposal_v3_WORKLOG.md) | Phase 317: 同 WORKLOG（受領資料の読み取り、CSV はファイル名一意・INSERT のみ案、旧金額は組み直し）。 |
| [phases/PHASE_317_kimura_kokuhosha_proposal_v3_REPORT.md](process/phases/PHASE_317_kimura_kokuhosha_proposal_v3_REPORT.md) | Phase 317: 同 REPORT。 |
| [phases/PHASE_320_kimura_kokuhosha_v4_ai_alignment_PLAN.md](process/phases/PHASE_320_kimura_kokuhosha_v4_ai_alignment_PLAN.md) | Phase 320（docs）: 国宝社 v4 — 予定表 AI 三層・見積点検・送信セキュリティ方針・運営保守・専門家回答の整合 PLAN。 |
| [phases/PHASE_320_kimura_kokuhosha_v4_ai_alignment_WORKLOG.md](process/phases/PHASE_320_kimura_kokuhosha_v4_ai_alignment_WORKLOG.md) | Phase 320: 同 WORKLOG（v4 未作成の判断、受領 PDF 画像のみ、既存 AI 基盤の再利用可否、OpenAI 公式条件、金額照合、HTML/PDF 方針）。 |
| [phases/PHASE_320_kimura_kokuhosha_v4_ai_alignment_REPORT.md](process/phases/PHASE_320_kimura_kokuhosha_v4_ai_alignment_REPORT.md) | Phase 320: 同 REPORT（commit・merge は未。Merge Evidence は骨子のみ）。 |
| [phases/PHASE_315_OKAMOTO_SOROSORO_CONCEPT_PREP_PLAN.md](process/phases/PHASE_315_OKAMOTO_SOROSORO_CONCEPT_PREP_PLAN.md) | Phase 315: 岡元智美 第3回121・生活記憶サービスコンセプト壁打ち準備 PLAN。 |
| [phases/PHASE_315_OKAMOTO_SOROSORO_CONCEPT_PREP_WORKLOG.md](process/phases/PHASE_315_OKAMOTO_SOROSORO_CONCEPT_PREP_WORKLOG.md) | Phase 315: 同 WORKLOG（原点・対象者・名称2案・未決事項を整理）。 |
| [phases/PHASE_315_OKAMOTO_SOROSORO_CONCEPT_PREP_REPORT.md](process/phases/PHASE_315_OKAMOTO_SOROSORO_CONCEPT_PREP_REPORT.md) | Phase 315: 同 REPORT（ローカル文書作成。commit / merge / push 未実施）。 |
| [phases/PHASE_319_deploy_node22_PLAN.md](process/phases/PHASE_319_deploy_node22_PLAN.md) | Phase 319: デプロイ先（さくら VPS）のフロントビルド Node を nvm 20（EOL）から 22 系へ。`.github/workflows/deploy.yml` のみ。2026-10-24。 |
| [phases/PHASE_319_deploy_node22_WORKLOG.md](process/phases/PHASE_319_deploy_node22_WORKLOG.md) | Phase 319: 同 WORKLOG。 |
| [phases/PHASE_319_deploy_node22_REPORT.md](process/phases/PHASE_319_deploy_node22_REPORT.md) | Phase 319: 同 REPORT（Merge Evidence・Actions 結果）。 |
| [phases/PHASE_321_members_left_at_PLAN.md](process/phases/PHASE_321_members_left_at_PLAN.md) | Phase 321: members に退会日 `left_at` を追加。migration・`Member::isLeft()`/`activeMembers()`・API `exclude_left`・DATA_MODEL §4.2。西浦雅 2026-10-07 退会が契機。2026-10-27。 |
| [phases/PHASE_322_zoom_member_match_prefer_member_PLAN.md](process/phases/PHASE_322_zoom_member_match_prefer_member_PLAN.md) | Phase 322（planned）: Zoom 取込の相手照合で、同名のビジター行よりメンバー行を優先し、氏名の空白を正規化する。2026-11-05 の取込で小渕 `#180`・大倉 `#186` がビジター行に紐づき、大和田が重複作成されたのが契機。WORKLOG・REPORT あり。 |
| [phases/PHASE_324_weekly_presentation_25s_lengthen_PLAN.md](process/phases/PHASE_324_weekly_presentation_25s_lengthen_PLAN.md) | Phase 324（implement）: ウィークリー稿 A〜E を25秒に合わせて少し長くする PLAN。 |
| [phases/PHASE_324_weekly_presentation_25s_lengthen_WORKLOG.md](process/phases/PHASE_324_weekly_presentation_25s_lengthen_WORKLOG.md) | Phase 324 WORKLOG（文字数目標の根拠・選択中パターンを維持する判断）。 |
| [phases/PHASE_324_weekly_presentation_25s_lengthen_REPORT.md](process/phases/PHASE_324_weekly_presentation_25s_lengthen_REPORT.md) | Phase 324 REPORT（新旧文字数・625 tests passed・Merge Evidence は commit 後）。 |
| [phases/PHASE_325_google_account_succession_PLAN.md](process/phases/PHASE_325_google_account_succession_PLAN.md) | Phase 325（docs）: 運営資産をチャプターの Google アカウントで継承する計画の PLAN。 |
| [phases/PHASE_325_google_account_succession_WORKLOG.md](process/phases/PHASE_325_google_account_succession_WORKLOG.md) | Phase 325 WORKLOG。所有権はアカウント種別で分かれる、という判断。 |
| [phases/PHASE_325_google_account_succession_REPORT.md](process/phases/PHASE_325_google_account_succession_REPORT.md) | Phase 325 REPORT。2026-12-05 11:48 JST に完了。確定版は 11:36。merge は未実施。Drive は未変更。 |
| [phases/PHASE_326_ai_credential_reencrypt_fix_PLAN.md](process/phases/PHASE_326_ai_credential_reencrypt_fix_PLAN.md) | Phase 326（implement）: 復号不能 API キー再保存の 500 修正 PLAN。 |
| [phases/PHASE_326_ai_credential_reencrypt_fix_WORKLOG.md](process/phases/PHASE_326_ai_credential_reencrypt_fix_WORKLOG.md) | Phase 326 WORKLOG。originalIsEquivalent の DecryptException が原因。 |
| [phases/PHASE_326_ai_credential_reencrypt_fix_REPORT.md](process/phases/PHASE_326_ai_credential_reencrypt_fix_REPORT.md) | Phase 326 REPORT。develop merge `9e72a4d0`。main は後続。 |
| [phases/PHASE_327_referral_suggestion_practice_ssot_PLAN.md](process/phases/PHASE_327_referral_suggestion_practice_ssot_PLAN.md) | Phase 327（docs）: リファーラル提案を実践ルールに合わせて SSOT 改定 PLAN。 |
| [phases/PHASE_327_referral_suggestion_practice_ssot_WORKLOG.md](process/phases/PHASE_327_referral_suggestion_practice_ssot_WORKLOG.md) | Phase 327 WORKLOG。 |
| [phases/PHASE_327_referral_suggestion_practice_ssot_REPORT.md](process/phases/PHASE_327_referral_suggestion_practice_ssot_REPORT.md) | Phase 327 REPORT。develop merge `94234e92`。 |
| [phases/PHASE_328_referral_suggestion_practice_implement_PLAN.md](process/phases/PHASE_328_referral_suggestion_practice_implement_PLAN.md) | Phase 328（implement）: リファーラル実践シナリオ PLAN。 |
| [phases/PHASE_328_referral_suggestion_practice_implement_WORKLOG.md](process/phases/PHASE_328_referral_suggestion_practice_implement_WORKLOG.md) | Phase 328 WORKLOG。 |
| [phases/PHASE_328_referral_suggestion_practice_implement_REPORT.md](process/phases/PHASE_328_referral_suggestion_practice_implement_REPORT.md) | Phase 328 REPORT（merge 待ち）。 |
| [phases/PHASE_322_zoom_member_match_prefer_member_WORKLOG.md](process/phases/PHASE_322_zoom_member_match_prefer_member_WORKLOG.md) | Phase 322 WORKLOG（328 同梱実装）。 |
| [phases/PHASE_322_zoom_member_match_prefer_member_REPORT.md](process/phases/PHASE_322_zoom_member_match_prefer_member_REPORT.md) | Phase 322 REPORT（merge 待ち）。 |
| [phases/PHASE_323_onetoone_manual_registration_rule_PLAN.md](process/phases/PHASE_323_onetoone_manual_registration_rule_PLAN.md) | Phase 323（docs・in_progress）: 1to1 の登録経路を Zoom 取込と手動登録の2つとし、ID の正を `one_to_ones.id` と明記。 |
| [phases/PHASE_323_onetoone_manual_registration_rule_WORKLOG.md](process/phases/PHASE_323_onetoone_manual_registration_rule_WORKLOG.md) | Phase 323 WORKLOG（衝突しない仕組みの調査・ルール改訂の判断）。 |
| [phases/PHASE_323_onetoone_manual_registration_rule_REPORT.md](process/phases/PHASE_323_onetoone_manual_registration_rule_REPORT.md) | Phase 323 REPORT（結果・ギャップ G1〜G6・Merge Evidence は commit 後）。 |
| [phases/PHASE_321_members_left_at_WORKLOG.md](process/phases/PHASE_321_members_left_at_WORKLOG.md) | Phase 321: 同 WORKLOG（日付型を選んだ理由・既定挙動を変えない判断・CSV 取込で自動設定しない理由）。 |
| [phases/PHASE_321_members_left_at_REPORT.md](process/phases/PHASE_321_members_left_at_REPORT.md) | Phase 321: 同 REPORT（625 tests passed・残課題: UI・既定クエリ・役職連動・八田退会日）。 |
| [phases/PHASE_155_ONETOONE_PREP_AI_OPENAI_PLAN.md](process/phases/PHASE_155_ONETOONE_PREP_AI_OPENAI_PLAN.md) | Phase 155: SPEC-013 1to1 事前準備（PDF/URL 添付・AI 原稿生成・OpenAI）PLAN。 |
| [phases/PHASE_155_ONETOONE_PREP_AI_OPENAI_WORKLOG.md](process/phases/PHASE_155_ONETOONE_PREP_AI_OPENAI_WORKLOG.md) | Phase 155: 同 WORKLOG。 |
| [phases/PHASE_155_ONETOONE_PREP_AI_OPENAI_REPORT.md](process/phases/PHASE_155_ONETOONE_PREP_AI_OPENAI_REPORT.md) | Phase 155: 同 REPORT。 |
| [phases/PHASE_162_1TO1_HISTORY_DB_SYNC_PLAN.md](process/phases/PHASE_162_1TO1_HISTORY_DB_SYNC_PLAN.md) | Phase 162: 原田里織・小中貴晃 第1回121履歴DB反映 PLAN。 |
| [phases/PHASE_162_1TO1_HISTORY_DB_SYNC_WORKLOG.md](process/phases/PHASE_162_1TO1_HISTORY_DB_SYNC_WORKLOG.md) | Phase 162: 同 WORKLOG。 |
| [phases/PHASE_162_1TO1_HISTORY_DB_SYNC_REPORT.md](process/phases/PHASE_162_1TO1_HISTORY_DB_SYNC_REPORT.md) | Phase 162: 同 REPORT。 |
| [phases/PHASE_DF_RA_01_SETUP_PLAN.md](process/phases/PHASE_DF_RA_01_SETUP_PLAN.md) | Phase DF-RA-01: ReactAdmin 基盤導入 PLAN。 |
| [phases/PHASE_DF_RA_01_SETUP_WORKLOG.md](process/phases/PHASE_DF_RA_01_SETUP_WORKLOG.md) | Phase DF-RA-01: ReactAdmin 基盤導入 WORKLOG。 |
| [phases/PHASE_DF_RA_01_SETUP_REPORT.md](process/phases/PHASE_DF_RA_01_SETUP_REPORT.md) | Phase DF-RA-01: ReactAdmin 基盤導入 REPORT。 |
| [phases/PHASE_DF_RA_02_DATAPROVIDER_PLAN.md](process/phases/PHASE_DF_RA_02_DATAPROVIDER_PLAN.md) | Phase DF-RA-02: DataProvider 最小実装 PLAN。 |
| [phases/PHASE_DF_RA_02_DATAPROVIDER_WORKLOG.md](process/phases/PHASE_DF_RA_02_DATAPROVIDER_WORKLOG.md) | Phase DF-RA-02: DataProvider 最小実装 WORKLOG。 |
| [phases/PHASE_DF_RA_02_DATAPROVIDER_REPORT.md](process/phases/PHASE_DF_RA_02_DATAPROVIDER_REPORT.md) | Phase DF-RA-02: DataProvider 最小実装 REPORT。 |
| [phases/PHASE_DF_BOARD_01_MVP_PLAN.md](process/phases/PHASE_DF_BOARD_01_MVP_PLAN.md) | Phase DF-BOARD-01: DragonFlyBoard MVP PLAN。 |
| [phases/PHASE_DF_BOARD_01_MVP_WORKLOG.md](process/phases/PHASE_DF_BOARD_01_MVP_WORKLOG.md) | Phase DF-BOARD-01: DragonFlyBoard MVP WORKLOG。 |
| [phases/PHASE_DF_BOARD_01_MVP_REPORT.md](process/phases/PHASE_DF_BOARD_01_MVP_REPORT.md) | Phase DF-BOARD-01: DragonFlyBoard MVP REPORT。 |
| [phases/PHASE04_RELIGO_MEMBERS_LIST_SUMMARY_PLAN.md](process/phases/PHASE04_RELIGO_MEMBERS_LIST_SUMMARY_PLAN.md) | Phase04 Religo: Members一覧に summary 統合 PLAN。 |
| [phases/PHASE04_RELIGO_MEMBERS_LIST_SUMMARY_WORKLOG.md](process/phases/PHASE04_RELIGO_MEMBERS_LIST_SUMMARY_WORKLOG.md) | Phase04 Religo: Members一覧に summary 統合 WORKLOG。 |
| [phases/PHASE04_RELIGO_MEMBERS_LIST_SUMMARY_REPORT.md](process/phases/PHASE04_RELIGO_MEMBERS_LIST_SUMMARY_REPORT.md) | Phase04 Religo: Members一覧に summary 統合 REPORT。 |
| [phases/PHASE05_RELIGO_RELATIONSHIP_LOG_CREATE_PLAN.md](process/phases/PHASE05_RELIGO_RELATIONSHIP_LOG_CREATE_PLAN.md) | Phase05 Religo: メモ追加API / 1to1 登録API PLAN。 |
| [phases/PHASE05_RELIGO_RELATIONSHIP_LOG_CREATE_WORKLOG.md](process/phases/PHASE05_RELIGO_RELATIONSHIP_LOG_CREATE_WORKLOG.md) | Phase05 Religo: メモ追加API / 1to1 登録API WORKLOG。 |
| [phases/PHASE05_RELIGO_RELATIONSHIP_LOG_CREATE_REPORT.md](process/phases/PHASE05_RELIGO_RELATIONSHIP_LOG_CREATE_REPORT.md) | Phase05 Religo: メモ追加API / 1to1 登録API REPORT。 |
| [phases/PHASE06_RELIGO_BOARD_ADD_MEMO_PLAN.md](process/phases/PHASE06_RELIGO_BOARD_ADD_MEMO_PLAN.md) | Phase06 Religo: DragonFlyBoard からメモ追加 PLAN。 |
| [phases/PHASE06_RELIGO_BOARD_ADD_MEMO_WORKLOG.md](process/phases/PHASE06_RELIGO_BOARD_ADD_MEMO_WORKLOG.md) | Phase06 Religo: DragonFlyBoard からメモ追加 WORKLOG。 |
| [phases/PHASE06_RELIGO_BOARD_ADD_MEMO_REPORT.md](process/phases/PHASE06_RELIGO_BOARD_ADD_MEMO_REPORT.md) | Phase06 Religo: DragonFlyBoard からメモ追加 REPORT。 |
| [phases/PHASE07_RELIGO_BOARD_ADD_ONE_TO_ONE_PLAN.md](process/phases/PHASE07_RELIGO_BOARD_ADD_ONE_TO_ONE_PLAN.md) | Phase07 Religo: DragonFlyBoard から 1 to 1 登録 PLAN。 |
| [phases/PHASE07_RELIGO_BOARD_ADD_ONE_TO_ONE_WORKLOG.md](process/phases/PHASE07_RELIGO_BOARD_ADD_ONE_TO_ONE_WORKLOG.md) | Phase07 Religo: DragonFlyBoard から 1 to 1 登録 WORKLOG。 |
| [phases/PHASE07_RELIGO_BOARD_ADD_ONE_TO_ONE_REPORT.md](process/phases/PHASE07_RELIGO_BOARD_ADD_ONE_TO_ONE_REPORT.md) | Phase07 Religo: DragonFlyBoard から 1 to 1 登録 REPORT。 |
| [phases/PHASE08_RELIGO_AUTO_WORKSPACE_ID_PLAN.md](process/phases/PHASE08_RELIGO_AUTO_WORKSPACE_ID_PLAN.md) | Phase08 Religo: workspace_id 自動取得（1to1 登録）PLAN。 |
| [phases/PHASE08_RELIGO_AUTO_WORKSPACE_ID_WORKLOG.md](process/phases/PHASE08_RELIGO_AUTO_WORKSPACE_ID_WORKLOG.md) | Phase08 Religo: workspace_id 自動取得 WORKLOG。 |
| [phases/PHASE08_RELIGO_AUTO_WORKSPACE_ID_REPORT.md](process/phases/PHASE08_RELIGO_AUTO_WORKSPACE_ID_REPORT.md) | Phase08 Religo: workspace_id 自動取得 REPORT。 |
| [phases/PHASE09_RELIGO_WORKSPACE_BOOTSTRAP_PLAN.md](process/phases/PHASE09_RELIGO_WORKSPACE_BOOTSTRAP_PLAN.md) | Phase09 Religo: Workspace 初期化（Seeder）と API テスト PLAN。 |
| [phases/PHASE09_RELIGO_WORKSPACE_BOOTSTRAP_WORKLOG.md](process/phases/PHASE09_RELIGO_WORKSPACE_BOOTSTRAP_WORKLOG.md) | Phase09 Religo: Workspace 初期化 WORKLOG。 |
| [phases/PHASE09_RELIGO_WORKSPACE_BOOTSTRAP_REPORT.md](process/phases/PHASE09_RELIGO_WORKSPACE_BOOTSTRAP_REPORT.md) | Phase09 Religo: Workspace 初期化 REPORT。 |
| [phases/PHASE10_RELIGO_BREAKOUT_ROOM_BUILDER_PLAN.md](process/phases/PHASE10_RELIGO_BREAKOUT_ROOM_BUILDER_PLAN.md) | Phase10 Religo: Meeting Breakout Room Builder（BO1/BO2）PLAN。 |
| [phases/PHASE10_RELIGO_BREAKOUT_ROOM_BUILDER_WORKLOG.md](process/phases/PHASE10_RELIGO_BREAKOUT_ROOM_BUILDER_WORKLOG.md) | Phase10 Religo: Breakout Room Builder WORKLOG。 |
| [phases/PHASE10_RELIGO_BREAKOUT_ROOM_BUILDER_REPORT.md](process/phases/PHASE10_RELIGO_BREAKOUT_ROOM_BUILDER_REPORT.md) | Phase10 Religo: Breakout Room Builder REPORT。 |
| [phases/PHASE10R_RELIGO_BREAKOUT_ROUNDS_PLAN.md](process/phases/PHASE10R_RELIGO_BREAKOUT_ROUNDS_PLAN.md) | Phase10R Religo: Breakout Round 可変（複数回対応）PLAN。 |
| [phases/PHASE10R_RELIGO_BREAKOUT_ROUNDS_WORKLOG.md](process/phases/PHASE10R_RELIGO_BREAKOUT_ROUNDS_WORKLOG.md) | Phase10R Religo: Breakout Rounds WORKLOG。 |
| [phases/PHASE10R_RELIGO_BREAKOUT_ROUNDS_REPORT.md](process/phases/PHASE10R_RELIGO_BREAKOUT_ROUNDS_REPORT.md) | Phase10R Religo: Breakout Rounds REPORT。 |
| [phases/PHASE11A_RELIGO_ADMIN_MENU_IA_PLAN.md](process/phases/PHASE11A_RELIGO_ADMIN_MENU_IA_PLAN.md) | Phase11A Religo: 管理画面メニュー整理（IA）PLAN。 |
| [phases/PHASE11A_RELIGO_ADMIN_MENU_IA_WORKLOG.md](process/phases/PHASE11A_RELIGO_ADMIN_MENU_IA_WORKLOG.md) | Phase11A Religo: メニュー IA WORKLOG。 |
| [phases/PHASE11A_RELIGO_ADMIN_MENU_IA_REPORT.md](process/phases/PHASE11A_RELIGO_ADMIN_MENU_IA_REPORT.md) | Phase11A Religo: メニュー IA REPORT。 |
| [phases/PHASE11B_RELIGO_ONE_TO_ONE_LIST_PLAN.md](process/phases/PHASE11B_RELIGO_ONE_TO_ONE_LIST_PLAN.md) | Phase11B Religo: 1 to 1 独立一覧 PLAN。 |
| [phases/PHASE11B_RELIGO_ONE_TO_ONE_LIST_WORKLOG.md](process/phases/PHASE11B_RELIGO_ONE_TO_ONE_LIST_WORKLOG.md) | Phase11B Religo: 1 to 1 一覧 WORKLOG。 |
| [phases/PHASE11B_RELIGO_ONE_TO_ONE_LIST_REPORT.md](process/phases/PHASE11B_RELIGO_ONE_TO_ONE_LIST_REPORT.md) | Phase11B Religo: 1 to 1 一覧 REPORT。 |
| [phases/PHASE_ONETOONES_LIST_FILTER_ACTIONS_PLAN.md](process/phases/PHASE_ONETOONES_LIST_FILTER_ACTIONS_PLAN.md) | ONETOONES-P1: 1 to 1 一覧フィルタ＋行アクション PLAN。 |
| [phases/PHASE_ONETOONES_LIST_FILTER_ACTIONS_WORKLOG.md](process/phases/PHASE_ONETOONES_LIST_FILTER_ACTIONS_WORKLOG.md) | ONETOONES-P1: WORKLOG。 |
| [phases/PHASE_ONETOONES_LIST_FILTER_ACTIONS_REPORT.md](process/phases/PHASE_ONETOONES_LIST_FILTER_ACTIONS_REPORT.md) | ONETOONES-P1: REPORT。 |
| [phases/PHASE_ONETOONES_STATS_DISPLAY_PLAN.md](process/phases/PHASE_ONETOONES_STATS_DISPLAY_PLAN.md) | ONETOONES-P2: 統計カード＋表示品質 PLAN。 |
| [phases/PHASE_ONETOONES_STATS_DISPLAY_WORKLOG.md](process/phases/PHASE_ONETOONES_STATS_DISPLAY_WORKLOG.md) | ONETOONES-P2: WORKLOG。 |
| [phases/PHASE_ONETOONES_STATS_DISPLAY_REPORT.md](process/phases/PHASE_ONETOONES_STATS_DISPLAY_REPORT.md) | ONETOONES-P2: REPORT。 |
| [phases/PHASE_ONETOONES_CREATE_EDIT_UX_PLAN.md](process/phases/PHASE_ONETOONES_CREATE_EDIT_UX_PLAN.md) | ONETOONES-P3: Create/Edit UX PLAN。 |
| [phases/PHASE_ONETOONES_CREATE_EDIT_UX_WORKLOG.md](process/phases/PHASE_ONETOONES_CREATE_EDIT_UX_WORKLOG.md) | ONETOONES-P3: WORKLOG。 |
| [phases/PHASE_ONETOONES_CREATE_EDIT_UX_REPORT.md](process/phases/PHASE_ONETOONES_CREATE_EDIT_UX_REPORT.md) | ONETOONES-P3: REPORT。 |
| [phases/PHASE_ONETOONES_P4_STATS_FILTER_MEMO_PLAN.md](process/phases/PHASE_ONETOONES_P4_STATS_FILTER_MEMO_PLAN.md) | ONETOONES-P4: 統計フィルタ連動＋メモ本流 PLAN。 |
| [phases/PHASE_ONETOONES_P4_STATS_FILTER_MEMO_WORKLOG.md](process/phases/PHASE_ONETOONES_P4_STATS_FILTER_MEMO_WORKLOG.md) | ONETOONES-P4: WORKLOG。 |
| [phases/PHASE_ONETOONES_P4_STATS_FILTER_MEMO_REPORT.md](process/phases/PHASE_ONETOONES_P4_STATS_FILTER_MEMO_REPORT.md) | ONETOONES-P4: REPORT。 |
| [phases/PHASE_ONETOONES_DELETE_POLICY_P1_PLAN.md](process/phases/PHASE_ONETOONES_DELETE_POLICY_P1_PLAN.md) | ONETOONES-DELETE-POLICY-P1: 1 to 1 削除不採用 SSOT・`canceled` 正規運用・一覧 `exclude_canceled` PLAN。 |
| [phases/PHASE_ONETOONES_DELETE_POLICY_P1_WORKLOG.md](process/phases/PHASE_ONETOONES_DELETE_POLICY_P1_WORKLOG.md) | ONETOONES-DELETE-POLICY-P1: WORKLOG。 |
| [phases/PHASE_ONETOONES_DELETE_POLICY_P1_REPORT.md](process/phases/PHASE_ONETOONES_DELETE_POLICY_P1_REPORT.md) | ONETOONES-DELETE-POLICY-P1: REPORT（Merge Evidence）。 |
| [phases/PHASE_ONETOONES_EDIT_UX_P2_PLAN.md](process/phases/PHASE_ONETOONES_EDIT_UX_P2_PLAN.md) | ONETOONES_EDIT_UX_P2: Edit を Create UX に揃える PLAN（[ONETOONES_EDIT_UI_FIT_AND_GAP](SSOT/ONETOONES_EDIT_UI_FIT_AND_GAP.md) §8 と対応）。 |
| [phases/PHASE_ONETOONES_EDIT_UX_P2_WORKLOG.md](process/phases/PHASE_ONETOONES_EDIT_UX_P2_WORKLOG.md) | ONETOONES_EDIT_UX_P2: WORKLOG。 |
| [phases/PHASE_ONETOONES_EDIT_UX_P2_REPORT.md](process/phases/PHASE_ONETOONES_EDIT_UX_P2_REPORT.md) | ONETOONES_EDIT_UX_P2: REPORT（Merge Evidence）。 |
| [phases/PHASE_ONETOONES_QUICK_CREATE_UX_P3_PLAN.md](process/phases/PHASE_ONETOONES_QUICK_CREATE_UX_P3_PLAN.md) | ONETOONES_QUICK_CREATE_UX_P3: 一覧 Quick Create を Create/Edit に揃える PLAN（[ONETOONES_QUICK_CREATE_UI_FIT_AND_GAP](SSOT/ONETOONES_QUICK_CREATE_UI_FIT_AND_GAP.md)）。 |
| [phases/PHASE_ONETOONES_QUICK_CREATE_UX_P3_WORKLOG.md](process/phases/PHASE_ONETOONES_QUICK_CREATE_UX_P3_WORKLOG.md) | ONETOONES_QUICK_CREATE_UX_P3: WORKLOG。 |
| [phases/PHASE_ONETOONES_QUICK_CREATE_UX_P3_REPORT.md](process/phases/PHASE_ONETOONES_QUICK_CREATE_UX_P3_REPORT.md) | ONETOONES_QUICK_CREATE_UX_P3: REPORT（Merge Evidence）。 |
| [phases/PHASE_ONETOONES_DASHBOARD_TARGET_PREFILL_P4_PLAN.md](process/phases/PHASE_ONETOONES_DASHBOARD_TARGET_PREFILL_P4_PLAN.md) | ONETOONES_DASHBOARD_TARGET_PREFILL_P4: target プリフィル PLAN（[ONETOONES_TARGET_PREFILL_FIT_AND_GAP](SSOT/ONETOONES_TARGET_PREFILL_FIT_AND_GAP.md)）。 |
| [phases/PHASE_ONETOONES_DASHBOARD_TARGET_PREFILL_P4_WORKLOG.md](process/phases/PHASE_ONETOONES_DASHBOARD_TARGET_PREFILL_P4_WORKLOG.md) | ONETOONES_DASHBOARD_TARGET_PREFILL_P4: WORKLOG。 |
| [phases/PHASE_ONETOONES_DASHBOARD_TARGET_PREFILL_P4_REPORT.md](process/phases/PHASE_ONETOONES_DASHBOARD_TARGET_PREFILL_P4_REPORT.md) | ONETOONES_DASHBOARD_TARGET_PREFILL_P4: REPORT（Merge Evidence）。 |
| [phases/PHASE_ONETOONES_CROSS_CHAPTER_WS_HIERARCHY_P1_PLAN.md](process/phases/PHASE_ONETOONES_CROSS_CHAPTER_WS_HIERARCHY_P1_PLAN.md) | ONETOONES_CROSS_CHAPTER_WS_HIERARCHY_P1: クロスチャプター1to1＋国/リージョン/チャプター階層 PLAN（SPEC-006）。 |
| [phases/PHASE_ONETOONES_CROSS_CHAPTER_WS_HIERARCHY_P1_WORKLOG.md](process/phases/PHASE_ONETOONES_CROSS_CHAPTER_WS_HIERARCHY_P1_WORKLOG.md) | ONETOONES_CROSS_CHAPTER_WS_HIERARCHY_P1: WORKLOG。 |
| [phases/PHASE_ONETOONES_CROSS_CHAPTER_WS_HIERARCHY_P1_REPORT.md](process/phases/PHASE_ONETOONES_CROSS_CHAPTER_WS_HIERARCHY_P1_REPORT.md) | ONETOONES_CROSS_CHAPTER_WS_HIERARCHY_P1: REPORT（Merge Evidence は develop merge 後に追記）。 |
| [phases/PHASE_WORKSPACE_CHAPTER_FIT_GAP_P1_PLAN.md](process/phases/PHASE_WORKSPACE_CHAPTER_FIT_GAP_P1_PLAN.md) | WORKSPACE_CHAPTER_FIT_GAP_P1: workspace vs Chapter 調査 PLAN。 |
| [phases/PHASE_WORKSPACE_CHAPTER_FIT_GAP_P1_WORKLOG.md](process/phases/PHASE_WORKSPACE_CHAPTER_FIT_GAP_P1_WORKLOG.md) | WORKSPACE_CHAPTER_FIT_GAP_P1: WORKLOG。 |
| [phases/PHASE_WORKSPACE_CHAPTER_FIT_GAP_P1_REPORT.md](process/phases/PHASE_WORKSPACE_CHAPTER_FIT_GAP_P1_REPORT.md) | WORKSPACE_CHAPTER_FIT_GAP_P1: REPORT。 |
| [phases/PHASE_ONETOONES_P5_LEADS_PLAN.md](process/phases/PHASE_ONETOONES_P5_LEADS_PLAN.md) | ONETOONES-P5: Members/Dashboard 導線・次の 1to1 PLAN。 |
| [phases/PHASE_ONETOONES_P5_LEADS_WORKLOG.md](process/phases/PHASE_ONETOONES_P5_LEADS_WORKLOG.md) | ONETOONES-P5: WORKLOG。 |
| [phases/PHASE_ONETOONES_P5_LEADS_REPORT.md](process/phases/PHASE_ONETOONES_P5_LEADS_REPORT.md) | ONETOONES-P5: REPORT。 |
| [phases/PHASE_DASHBOARD_P7_1_UI_PLAN.md](process/phases/PHASE_DASHBOARD_P7_1_UI_PLAN.md) | DASHBOARD-P7-1: Dashboard モック寄せ UI 再構成 PLAN。 |
| [phases/PHASE_DASHBOARD_P7_1_UI_WORKLOG.md](process/phases/PHASE_DASHBOARD_P7_1_UI_WORKLOG.md) | DASHBOARD-P7-1: WORKLOG。 |
| [phases/PHASE_DASHBOARD_P7_1_UI_REPORT.md](process/phases/PHASE_DASHBOARD_P7_1_UI_REPORT.md) | DASHBOARD-P7-1: REPORT。 |
| [phases/PHASE_DASHBOARD_P7_2_DATA_ACTIONS_PLAN.md](process/phases/PHASE_DASHBOARD_P7_2_DATA_ACTIONS_PLAN.md) | DASHBOARD-P7-2: Dashboard データ・導線 PLAN。 |
| [phases/PHASE_DASHBOARD_P7_2_DATA_ACTIONS_WORKLOG.md](process/phases/PHASE_DASHBOARD_P7_2_DATA_ACTIONS_WORKLOG.md) | DASHBOARD-P7-2: WORKLOG。 |
| [phases/PHASE_DASHBOARD_P7_2_DATA_ACTIONS_REPORT.md](process/phases/PHASE_DASHBOARD_P7_2_DATA_ACTIONS_REPORT.md) | DASHBOARD-P7-2: REPORT。 |
| [phases/PHASE_DASHBOARD_P7_3_FINISHING_PLAN.md](process/phases/PHASE_DASHBOARD_P7_3_FINISHING_PLAN.md) | DASHBOARD-P7-3: Dashboard 仕上げ PLAN。 |
| [phases/PHASE_DASHBOARD_P7_3_FINISHING_WORKLOG.md](process/phases/PHASE_DASHBOARD_P7_3_FINISHING_WORKLOG.md) | DASHBOARD-P7-3: WORKLOG。 |
| [phases/PHASE_DASHBOARD_P7_3_FINISHING_REPORT.md](process/phases/PHASE_DASHBOARD_P7_3_FINISHING_REPORT.md) | DASHBOARD-P7-3: REPORT。 |
| [phases/PHASE_DASHBOARD_TASKS_ALIGNMENT_P1_PLAN.md](process/phases/PHASE_DASHBOARD_TASKS_ALIGNMENT_P1_PLAN.md) | DASHBOARD-TASKS-ALIGNMENT-P1: Dashboard 役割・Tasks 再定義 PLAN。 |
| [phases/PHASE_DASHBOARD_TASKS_ALIGNMENT_P1_WORKLOG.md](process/phases/PHASE_DASHBOARD_TASKS_ALIGNMENT_P1_WORKLOG.md) | DASHBOARD-TASKS-ALIGNMENT-P1: WORKLOG。 |
| [phases/PHASE_DASHBOARD_TASKS_ALIGNMENT_P1_REPORT.md](process/phases/PHASE_DASHBOARD_TASKS_ALIGNMENT_P1_REPORT.md) | DASHBOARD-TASKS-ALIGNMENT-P1: REPORT。 |
| [phases/PHASE_DASHBOARD_TASKS_ALIGNMENT_P2_PLAN.md](process/phases/PHASE_DASHBOARD_TASKS_ALIGNMENT_P2_PLAN.md) | DASHBOARD-TASKS-ALIGNMENT-P2: meeting_follow_up 突合 PLAN。 |
| [phases/PHASE_DASHBOARD_TASKS_ALIGNMENT_P2_WORKLOG.md](process/phases/PHASE_DASHBOARD_TASKS_ALIGNMENT_P2_WORKLOG.md) | DASHBOARD-TASKS-ALIGNMENT-P2: WORKLOG。 |
| [phases/PHASE_DASHBOARD_TASKS_ALIGNMENT_P2_REPORT.md](process/phases/PHASE_DASHBOARD_TASKS_ALIGNMENT_P2_REPORT.md) | DASHBOARD-TASKS-ALIGNMENT-P2: REPORT。 |
| [phases/PHASE_DASHBOARD_STALE_WORKSPACE_SCOPE_P1_PLAN.md](process/phases/PHASE_DASHBOARD_STALE_WORKSPACE_SCOPE_P1_PLAN.md) | DASHBOARD-STALE-WORKSPACE-SCOPE-P1: stale×workspace 設計 PLAN。 |
| [phases/PHASE_DASHBOARD_STALE_WORKSPACE_SCOPE_P1_WORKLOG.md](process/phases/PHASE_DASHBOARD_STALE_WORKSPACE_SCOPE_P1_WORKLOG.md) | DASHBOARD-STALE-WORKSPACE-SCOPE-P1: WORKLOG。 |
| [phases/PHASE_DASHBOARD_STALE_WORKSPACE_SCOPE_P1_REPORT.md](process/phases/PHASE_DASHBOARD_STALE_WORKSPACE_SCOPE_P1_REPORT.md) | DASHBOARD-STALE-WORKSPACE-SCOPE-P1: REPORT。 |
| [phases/PHASE_MEMBER_SUMMARY_WORKSPACE_NULL_P1_PLAN.md](process/phases/PHASE_MEMBER_SUMMARY_WORKSPACE_NULL_P1_PLAN.md) | MEMBER-SUMMARY-WORKSPACE-NULL-P1: MemberSummaryQuery workspace OR NULL PLAN。 |
| [phases/PHASE_MEMBER_SUMMARY_WORKSPACE_NULL_P1_WORKLOG.md](process/phases/PHASE_MEMBER_SUMMARY_WORKSPACE_NULL_P1_WORKLOG.md) | MEMBER-SUMMARY-WORKSPACE-NULL-P1: WORKLOG。 |
| [phases/PHASE_MEMBER_SUMMARY_WORKSPACE_NULL_P1_REPORT.md](process/phases/PHASE_MEMBER_SUMMARY_WORKSPACE_NULL_P1_REPORT.md) | MEMBER-SUMMARY-WORKSPACE-NULL-P1: REPORT。 |
| [phases/PHASE_DASHBOARD_STALE_WORKSPACE_P2_PLAN.md](process/phases/PHASE_DASHBOARD_STALE_WORKSPACE_P2_PLAN.md) | DASHBOARD-STALE-WORKSPACE-P2: stale peer / workspace 整理 PLAN。 |
| [phases/PHASE_DASHBOARD_STALE_WORKSPACE_P2_WORKLOG.md](process/phases/PHASE_DASHBOARD_STALE_WORKSPACE_P2_WORKLOG.md) | DASHBOARD-STALE-WORKSPACE-P2: WORKLOG。 |
| [phases/PHASE_DASHBOARD_STALE_WORKSPACE_P2_REPORT.md](process/phases/PHASE_DASHBOARD_STALE_WORKSPACE_P2_REPORT.md) | DASHBOARD-STALE-WORKSPACE-P2: REPORT。 |
| [phases/PHASE_DASHBOARD_ONETOONES_SUMMARY_EXPANSION_P1_PLAN.md](process/phases/PHASE_DASHBOARD_ONETOONES_SUMMARY_EXPANSION_P1_PLAN.md) | DASHBOARD-ONETOONES-SUMMARY-EXPANSION-P1: 1to1 KPI 総登録/予定/キャンセル補助表示 PLAN。 |
| [phases/PHASE_DASHBOARD_ONETOONES_SUMMARY_EXPANSION_P1_WORKLOG.md](process/phases/PHASE_DASHBOARD_ONETOONES_SUMMARY_EXPANSION_P1_WORKLOG.md) | DASHBOARD-ONETOONES-SUMMARY-EXPANSION-P1: WORKLOG。 |
| [phases/PHASE_DASHBOARD_ONETOONES_SUMMARY_EXPANSION_P1_REPORT.md](process/phases/PHASE_DASHBOARD_ONETOONES_SUMMARY_EXPANSION_P1_REPORT.md) | DASHBOARD-ONETOONES-SUMMARY-EXPANSION-P1: REPORT（Merge Evidence）。 |
| [phases/PHASE_MEMBERS_WORKSPACE_BACKFILL_P1_PLAN.md](process/phases/PHASE_MEMBERS_WORKSPACE_BACKFILL_P1_PLAN.md) | MEMBERS-WORKSPACE-BACKFILL-P1: members.workspace_id PLAN。 |
| [phases/PHASE_MEMBERS_WORKSPACE_BACKFILL_P1_WORKLOG.md](process/phases/PHASE_MEMBERS_WORKSPACE_BACKFILL_P1_WORKLOG.md) | MEMBERS-WORKSPACE-BACKFILL-P1: WORKLOG。 |
| [phases/PHASE_MEMBERS_WORKSPACE_BACKFILL_P1_REPORT.md](process/phases/PHASE_MEMBERS_WORKSPACE_BACKFILL_P1_REPORT.md) | MEMBERS-WORKSPACE-BACKFILL-P1: REPORT。 |
| [phases/PHASE_M8_6_MEMBERS_NCAST_PROFILE_URL_SSOT_SYNC_PLAN.md](process/phases/PHASE_M8_6_MEMBERS_NCAST_PROFILE_URL_SSOT_SYNC_PLAN.md) | M8.6: members.ncast_profile_url SSOT反映 PLAN。 |
| [phases/PHASE_M8_6_MEMBERS_NCAST_PROFILE_URL_SSOT_SYNC_WORKLOG.md](process/phases/PHASE_M8_6_MEMBERS_NCAST_PROFILE_URL_SSOT_SYNC_WORKLOG.md) | M8.6: WORKLOG。 |
| [phases/PHASE_M8_6_MEMBERS_NCAST_PROFILE_URL_SSOT_SYNC_REPORT.md](process/phases/PHASE_M8_6_MEMBERS_NCAST_PROFILE_URL_SSOT_SYNC_REPORT.md) | M8.6: REPORT。 |
| [phases/PHASE_ADMIN_GLOBAL_OWNER_SPEC003_FOLLOWUP_PLAN.md](process/phases/PHASE_ADMIN_GLOBAL_OWNER_SPEC003_FOLLOWUP_PLAN.md) | ADMIN_GLOBAL_OWNER_SPEC003_FOLLOWUP: `/settings` 例外・1to1 owner フィルタ削除・§5.1 補足・死蔵 JS 削除 PLAN。 |
| [phases/PHASE_ADMIN_GLOBAL_OWNER_SPEC003_FOLLOWUP_WORKLOG.md](process/phases/PHASE_ADMIN_GLOBAL_OWNER_SPEC003_FOLLOWUP_WORKLOG.md) | ADMIN_GLOBAL_OWNER_SPEC003_FOLLOWUP: WORKLOG。 |
| [phases/PHASE_ADMIN_GLOBAL_OWNER_SPEC003_FOLLOWUP_REPORT.md](process/phases/PHASE_ADMIN_GLOBAL_OWNER_SPEC003_FOLLOWUP_REPORT.md) | ADMIN_GLOBAL_OWNER_SPEC003_FOLLOWUP: REPORT（Merge Evidence 記載）。 |
| [phases/PHASE_DASHBOARD_WEEKLY_P1_PLAN.md](process/phases/PHASE_DASHBOARD_WEEKLY_P1_PLAN.md) | **DASHBOARD-WEEKLY-P1:** Dashboard ウィークリープレゼン原稿（SPEC-004）最小実装 PLAN。 |
| [phases/PHASE_DASHBOARD_WEEKLY_P1_WORKLOG.md](process/phases/PHASE_DASHBOARD_WEEKLY_P1_WORKLOG.md) | DASHBOARD-WEEKLY-P1: WORKLOG。 |
| [phases/PHASE_DASHBOARD_WEEKLY_P1_REPORT.md](process/phases/PHASE_DASHBOARD_WEEKLY_P1_REPORT.md) | DASHBOARD-WEEKLY-P1: REPORT。 |
| [phases/PHASE_119_dashboard_weekly_tabs_PLAN.md](process/phases/PHASE_119_dashboard_weekly_tabs_PLAN.md) | Phase 119: Dashboard プレゼン原稿タブ化 PLAN。 |
| [phases/PHASE_119_dashboard_weekly_tabs_WORKLOG.md](process/phases/PHASE_119_dashboard_weekly_tabs_WORKLOG.md) | Phase 119: Dashboard プレゼン原稿タブ化 WORKLOG。 |
| [phases/PHASE_119_dashboard_weekly_tabs_REPORT.md](process/phases/PHASE_119_dashboard_weekly_tabs_REPORT.md) | Phase 119: Dashboard プレゼン原稿タブ化 REPORT。 |
| [phases/PHASE_AXIOS_SUPPLY_CHAIN_INVESTIGATION_PLAN.md](process/phases/PHASE_AXIOS_SUPPLY_CHAIN_INVESTIGATION_PLAN.md) | AXIOS-SC-2026-03: axios サプライチェーン侵害 影響調査 PLAN。 |
| [phases/PHASE_AXIOS_SUPPLY_CHAIN_INVESTIGATION_WORKLOG.md](process/phases/PHASE_AXIOS_SUPPLY_CHAIN_INVESTIGATION_WORKLOG.md) | AXIOS-SC-2026-03: WORKLOG（コマンド・証拠）。 |
| [phases/PHASE_AXIOS_SUPPLY_CHAIN_INVESTIGATION_REPORT.md](process/phases/PHASE_AXIOS_SUPPLY_CHAIN_INVESTIGATION_REPORT.md) | AXIOS-SC-2026-03: REPORT（結論 SAFE・根拠）。 |
| [phases/PHASE_BO_AUDIT_P1_PLAN.md](process/phases/PHASE_BO_AUDIT_P1_PLAN.md) | BO-AUDIT-P1: BO 保存監査ログ設計・Dashboard `bo_assigned` PLAN。 |
| [phases/PHASE_BO_AUDIT_P1_WORKLOG.md](process/phases/PHASE_BO_AUDIT_P1_WORKLOG.md) | BO-AUDIT-P1: WORKLOG。 |
| [phases/PHASE_BO_AUDIT_P1_REPORT.md](process/phases/PHASE_BO_AUDIT_P1_REPORT.md) | BO-AUDIT-P1: REPORT。 |
| [phases/PHASE_BO_AUDIT_P2_PLAN.md](process/phases/PHASE_BO_AUDIT_P2_PLAN.md) | BO-AUDIT-P2: レガシー BO 監査・workspace・actor PLAN。 |
| [phases/PHASE_BO_AUDIT_P2_WORKLOG.md](process/phases/PHASE_BO_AUDIT_P2_WORKLOG.md) | BO-AUDIT-P2: WORKLOG。 |
| [phases/PHASE_BO_AUDIT_P2_REPORT.md](process/phases/PHASE_BO_AUDIT_P2_REPORT.md) | BO-AUDIT-P2: REPORT。 |
| [phases/PHASE_BO_AUDIT_P3_PLAN.md](process/phases/PHASE_BO_AUDIT_P3_PLAN.md) | BO-AUDIT-P3: users/me と BO actor 一本化・workspace PLAN。 |
| [phases/PHASE_BO_AUDIT_P3_WORKLOG.md](process/phases/PHASE_BO_AUDIT_P3_WORKLOG.md) | BO-AUDIT-P3: WORKLOG。 |
| [phases/PHASE_BO_AUDIT_P3_REPORT.md](process/phases/PHASE_BO_AUDIT_P3_REPORT.md) | BO-AUDIT-P3: REPORT。 |
| [phases/PHASE_BO_AUDIT_P4_PLAN.md](process/phases/PHASE_BO_AUDIT_P4_PLAN.md) | BO-AUDIT-P4: `default_workspace_id`・me/actor 整合・Dashboard workspace 表示方針 PLAN。 |
| [phases/PHASE_BO_AUDIT_P4_WORKLOG.md](process/phases/PHASE_BO_AUDIT_P4_WORKLOG.md) | BO-AUDIT-P4: WORKLOG。 |
| [phases/PHASE_BO_AUDIT_P4_REPORT.md](process/phases/PHASE_BO_AUDIT_P4_REPORT.md) | BO-AUDIT-P4: REPORT。 |
| [phases/PHASE_BO_AUDIT_P5_PLAN.md](process/phases/PHASE_BO_AUDIT_P5_PLAN.md) | BO-AUDIT-P5: 所属チャプター設定 UI・me 連携 PLAN。 |
| [phases/PHASE_BO_AUDIT_P5_WORKLOG.md](process/phases/PHASE_BO_AUDIT_P5_WORKLOG.md) | BO-AUDIT-P5: WORKLOG。 |
| [phases/PHASE_BO_AUDIT_P5_REPORT.md](process/phases/PHASE_BO_AUDIT_P5_REPORT.md) | BO-AUDIT-P5: REPORT。 |
| [phases/PHASE_CONNECTIONS_BO_MEMBER_CATEGORY_DISPLAY_IMPLEMENT_PLAN.md](process/phases/PHASE_CONNECTIONS_BO_MEMBER_CATEGORY_DISPLAY_IMPLEMENT_PLAN.md) | CONNECTIONS_BO_MEMBER_CATEGORY_DISPLAY_IMPLEMENT: BO/Autocomplete/Relationship Log にカテゴリ副行 PLAN（[SSOT](SSOT/CONNECTIONS_BO_MEMBER_CATEGORY_DISPLAY.md)）。 |
| [phases/PHASE_CONNECTIONS_BO_MEMBER_CATEGORY_DISPLAY_IMPLEMENT_WORKLOG.md](process/phases/PHASE_CONNECTIONS_BO_MEMBER_CATEGORY_DISPLAY_IMPLEMENT_WORKLOG.md) | CONNECTIONS_BO_MEMBER_CATEGORY_DISPLAY_IMPLEMENT: WORKLOG。 |
| [phases/PHASE_CONNECTIONS_BO_MEMBER_CATEGORY_DISPLAY_IMPLEMENT_REPORT.md](process/phases/PHASE_CONNECTIONS_BO_MEMBER_CATEGORY_DISPLAY_IMPLEMENT_REPORT.md) | CONNECTIONS_BO_MEMBER_CATEGORY_DISPLAY_IMPLEMENT: REPORT。 |
| [phases/PHASE_CONTACT_LOGIC_ALIGNMENT_ANALYSIS_PLAN.md](process/phases/PHASE_CONTACT_LOGIC_ALIGNMENT_ANALYSIS_PLAN.md) | CONTACT_LOGIC_ALIGNMENT_ANALYSIS: SSOT 整理 PLAN。 |
| [phases/PHASE_CONTACT_LOGIC_ALIGNMENT_ANALYSIS_WORKLOG.md](process/phases/PHASE_CONTACT_LOGIC_ALIGNMENT_ANALYSIS_WORKLOG.md) | CONTACT_LOGIC_ALIGNMENT_ANALYSIS: WORKLOG。 |
| [phases/PHASE_CONTACT_LOGIC_ALIGNMENT_ANALYSIS_REPORT.md](process/phases/PHASE_CONTACT_LOGIC_ALIGNMENT_ANALYSIS_REPORT.md) | CONTACT_LOGIC_ALIGNMENT_ANALYSIS: REPORT。 |
| [phases/PHASE_CONN_PARTICIPANTS_ALIGNMENT_P0_PLAN.md](process/phases/PHASE_CONN_PARTICIPANTS_ALIGNMENT_P0_PLAN.md) | CONN-PARTICIPANTS-ALIGN-P0: SPEC-007 関連・Connections/BO/participants 整合 **調査** PLAN（実装なし）。 |
| [phases/PHASE_CONN_PARTICIPANTS_ALIGNMENT_P0_WORKLOG.md](process/phases/PHASE_CONN_PARTICIPANTS_ALIGNMENT_P0_WORKLOG.md) | CONN-PARTICIPANTS-ALIGN-P0: WORKLOG。 |
| [phases/PHASE_CONN_PARTICIPANTS_ALIGNMENT_P0_REPORT.md](process/phases/PHASE_CONN_PARTICIPANTS_ALIGNMENT_P0_REPORT.md) | CONN-PARTICIPANTS-ALIGN-P0: REPORT（現状・ギャップ・最小変更単位・次 Phase 対象ファイル）。 |
| [phases/PHASE_CONN_BO_PARTICIPANT_REQUIRED_P1_PLAN.md](process/phases/PHASE_CONN_BO_PARTICIPANT_REQUIRED_P1_PLAN.md) | CONN-BO-PARTICIPANT-REQUIRED-P1: BO 保存で participant 未存在を 422（SPEC-007）PLAN。 |
| [phases/PHASE_CONN_BO_PARTICIPANT_REQUIRED_P1_WORKLOG.md](process/phases/PHASE_CONN_BO_PARTICIPANT_REQUIRED_P1_WORKLOG.md) | CONN-BO-PARTICIPANT-REQUIRED-P1: WORKLOG。 |
| [phases/PHASE_CONN_BO_PARTICIPANT_REQUIRED_P1_REPORT.md](process/phases/PHASE_CONN_BO_PARTICIPANT_REQUIRED_P1_REPORT.md) | CONN-BO-PARTICIPANT-REQUIRED-P1: REPORT（禁止内容・責務・互換・UI 引き継ぎ）。 |
| [phases/PHASE_CONN_LEFT_PANE_MEETING_P1_PLAN.md](process/phases/PHASE_CONN_LEFT_PANE_MEETING_P1_PLAN.md) | CONN-LEFT-PANE-MEETING-P1: Connections 左ペインを参加者のみ表示 PLAN。 |
| [phases/PHASE_CONN_LEFT_PANE_MEETING_P1_WORKLOG.md](process/phases/PHASE_CONN_LEFT_PANE_MEETING_P1_WORKLOG.md) | CONN-LEFT-PANE-MEETING-P1: WORKLOG。 |
| [phases/PHASE_CONN_LEFT_PANE_MEETING_P1_REPORT.md](process/phases/PHASE_CONN_LEFT_PANE_MEETING_P1_REPORT.md) | CONN-LEFT-PANE-MEETING-P1: REPORT（API/フロント方針・type 表・残課題）。 |
| [phases/PHASE_CONN_BO_UX_GUARDS_P1_PLAN.md](process/phases/PHASE_CONN_BO_UX_GUARDS_P1_PLAN.md) | CONN-BO-UX-GUARDS-P1: Connections BO 割当 UX ガード（保存前・422・コピー）PLAN（SPEC-007）。 |
| [phases/PHASE_CONN_BO_UX_GUARDS_P1_WORKLOG.md](process/phases/PHASE_CONN_BO_UX_GUARDS_P1_WORKLOG.md) | CONN-BO-UX-GUARDS-P1: WORKLOG。 |
| [phases/PHASE_CONN_BO_UX_GUARDS_P1_REPORT.md](process/phases/PHASE_CONN_BO_UX_GUARDS_P1_REPORT.md) | CONN-BO-UX-GUARDS-P1: REPORT（保存前/API ガード・文言・proxy 将来影響）。 |
| [phases/PHASE_MEMBERS_DEDUP_RUNBOOK_P0_PLAN.md](process/phases/PHASE_MEMBERS_DEDUP_RUNBOOK_P0_PLAN.md) | MEMBERS-DEDUP-RUNBOOK-P0: members 重複・マージ運用 Runbook（SPEC-008）PLAN（実装なし）。 |
| [phases/PHASE_MEMBERS_DEDUP_RUNBOOK_P0_WORKLOG.md](process/phases/PHASE_MEMBERS_DEDUP_RUNBOOK_P0_WORKLOG.md) | MEMBERS-DEDUP-RUNBOOK-P0: WORKLOG。 |
| [phases/PHASE_MEMBERS_DEDUP_RUNBOOK_P0_REPORT.md](process/phases/PHASE_MEMBERS_DEDUP_RUNBOOK_P0_REPORT.md) | MEMBERS-DEDUP-RUNBOOK-P0: REPORT（発生条件・影響・案 A/B/C・次実装）。 |
| [phases/PHASE_MEMBERS_MERGE_ASSIST_P1_PLAN.md](process/phases/PHASE_MEMBERS_MERGE_ASSIST_P1_PLAN.md) | MEMBERS-MERGE-ASSIST-P1: 管理者 member マージ API・UI PLAN（SPEC-008）。 |
| [phases/PHASE_MEMBERS_MERGE_ASSIST_P1_WORKLOG.md](process/phases/PHASE_MEMBERS_MERGE_ASSIST_P1_WORKLOG.md) | MEMBERS-MERGE-ASSIST-P1: WORKLOG。 |
| [phases/PHASE_MEMBERS_MERGE_ASSIST_P1_REPORT.md](process/phases/PHASE_MEMBERS_MERGE_ASSIST_P1_REPORT.md) | MEMBERS-MERGE-ASSIST-P1: REPORT（付け替え表・リスク・未対応）。 |
| [phases/PHASE_CONTACT_DISPLAY_IMPROVEMENT_IMPLEMENT_PLAN.md](process/phases/PHASE_CONTACT_DISPLAY_IMPROVEMENT_IMPLEMENT_PLAN.md) | CONTACT_DISPLAY_IMPROVEMENT_IMPLEMENT: 999 表示・補助文 PLAN。 |
| [phases/PHASE_CONTACT_DISPLAY_IMPROVEMENT_IMPLEMENT_WORKLOG.md](process/phases/PHASE_CONTACT_DISPLAY_IMPROVEMENT_IMPLEMENT_WORKLOG.md) | CONTACT_DISPLAY_IMPROVEMENT_IMPLEMENT: WORKLOG。 |
| [phases/PHASE_CONTACT_DISPLAY_IMPROVEMENT_IMPLEMENT_REPORT.md](process/phases/PHASE_CONTACT_DISPLAY_IMPROVEMENT_IMPLEMENT_REPORT.md) | CONTACT_DISPLAY_IMPROVEMENT_IMPLEMENT: REPORT。 |
| [phases/PHASE_MEMBER_DISPLAY_HELPER_UNIFICATION_PLAN.md](process/phases/PHASE_MEMBER_DISPLAY_HELPER_UNIFICATION_PLAN.md) | MEMBER_DISPLAY_HELPER_UNIFICATION: `memberDisplay.js` 共通化 PLAN。 |
| [phases/PHASE_MEMBER_DISPLAY_HELPER_UNIFICATION_WORKLOG.md](process/phases/PHASE_MEMBER_DISPLAY_HELPER_UNIFICATION_WORKLOG.md) | MEMBER_DISPLAY_HELPER_UNIFICATION: WORKLOG。 |
| [phases/PHASE_MEMBER_DISPLAY_HELPER_UNIFICATION_REPORT.md](process/phases/PHASE_MEMBER_DISPLAY_HELPER_UNIFICATION_REPORT.md) | MEMBER_DISPLAY_HELPER_UNIFICATION: REPORT。 |
| [phases/PHASE_WORKSPACE_SINGLE_CHAPTER_ASSUMPTION_PLAN.md](process/phases/PHASE_WORKSPACE_SINGLE_CHAPTER_ASSUMPTION_PLAN.md) | WORKSPACE-SINGLE-CHAPTER-ASSUMPTION: BNI 前提 1 user=1 workspace SSOT 固定 PLAN。 |
| [phases/PHASE_WORKSPACE_SINGLE_CHAPTER_ASSUMPTION_WORKLOG.md](process/phases/PHASE_WORKSPACE_SINGLE_CHAPTER_ASSUMPTION_WORKLOG.md) | WORKSPACE-SINGLE-CHAPTER-ASSUMPTION: WORKLOG。 |
| [phases/PHASE_WORKSPACE_SINGLE_CHAPTER_ASSUMPTION_REPORT.md](process/phases/PHASE_WORKSPACE_SINGLE_CHAPTER_ASSUMPTION_REPORT.md) | WORKSPACE-SINGLE-CHAPTER-ASSUMPTION: REPORT。 |
| [process/ONETOONES_P1_P4_SUMMARY.md](process/ONETOONES_P1_P4_SUMMARY.md) | **ONETOONES P1〜P4 総括**（実運用到達・設計決定・Gap・優先順位）。 |
| [phases/PHASE12_RELIGO_BOARD_UX_REFRESH_PLAN.md](process/phases/PHASE12_RELIGO_BOARD_UX_REFRESH_PLAN.md) | Phase12 Religo: Board UX Refresh PLAN。 |
| [phases/PHASE12_RELIGO_BOARD_UX_REFRESH_WORKLOG.md](process/phases/PHASE12_RELIGO_BOARD_UX_REFRESH_WORKLOG.md) | Phase12 Religo: Board UX WORKLOG。 |
| [phases/PHASE12_RELIGO_BOARD_UX_REFRESH_REPORT.md](process/phases/PHASE12_RELIGO_BOARD_UX_REFRESH_REPORT.md) | Phase12 Religo: Board UX REPORT。 |
| [phases/PHASE12S_RELIGO_BOARD_MUI_POLISH_PLAN.md](process/phases/PHASE12S_RELIGO_BOARD_MUI_POLISH_PLAN.md) | Phase12S Religo: Board MUI 骨格・余白・階層 PLAN。 |
| [phases/PHASE12S_RELIGO_BOARD_MUI_POLISH_WORKLOG.md](process/phases/PHASE12S_RELIGO_BOARD_MUI_POLISH_WORKLOG.md) | Phase12S Religo: Board MUI Polish WORKLOG。 |
| [phases/PHASE12S_RELIGO_BOARD_MUI_POLISH_REPORT.md](process/phases/PHASE12S_RELIGO_BOARD_MUI_POLISH_REPORT.md) | Phase12S Religo: Board MUI Polish REPORT。 |
| [phases/PHASE12T_RELIGO_ADMIN_THEME_SSOT_PLAN.md](process/phases/PHASE12T_RELIGO_ADMIN_THEME_SSOT_PLAN.md) | Phase12T Religo: Admin Theme SSOT + 適用 PLAN。 |
| [phases/PHASE12T_RELIGO_ADMIN_THEME_SSOT_WORKLOG.md](process/phases/PHASE12T_RELIGO_ADMIN_THEME_SSOT_WORKLOG.md) | Phase12T Religo: Admin Theme SSOT WORKLOG。 |
| [phases/PHASE12T_RELIGO_ADMIN_THEME_SSOT_REPORT.md](process/phases/PHASE12T_RELIGO_ADMIN_THEME_SSOT_REPORT.md) | Phase12T Religo: Admin Theme SSOT REPORT。 |
| [phases/PHASE_G1_PHASE12T_AND_M4_INTEGRATION_PLAN.md](process/phases/PHASE_G1_PHASE12T_AND_M4_INTEGRATION_PLAN.md) | Phase G1: phase12t と M4 UI suite の Git 整合 PLAN。 |
| [phases/PHASE_G1_PHASE12T_AND_M4_INTEGRATION_WORKLOG.md](process/phases/PHASE_G1_PHASE12T_AND_M4_INTEGRATION_WORKLOG.md) | Phase G1: Git 整合 WORKLOG。 |
| [phases/PHASE_G1_PHASE12T_AND_M4_INTEGRATION_REPORT.md](process/phases/PHASE_G1_PHASE12T_AND_M4_INTEGRATION_REPORT.md) | Phase G1: Git 整合 REPORT。 |
| [phases/PHASE_G2_SSOT_DOCS_ALIGNMENT_PLAN.md](process/phases/PHASE_G2_SSOT_DOCS_ALIGNMENT_PLAN.md) | Phase G2: SSOT / docs alignment after G1 PLAN。 |
| [phases/PHASE_G2_SSOT_DOCS_ALIGNMENT_WORKLOG.md](process/phases/PHASE_G2_SSOT_DOCS_ALIGNMENT_WORKLOG.md) | Phase G2: SSOT/docs alignment WORKLOG。 |
| [phases/PHASE_G2_SSOT_DOCS_ALIGNMENT_REPORT.md](process/phases/PHASE_G2_SSOT_DOCS_ALIGNMENT_REPORT.md) | Phase G2: SSOT/docs alignment REPORT。 |
| [phases/PHASE_G3_IMPLEMENTATION_RESIDUE_TRIAGE_PLAN.md](process/phases/PHASE_G3_IMPLEMENTATION_RESIDUE_TRIAGE_PLAN.md) | Phase G3: Implementation residue triage PLAN。 |
| [phases/PHASE_G3_IMPLEMENTATION_RESIDUE_TRIAGE_WORKLOG.md](process/phases/PHASE_G3_IMPLEMENTATION_RESIDUE_TRIAGE_WORKLOG.md) | Phase G3: Implementation residue triage WORKLOG。 |
| [phases/PHASE_G3_IMPLEMENTATION_RESIDUE_TRIAGE_REPORT.md](process/phases/PHASE_G3_IMPLEMENTATION_RESIDUE_TRIAGE_REPORT.md) | Phase G3: Implementation residue triage REPORT。 |
| [phases/PHASE_G4_CSV_IMPORT_IMPLEMENTATION_BUNDLE_PLAN.md](process/phases/PHASE_G4_CSV_IMPORT_IMPLEMENTATION_BUNDLE_PLAN.md) | Phase G4: CSV import implementation bundle PLAN。 |
| [phases/PHASE_G4_CSV_IMPORT_IMPLEMENTATION_BUNDLE_WORKLOG.md](process/phases/PHASE_G4_CSV_IMPORT_IMPLEMENTATION_BUNDLE_WORKLOG.md) | Phase G4: CSV import implementation bundle WORKLOG。 |
| [phases/PHASE_G4_CSV_IMPORT_IMPLEMENTATION_BUNDLE_REPORT.md](process/phases/PHASE_G4_CSV_IMPORT_IMPLEMENTATION_BUNDLE_REPORT.md) | Phase G4: CSV import implementation bundle REPORT。 |
| [phases/PHASE_G5_MOCK_ASSET_ALIGNMENT_PLAN.md](process/phases/PHASE_G5_MOCK_ASSET_ALIGNMENT_PLAN.md) | Phase G5: mock asset / reference file alignment PLAN。 |
| [phases/PHASE_G5_MOCK_ASSET_ALIGNMENT_WORKLOG.md](process/phases/PHASE_G5_MOCK_ASSET_ALIGNMENT_WORKLOG.md) | Phase G5: mock asset / reference file alignment WORKLOG。 |
| [phases/PHASE_G5_MOCK_ASSET_ALIGNMENT_REPORT.md](process/phases/PHASE_G5_MOCK_ASSET_ALIGNMENT_REPORT.md) | Phase G5: mock asset / reference file alignment REPORT。 |
| [phases/PHASE_G6_CURSOR_TOOLING_POLICY_ALIGNMENT_PLAN.md](process/phases/PHASE_G6_CURSOR_TOOLING_POLICY_ALIGNMENT_PLAN.md) | Phase G6: .cursor tooling policy alignment PLAN。 |
| [phases/PHASE_G6_CURSOR_TOOLING_POLICY_ALIGNMENT_WORKLOG.md](process/phases/PHASE_G6_CURSOR_TOOLING_POLICY_ALIGNMENT_WORKLOG.md) | Phase G6: .cursor tooling policy alignment WORKLOG。 |
| [phases/PHASE_G6_CURSOR_TOOLING_POLICY_ALIGNMENT_REPORT.md](process/phases/PHASE_G6_CURSOR_TOOLING_POLICY_ALIGNMENT_REPORT.md) | Phase G6: .cursor tooling policy alignment REPORT。 |
| [phases/PHASE_G10_PHASE13_REMOVE_ROUND_REWORK_PLAN.md](process/phases/PHASE_G10_PHASE13_REMOVE_ROUND_REWORK_PLAN.md) | Phase G10: phase13 remove round rework PLAN。 |
| [phases/PHASE_G10_PHASE13_REMOVE_ROUND_REWORK_WORKLOG.md](process/phases/PHASE_G10_PHASE13_REMOVE_ROUND_REWORK_WORKLOG.md) | Phase G10: phase13 remove round rework WORKLOG。 |
| [phases/PHASE_G10_PHASE13_REMOVE_ROUND_REWORK_REPORT.md](process/phases/PHASE_G10_PHASE13_REMOVE_ROUND_REWORK_REPORT.md) | Phase G10: phase13 remove round rework REPORT。 |
| [phases/PHASE_G11_BREAKOUT_DUPLICATE_MEMBER_SUPPORT_PLAN.md](process/phases/PHASE_G11_BREAKOUT_DUPLICATE_MEMBER_SUPPORT_PLAN.md) | Phase G11: DragonFly breakout duplicate member support PLAN。 |
| [phases/PHASE_G11_BREAKOUT_DUPLICATE_MEMBER_SUPPORT_WORKLOG.md](process/phases/PHASE_G11_BREAKOUT_DUPLICATE_MEMBER_SUPPORT_WORKLOG.md) | Phase G11: DragonFly breakout duplicate member support WORKLOG。 |
| [phases/PHASE_G11_BREAKOUT_DUPLICATE_MEMBER_SUPPORT_REPORT.md](process/phases/PHASE_G11_BREAKOUT_DUPLICATE_MEMBER_SUPPORT_REPORT.md) | Phase G11: DragonFly breakout duplicate member support REPORT。 |
| [phases/PHASE_G13_REPOSITORY_BRANCH_CLEANUP_FINAL_PLAN.md](process/phases/PHASE_G13_REPOSITORY_BRANCH_CLEANUP_FINAL_PLAN.md) | Phase G13: Repository Branch Cleanup Final PLAN。 |
| [phases/PHASE_G13_REPOSITORY_BRANCH_CLEANUP_FINAL_WORKLOG.md](process/phases/PHASE_G13_REPOSITORY_BRANCH_CLEANUP_FINAL_WORKLOG.md) | Phase G13: Repository Branch Cleanup Final WORKLOG。 |
| [phases/PHASE_G13_REPOSITORY_BRANCH_CLEANUP_FINAL_REPORT.md](process/phases/PHASE_G13_REPOSITORY_BRANCH_CLEANUP_FINAL_REPORT.md) | Phase G13: Repository Branch Cleanup Final REPORT。 |
| [phases/PHASE12R_RELIGO_ROADMAP_SSOT_PLAN.md](process/phases/PHASE12R_RELIGO_ROADMAP_SSOT_PLAN.md) | Phase12R Religo: 全体ロードマップ SSOT PLAN。 |
| [phases/PHASE12R_RELIGO_ROADMAP_SSOT_WORKLOG.md](process/phases/PHASE12R_RELIGO_ROADMAP_SSOT_WORKLOG.md) | Phase12R Religo: ロードマップ SSOT WORKLOG。 |
| [phases/PHASE12R_RELIGO_ROADMAP_SSOT_REPORT.md](process/phases/PHASE12R_RELIGO_ROADMAP_SSOT_REPORT.md) | Phase12R Religo: ロードマップ SSOT REPORT。 |
| [phases/PHASE12U_RELIGO_BOARD_3PANE_IA_PLAN.md](process/phases/PHASE12U_RELIGO_BOARD_3PANE_IA_PLAN.md) | Phase12U Religo: Board 3ペイン IA PLAN。 |
| [phases/PHASE12U_RELIGO_BOARD_3PANE_IA_WORKLOG.md](process/phases/PHASE12U_RELIGO_BOARD_3PANE_IA_WORKLOG.md) | Phase12U Religo: Board 3ペイン IA WORKLOG。 |
| [phases/PHASE12U_RELIGO_BOARD_3PANE_IA_REPORT.md](process/phases/PHASE12U_RELIGO_BOARD_3PANE_IA_REPORT.md) | Phase12U Religo: Board 3ペイン IA REPORT。 |
| [phases/PHASE12V_RELIGO_MEMBERS_MEETINGS_LIST_PLAN.md](process/phases/PHASE12V_RELIGO_MEMBERS_MEETINGS_LIST_PLAN.md) | Phase12V Religo: Members/Meetings List PLAN。 |
| [phases/PHASE12V_RELIGO_MEMBERS_MEETINGS_LIST_WORKLOG.md](process/phases/PHASE12V_RELIGO_MEMBERS_MEETINGS_LIST_WORKLOG.md) | Phase12V Religo: Members/Meetings List WORKLOG。 |
| [phases/PHASE12V_RELIGO_MEMBERS_MEETINGS_LIST_REPORT.md](process/phases/PHASE12V_RELIGO_MEMBERS_MEETINGS_LIST_REPORT.md) | Phase12V Religo: Members/Meetings List REPORT。 |
| [phases/PHASE12W_RELIGO_BOARD_SHORTCUT_PLAN.md](process/phases/PHASE12W_RELIGO_BOARD_SHORTCUT_PLAN.md) | Phase12W Religo: Board ショートカット導線 PLAN。 |
| [phases/PHASE12W_RELIGO_BOARD_SHORTCUT_WORKLOG.md](process/phases/PHASE12W_RELIGO_BOARD_SHORTCUT_WORKLOG.md) | Phase12W Religo: Board ショートカット WORKLOG。 |
| [phases/PHASE12W_RELIGO_BOARD_SHORTCUT_REPORT.md](process/phases/PHASE12W_RELIGO_BOARD_SHORTCUT_REPORT.md) | Phase12W Religo: Board ショートカット REPORT。 |
| [phases/PHASE16A_MEMBERS_REQUIREMENTS_PLAN.md](process/phases/PHASE16A_MEMBERS_REQUIREMENTS_PLAN.md) | Phase16A Religo: Members 要件棚卸し（SSOT 化）PLAN。 |
| [phases/PHASE16A_MEMBERS_REQUIREMENTS_WORKLOG.md](process/phases/PHASE16A_MEMBERS_REQUIREMENTS_WORKLOG.md) | Phase16A Religo: Members 要件 SSOT WORKLOG。 |
| [phases/PHASE16A_MEMBERS_REQUIREMENTS_REPORT.md](process/phases/PHASE16A_MEMBERS_REQUIREMENTS_REPORT.md) | Phase16A Religo: Members 要件 SSOT REPORT。 |
| [phases/PHASE16B_RELIGO_ADMIN_UI_MOCK_SYNC_PLAN.md](process/phases/PHASE16B_RELIGO_ADMIN_UI_MOCK_SYNC_PLAN.md) | Phase16B Religo: 管理画面 UI モック同期 PLAN。 |
| [phases/PHASE16B_RELIGO_ADMIN_UI_MOCK_SYNC_WORKLOG.md](process/phases/PHASE16B_RELIGO_ADMIN_UI_MOCK_SYNC_WORKLOG.md) | Phase16B Religo: 管理画面 UI モック同期 WORKLOG。 |
| [phases/PHASE16B_RELIGO_ADMIN_UI_MOCK_SYNC_REPORT.md](process/phases/PHASE16B_RELIGO_ADMIN_UI_MOCK_SYNC_REPORT.md) | Phase16B Religo: 管理画面 UI モック同期 REPORT。 |
| [phases/PHASE16C_SETTINGS_CRUD_AND_MEMBER_ACTIONS_PLAN.md](process/phases/PHASE16C_SETTINGS_CRUD_AND_MEMBER_ACTIONS_PLAN.md) | Phase16C Religo: Settings CRUD + RoleHistory + Members 最短操作 PLAN。 |
| [phases/PHASE16C_SETTINGS_CRUD_AND_MEMBER_ACTIONS_WORKLOG.md](process/phases/PHASE16C_SETTINGS_CRUD_AND_MEMBER_ACTIONS_WORKLOG.md) | Phase16C Religo: Settings CRUD + Members 仕上げ WORKLOG。 |
| [phases/PHASE16C_SETTINGS_CRUD_AND_MEMBER_ACTIONS_REPORT.md](process/phases/PHASE16C_SETTINGS_CRUD_AND_MEMBER_ACTIONS_REPORT.md) | Phase16C Religo: Settings CRUD + Members 仕上げ REPORT。 |
| [phases/PHASE17A_RELIGO_MEMBER_DRAWER_PLAN.md](process/phases/PHASE17A_RELIGO_MEMBER_DRAWER_PLAN.md) | Phase17A Religo: Members 詳細 Drawer + Memos/1to1 タブ PLAN。 |
| [phases/PHASE17A_RELIGO_MEMBER_DRAWER_WORKLOG.md](process/phases/PHASE17A_RELIGO_MEMBER_DRAWER_WORKLOG.md) | Phase17A Religo: Member Drawer WORKLOG。 |
| [phases/PHASE17A_RELIGO_MEMBER_DRAWER_REPORT.md](process/phases/PHASE17A_RELIGO_MEMBER_DRAWER_REPORT.md) | Phase17A Religo: Member Drawer REPORT。 |
| [phases/PHASE17B_RELIGO_MEETING_DRAWER_PLAN.md](process/phases/PHASE17B_RELIGO_MEETING_DRAWER_PLAN.md) | Phase17B Religo: Meetings 詳細 Drawer + 例会メモ PLAN。 |
| [phases/PHASE17B_RELIGO_MEETING_DRAWER_WORKLOG.md](process/phases/PHASE17B_RELIGO_MEETING_DRAWER_WORKLOG.md) | Phase17B Religo: Meeting Drawer WORKLOG。 |
| [phases/PHASE17B_RELIGO_MEETING_DRAWER_REPORT.md](process/phases/PHASE17B_RELIGO_MEETING_DRAWER_REPORT.md) | Phase17B Religo: Meeting Drawer REPORT。 |
| [phases/PHASE_M1_MEMBERS_GAP_PLAN.md](process/phases/PHASE_M1_MEMBERS_GAP_PLAN.md) | Phase M-1: Members Gap 解消（Docs）PLAN。 |
| [phases/PHASE_M1_MEMBERS_GAP_WORKLOG.md](process/phases/PHASE_M1_MEMBERS_GAP_WORKLOG.md) | Phase M-1: Members Gap WORKLOG。 |
| [phases/PHASE_M1_MEMBERS_GAP_REPORT.md](process/phases/PHASE_M1_MEMBERS_GAP_REPORT.md) | Phase M-1: Members Gap REPORT。 |
| [phases/PHASE_M2_MEMBERS_REQUIRED_COLUMNS_REPORT.md](process/phases/PHASE_M2_MEMBERS_REQUIRED_COLUMNS_REPORT.md) | Phase M-2: Members 必須列・サブタイトル REPORT。 |
| [phases/PHASE_M3_MEMBERS_FILTER_SORT_PLAN.md](process/phases/PHASE_M3_MEMBERS_FILTER_SORT_PLAN.md) | Phase M-3: Members 検索/フィルタ/ソート PLAN。 |
| [phases/PHASE_M3_MEMBERS_FILTER_SORT_WORKLOG.md](process/phases/PHASE_M3_MEMBERS_FILTER_SORT_WORKLOG.md) | Phase M-3: Members 検索/フィルタ/ソート WORKLOG。 |
| [phases/PHASE_M3_MEMBERS_FILTER_SORT_REPORT.md](process/phases/PHASE_M3_MEMBERS_FILTER_SORT_REPORT.md) | Phase M-3: Members 検索/フィルタ/ソート REPORT。 |
| [phases/PHASE_M4_MEMBERS_LAYOUT_PLAN.md](process/phases/PHASE_M4_MEMBERS_LAYOUT_PLAN.md) | Phase M-4: Members パッと見レイアウト（モック準拠）PLAN。統計カード・横並びフィルタバー・ブロック構成。 |
| [phases/PHASE_M4_MEMBERS_LAYOUT_WORKLOG.md](process/phases/PHASE_M4_MEMBERS_LAYOUT_WORKLOG.md) | Phase M-4: Members パッと見レイアウト WORKLOG。 |
| [phases/PHASE_M4_MEMBERS_LAYOUT_REPORT.md](process/phases/PHASE_M4_MEMBERS_LAYOUT_REPORT.md) | Phase M-4: Members パッと見レイアウト REPORT。 |
| [phases/PHASE_M4D_MEMBERS_LIST_CARD_PLAN.md](process/phases/PHASE_M4D_MEMBERS_LIST_CARD_PLAN.md) | Phase M4D: Members List/Card 表示切替 PLAN。 |
| [phases/PHASE_M4D_MEMBERS_LIST_CARD_WORKLOG.md](process/phases/PHASE_M4D_MEMBERS_LIST_CARD_WORKLOG.md) | Phase M4D: Members List/Card 表示切替 WORKLOG。 |
| [phases/PHASE_M4D_MEMBERS_LIST_CARD_REPORT.md](process/phases/PHASE_M4D_MEMBERS_LIST_CARD_REPORT.md) | Phase M4D: Members List/Card 表示切替 REPORT。 |
| [phases/PHASE_M4E_MEMBERS_CARD_LOGS_PLAN.md](process/phases/PHASE_M4E_MEMBERS_CARD_LOGS_PLAN.md) | Phase M4E: Members Card 関係ログ表示 PLAN。 |
| [phases/PHASE_M4E_MEMBERS_CARD_LOGS_WORKLOG.md](process/phases/PHASE_M4E_MEMBERS_CARD_LOGS_WORKLOG.md) | Phase M4E: Members Card 関係ログ表示 WORKLOG。 |
| [phases/PHASE_M4E_MEMBERS_CARD_LOGS_REPORT.md](process/phases/PHASE_M4E_MEMBERS_CARD_LOGS_REPORT.md) | Phase M4E: Members Card 関係ログ表示 REPORT。 |
| [phases/PHASE_M4F_MEMBERS_NAME_KANA_PLAN.md](process/phases/PHASE_M4F_MEMBERS_NAME_KANA_PLAN.md) | Phase M4F: Members 一覧かな表示 PLAN。 |
| [phases/PHASE_M4F_MEMBERS_NAME_KANA_WORKLOG.md](process/phases/PHASE_M4F_MEMBERS_NAME_KANA_WORKLOG.md) | Phase M4F: Members 一覧かな表示 WORKLOG。 |
| [phases/PHASE_M4F_MEMBERS_NAME_KANA_REPORT.md](process/phases/PHASE_M4F_MEMBERS_NAME_KANA_REPORT.md) | Phase M4F: Members 一覧かな表示 REPORT。 |
| [phases/PHASE_M4G_MEMBERS_GROUP_FILTER_PLAN.md](process/phases/PHASE_M4G_MEMBERS_GROUP_FILTER_PLAN.md) | Phase M4G: Members 大カテゴリ単独フィルタ追加 PLAN。 |
| [phases/PHASE_M4G_MEMBERS_GROUP_FILTER_WORKLOG.md](process/phases/PHASE_M4G_MEMBERS_GROUP_FILTER_WORKLOG.md) | Phase M4G: Members 大カテゴリ単独フィルタ追加 WORKLOG。 |
| [phases/PHASE_M4G_MEMBERS_GROUP_FILTER_REPORT.md](process/phases/PHASE_M4G_MEMBERS_GROUP_FILTER_REPORT.md) | Phase M4G: Members 大カテゴリ単独フィルタ追加 REPORT。 |
| [phases/PHASE_M4H_MEMBERS_CARD_RELATIONSHIP_SCORE_PLAN.md](process/phases/PHASE_M4H_MEMBERS_CARD_RELATIONSHIP_SCORE_PLAN.md) | Phase M4H: Members Card Relationship Score 表示 PLAN。 |
| [phases/PHASE_M4H_MEMBERS_CARD_RELATIONSHIP_SCORE_WORKLOG.md](process/phases/PHASE_M4H_MEMBERS_CARD_RELATIONSHIP_SCORE_WORKLOG.md) | Phase M4H: Members Card Relationship Score 表示 WORKLOG。 |
| [phases/PHASE_M4H_MEMBERS_CARD_RELATIONSHIP_SCORE_REPORT.md](process/phases/PHASE_M4H_MEMBERS_CARD_RELATIONSHIP_SCORE_REPORT.md) | Phase M4H: Members Card Relationship Score 表示 REPORT。 |
| [phases/PHASE_M4I_MEMBERS_DEFAULT_CARD_PLAN.md](process/phases/PHASE_M4I_MEMBERS_DEFAULT_CARD_PLAN.md) | Phase M4I: Members デフォルト表示を Card に変更 PLAN。 |
| [phases/PHASE_M4I_MEMBERS_DEFAULT_CARD_WORKLOG.md](process/phases/PHASE_M4I_MEMBERS_DEFAULT_CARD_WORKLOG.md) | Phase M4I: Members デフォルト表示を Card に変更 WORKLOG。 |
| [phases/PHASE_M4I_MEMBERS_DEFAULT_CARD_REPORT.md](process/phases/PHASE_M4I_MEMBERS_DEFAULT_CARD_REPORT.md) | Phase M4I: Members デフォルト表示を Card に変更 REPORT。 |
| [phases/PHASE_M4J_MEMBERS_FILTERBAR_IMPROVEMENT_PLAN.md](process/phases/PHASE_M4J_MEMBERS_FILTERBAR_IMPROVEMENT_PLAN.md) | Phase M4J: Members FilterBar 改善 PLAN。 |
| [phases/PHASE_M4J_MEMBERS_FILTERBAR_IMPROVEMENT_WORKLOG.md](process/phases/PHASE_M4J_MEMBERS_FILTERBAR_IMPROVEMENT_WORKLOG.md) | Phase M4J: Members FilterBar 改善 WORKLOG。 |
| [phases/PHASE_M4J_MEMBERS_FILTERBAR_IMPROVEMENT_REPORT.md](process/phases/PHASE_M4J_MEMBERS_FILTERBAR_IMPROVEMENT_REPORT.md) | Phase M4J: Members FilterBar 改善 REPORT。 |
| [phases/PHASE_M4K_MEMBERS_CARD_SORT_IMPROVEMENT_PLAN.md](process/phases/PHASE_M4K_MEMBERS_CARD_SORT_IMPROVEMENT_PLAN.md) | Phase M4K: Members Card向け並び順の強化 PLAN。 |
| [phases/PHASE_M4K_MEMBERS_CARD_SORT_IMPROVEMENT_WORKLOG.md](process/phases/PHASE_M4K_MEMBERS_CARD_SORT_IMPROVEMENT_WORKLOG.md) | Phase M4K: Members Card向け並び順の強化 WORKLOG。 |
| [phases/PHASE_M4K_MEMBERS_CARD_SORT_IMPROVEMENT_REPORT.md](process/phases/PHASE_M4K_MEMBERS_CARD_SORT_IMPROVEMENT_REPORT.md) | Phase M4K: Members Card向け並び順の強化 REPORT。 |
| [phases/PHASE_M4L_MEMBERS_TO_CONNECTIONS_NAV_PLAN.md](process/phases/PHASE_M4L_MEMBERS_TO_CONNECTIONS_NAV_PLAN.md) | Phase M4L: Members から Connections への導線強化 PLAN。 |
| [phases/PHASE_M4L_MEMBERS_TO_CONNECTIONS_NAV_WORKLOG.md](process/phases/PHASE_M4L_MEMBERS_TO_CONNECTIONS_NAV_WORKLOG.md) | Phase M4L: Members から Connections への導線強化 WORKLOG。 |
| [phases/PHASE_M4L_MEMBERS_TO_CONNECTIONS_NAV_REPORT.md](process/phases/PHASE_M4L_MEMBERS_TO_CONNECTIONS_NAV_REPORT.md) | Phase M4L: Members から Connections への導線強化 REPORT。 |
| [phases/PHASE_MEETINGS_LIST_ENHANCEMENT_PLAN.md](process/phases/PHASE_MEETINGS_LIST_ENHANCEMENT_PLAN.md) | Phase M1: Meetings 一覧改善（API 拡張・サブ説明・BO数/メモ列）PLAN。 |
| [phases/PHASE_MEETINGS_LIST_ENHANCEMENT_WORKLOG.md](process/phases/PHASE_MEETINGS_LIST_ENHANCEMENT_WORKLOG.md) | Phase M1: Meetings 一覧改善 WORKLOG。 |
| [phases/PHASE_MEETINGS_LIST_ENHANCEMENT_REPORT.md](process/phases/PHASE_MEETINGS_LIST_ENHANCEMENT_REPORT.md) | Phase M1: Meetings 一覧改善 REPORT。 |
| [phases/PHASE_MEETINGS_ROW_ACTIONS_PLAN.md](process/phases/PHASE_MEETINGS_ROW_ACTIONS_PLAN.md) | Phase M2: Meetings 一覧行アクション（📝メモ・🗺BO編集）PLAN。 |
| [phases/PHASE_MEETINGS_ROW_ACTIONS_WORKLOG.md](process/phases/PHASE_MEETINGS_ROW_ACTIONS_WORKLOG.md) | Phase M2: Meetings 行アクション WORKLOG。 |
| [phases/PHASE_MEETINGS_ROW_ACTIONS_REPORT.md](process/phases/PHASE_MEETINGS_ROW_ACTIONS_REPORT.md) | Phase M2: Meetings 行アクション REPORT。 |
| [phases/PHASE_MEETINGS_DETAIL_DRAWER_PLAN.md](process/phases/PHASE_MEETINGS_DETAIL_DRAWER_PLAN.md) | Phase M3: Meetings 例会詳細 Drawer PLAN。 |
| [phases/PHASE_MEETINGS_DETAIL_DRAWER_WORKLOG.md](process/phases/PHASE_MEETINGS_DETAIL_DRAWER_WORKLOG.md) | Phase M3: Meetings 詳細 Drawer WORKLOG。 |
| [phases/PHASE_MEETINGS_DETAIL_DRAWER_REPORT.md](process/phases/PHASE_MEETINGS_DETAIL_DRAWER_REPORT.md) | Phase M3: Meetings 詳細 Drawer REPORT。 |
| [phases/PHASE_MEETINGS_MEMO_MODAL_PLAN.md](process/phases/PHASE_MEETINGS_MEMO_MODAL_PLAN.md) | Phase M4: Meetings 例会メモ編集モーダル PLAN。 |
| [phases/PHASE_MEETINGS_MEMO_MODAL_WORKLOG.md](process/phases/PHASE_MEETINGS_MEMO_MODAL_WORKLOG.md) | Phase M4: Meetings メモモーダル WORKLOG。 |
| [phases/PHASE_MEETINGS_MEMO_MODAL_REPORT.md](process/phases/PHASE_MEETINGS_MEMO_MODAL_REPORT.md) | Phase M4: Meetings メモモーダル REPORT。 |
| [phases/PHASE_MEETINGS_TOOLBAR_FILTERS_PLAN.md](process/phases/PHASE_MEETINGS_TOOLBAR_FILTERS_PLAN.md) | Phase M5: Meetings 一覧ツールバー・フィルタ PLAN。 |
| [phases/PHASE_MEETINGS_TOOLBAR_FILTERS_WORKLOG.md](process/phases/PHASE_MEETINGS_TOOLBAR_FILTERS_WORKLOG.md) | Phase M5: Meetings ツールバー・フィルタ WORKLOG。 |
| [phases/PHASE_MEETINGS_TOOLBAR_FILTERS_REPORT.md](process/phases/PHASE_MEETINGS_TOOLBAR_FILTERS_REPORT.md) | Phase M5: Meetings ツールバー・フィルタ REPORT。 |
| [phases/PHASE_MEETINGS_STATS_CARDS_PLAN.md](process/phases/PHASE_MEETINGS_STATS_CARDS_PLAN.md) | Phase M6: Meetings 統計カード PLAN。 |
| [phases/PHASE_MEETINGS_STATS_CARDS_WORKLOG.md](process/phases/PHASE_MEETINGS_STATS_CARDS_WORKLOG.md) | Phase M6: Meetings 統計カード WORKLOG。 |
| [phases/PHASE_MEETINGS_STATS_CARDS_REPORT.md](process/phases/PHASE_MEETINGS_STATS_CARDS_REPORT.md) | Phase M6: Meetings 統計カード REPORT。 |
| [phases/PHASE_MEETINGS_FIT_AND_GAP_FINAL_UPDATE_PLAN.md](process/phases/PHASE_MEETINGS_FIT_AND_GAP_FINAL_UPDATE_PLAN.md) | Meetings FIT&GAP Final Update PLAN。 |
| [phases/PHASE_MEETINGS_FIT_AND_GAP_FINAL_UPDATE_WORKLOG.md](process/phases/PHASE_MEETINGS_FIT_AND_GAP_FINAL_UPDATE_WORKLOG.md) | Meetings FIT&GAP Final Update WORKLOG。 |
| [phases/PHASE_MEETINGS_FIT_AND_GAP_FINAL_UPDATE_REPORT.md](process/phases/PHASE_MEETINGS_FIT_AND_GAP_FINAL_UPDATE_REPORT.md) | Meetings FIT&GAP Final Update REPORT。 |
| [phases/PHASE_MEETINGS_CREATE_FIT_AND_GAP_CHECK_PLAN.md](process/phases/PHASE_MEETINGS_CREATE_FIT_AND_GAP_CHECK_PLAN.md) | Meetings 例会マスタ作成 Fit & Gap 調査 PLAN（実装なし）。 |
| [phases/PHASE_MEETINGS_CREATE_FIT_AND_GAP_CHECK_WORKLOG.md](process/phases/PHASE_MEETINGS_CREATE_FIT_AND_GAP_CHECK_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_CREATE_FIT_AND_GAP_CHECK_REPORT.md](process/phases/PHASE_MEETINGS_CREATE_FIT_AND_GAP_CHECK_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_CREATE_IMPLEMENT_PLAN.md](process/phases/PHASE_MEETINGS_CREATE_IMPLEMENT_PLAN.md) | Meetings 新規作成（POST / 一覧 Dialog）実装 PLAN。 |
| [phases/PHASE_MEETINGS_CREATE_IMPLEMENT_WORKLOG.md](process/phases/PHASE_MEETINGS_CREATE_IMPLEMENT_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_CREATE_IMPLEMENT_REPORT.md](process/phases/PHASE_MEETINGS_CREATE_IMPLEMENT_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_UPDATE_IMPLEMENT_PLAN.md](process/phases/PHASE_MEETINGS_UPDATE_IMPLEMENT_PLAN.md) | Meetings 更新（PATCH・一覧編集 Dialog）実装 PLAN。 |
| [phases/PHASE_MEETINGS_UPDATE_IMPLEMENT_WORKLOG.md](process/phases/PHASE_MEETINGS_UPDATE_IMPLEMENT_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_UPDATE_IMPLEMENT_REPORT.md](process/phases/PHASE_MEETINGS_UPDATE_IMPLEMENT_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_DELETE_FIT_AND_GAP_CHECK_PLAN.md](process/phases/PHASE_MEETINGS_DELETE_FIT_AND_GAP_CHECK_PLAN.md) | Meetings 削除 Fit & Gap / ポリシー整理 PLAN（docs のみ）。 |
| [phases/PHASE_MEETINGS_DELETE_FIT_AND_GAP_CHECK_WORKLOG.md](process/phases/PHASE_MEETINGS_DELETE_FIT_AND_GAP_CHECK_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_DELETE_FIT_AND_GAP_CHECK_REPORT.md](process/phases/PHASE_MEETINGS_DELETE_FIT_AND_GAP_CHECK_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_REQUIREMENTS_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_REQUIREMENTS_PLAN.md) | Meetings 参加者PDF取込 要件整理 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_REQUIREMENTS_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_REQUIREMENTS_WORKLOG.md) | Meetings 参加者PDF取込 要件整理 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_REQUIREMENTS_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_REQUIREMENTS_REPORT.md) | Meetings 参加者PDF取込 要件整理 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_PLAN.md) | Phase M7-P1: Meetings 参加者PDFアップロード PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_WORKLOG.md) | Phase M7-P1: 参加者PDFアップロード WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_REPORT.md) | Phase M7-P1: 参加者PDFアップロード REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_DIALOG_INVESTIGATION_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_DIALOG_INVESTIGATION_PLAN.md) | M7-P1 参加者PDF登録ダイアログ「ファイル選択が開かない」事象 調査 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_DIALOG_INVESTIGATION_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_DIALOG_INVESTIGATION_WORKLOG.md) | 同上 調査 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_DIALOG_INVESTIGATION_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_DIALOG_INVESTIGATION_REPORT.md) | 同上 調査 REPORT（原因・最小修正方針・次アクション）。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_DIALOG_FIX_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_DIALOG_FIX_PLAN.md) | M7-P1 参加者PDF登録ダイアログ「ファイル選択が開かない」修正 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_DIALOG_FIX_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_DIALOG_FIX_WORKLOG.md) | 同上 修正 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_DIALOG_FIX_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UPLOAD_DIALOG_FIX_REPORT.md) | 同上 修正 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_LIST_INDICATOR_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_LIST_INDICATOR_PLAN.md) | M7-P1 一覧に参加者PDF有無表示 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_LIST_INDICATOR_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_LIST_INDICATOR_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_LIST_INDICATOR_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_LIST_INDICATOR_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_SSOT_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_SSOT_PLAN.md) | M7-P1-SSOT: 参加者PDF列の仕様反映 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_SSOT_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_SSOT_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_SSOT_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_SSOT_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_FILTER_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_FILTER_PLAN.md) | M7-P1-FILTER: 参加者PDFあり/なしフィルタ PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_FILTER_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_FILTER_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_FILTER_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_FILTER_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UX_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UX_PLAN.md) | M7-P1-UX: PDF状態の視認性改善 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UX_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UX_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UX_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_UX_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_PREP_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_PREP_PLAN.md) | M7-P2-PREP: PDF解析のための基盤準備 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_PREP_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_PREP_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_PREP_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_PREP_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_DESIGN_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_DESIGN_PLAN.md) | M7-P2-DESIGN: PDF解析・参加者抽出 設計 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_DESIGN_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_DESIGN_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_DESIGN_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_DESIGN_REPORT.md) | 同上 REPORT。 |
| [design/MEETINGS_PARTICIPANTS_PDF_P2_DESIGN.md](design/MEETINGS_PARTICIPANTS_PDF_P2_DESIGN.md) | Meetings 参加者PDF P2: PDF解析・参加者抽出 設計（実装なし）。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_IMPLEMENT_1_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_IMPLEMENT_1_PLAN.md) | M7-P2-IMPLEMENT-1: PDFテキスト抽出と解析結果保存 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_IMPLEMENT_1_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_IMPLEMENT_1_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_IMPLEMENT_1_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_IMPLEMENT_1_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_IMPLEMENT_2_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_IMPLEMENT_2_PLAN.md) | M7-P2-IMPLEMENT-2: PDF解析候補表示UI PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_IMPLEMENT_2_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_IMPLEMENT_2_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_IMPLEMENT_2_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P2_IMPLEMENT_2_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P3_IMPLEMENT_1_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P3_IMPLEMENT_1_PLAN.md) | M7-P3-IMPLEMENT-1: 候補確認・修正UI PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P3_IMPLEMENT_1_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P3_IMPLEMENT_1_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P3_IMPLEMENT_1_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P3_IMPLEMENT_1_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P3_IMPLEMENT_2_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P3_IMPLEMENT_2_PLAN.md) | M7-P3-IMPLEMENT-2: 候補を participants に反映する確定フロー PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P3_IMPLEMENT_2_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P3_IMPLEMENT_2_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P3_IMPLEMENT_2_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P3_IMPLEMENT_2_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P4_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P4_PLAN.md) | M7-P4: member 照合と反映前確認の強化 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P4_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P4_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P4_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P4_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P5_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P5_PLAN.md) | M7-P5: 手動マッチングUI PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P5_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P5_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P5_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P5_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P6_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P6_PLAN.md) | M7-P6: 反映履歴の記録 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P6_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P6_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P6_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P6_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P7_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P7_PLAN.md) | M7-P7: 内容ベースのページ判定（ignore / members / participants）PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P7_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P7_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P7_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P7_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P8_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P8_PLAN.md) | M7-P8: participants / members 専用パーサ強化 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P8_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P8_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P8_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P8_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P9_INVESTIGATION_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P9_INVESTIGATION_REPORT.md) | M7-P9-INVESTIGATION: 解析結果クリア機能の調査 REPORT（実装なし）。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P10_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P10_PLAN.md) | M7-P10: 再解析導線の追加（UI中心）PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P10_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P10_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P10_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_PDF_P10_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_CSV_REQUIREMENTS_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_CSV_REQUIREMENTS_PLAN.md) | M7-P11-REQUIREMENTS: ChatGPT作成CSVアップロード連携 要件整理 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_CSV_REQUIREMENTS_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_CSV_REQUIREMENTS_WORKLOG.md) | 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_CSV_REQUIREMENTS_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_CSV_REQUIREMENTS_REPORT.md) | 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_CSV_C2_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_CSV_C2_PLAN.md) | M7-C2: 参加者CSVプレビュー PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_CSV_C2_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_CSV_C2_WORKLOG.md) | M7-C2: 参加者CSVプレビュー WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_CSV_C2_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_CSV_C2_REPORT.md) | M7-C2: 参加者CSVプレビュー REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_CSV_C3_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_CSV_C3_PLAN.md) | M7-C3: 参加者CSVを participants/members に反映 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_CSV_C3_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_CSV_C3_WORKLOG.md) | M7-C3: 参加者CSV反映 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_CSV_C3_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_CSV_C3_REPORT.md) | M7-C3: 参加者CSV反映 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_REQUIREMENTS_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_REQUIREMENTS_PLAN.md) | M7-C4-REQUIREMENTS: participants 差分更新 要件整理 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_REQUIREMENTS_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_REQUIREMENTS_WORKLOG.md) | M7-C4-REQUIREMENTS: participants 差分更新 要件整理 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_REQUIREMENTS_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_REQUIREMENTS_REPORT.md) | M7-C4-REQUIREMENTS: participants 差分更新 要件整理 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_ROLE_REQUIREMENTS_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_ROLE_REQUIREMENTS_PLAN.md) | M7-C4.5-REQUIREMENTS: participants 差分更新 + members 更新 + Role History 連携 要件整理 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_ROLE_REQUIREMENTS_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_ROLE_REQUIREMENTS_WORKLOG.md) | M7-C4.5-REQUIREMENTS: 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_ROLE_REQUIREMENTS_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_ROLE_REQUIREMENTS_REPORT.md) | M7-C4.5-REQUIREMENTS: 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_M1_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_M1_PLAN.md) | M7-M1: participants 差分更新（BO保護あり）PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_M1_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_M1_WORKLOG.md) | M7-M1: participants 差分更新 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_M1_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_M1_REPORT.md) | M7-M1: participants 差分更新 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_DIFF_M2_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_DIFF_M2_PLAN.md) | M7-M2: members 基本情報更新候補プレビュー PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_DIFF_M2_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_DIFF_M2_WORKLOG.md) | M7-M2: members 基本情報更新候補 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_DIFF_M2_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_DIFF_M2_REPORT.md) | M7-M2: members 基本情報更新候補 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_DIFF_M3_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_DIFF_M3_PLAN.md) | M7-M3: members 基本情報の確定反映 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_DIFF_M3_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_DIFF_M3_WORKLOG.md) | M7-M3: members 基本情報の確定反映 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_DIFF_M3_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_DIFF_M3_REPORT.md) | M7-M3: members 基本情報の確定反映 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_ROLE_DIFF_M4_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_ROLE_DIFF_M4_PLAN.md) | M7-M4: Role History 差分検知（role-diff-preview・表示のみ）PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_ROLE_DIFF_M4_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_ROLE_DIFF_M4_WORKLOG.md) | M7-M4: 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_ROLE_DIFF_M4_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_ROLE_DIFF_M4_REPORT.md) | M7-M4: 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_ROLE_APPLY_M5_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_ROLE_APPLY_M5_PLAN.md) | M7-M5（M5）: Role History の確定反映（role-apply）PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_ROLE_APPLY_M5_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_ROLE_APPLY_M5_WORKLOG.md) | M7-M5: 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_ROLE_APPLY_M5_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_ROLE_APPLY_M5_REPORT.md) | M7-M5: 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_AUDIT_AND_EFFECTIVE_DATE_M6_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_AUDIT_AND_EFFECTIVE_DATE_M6_PLAN.md) | M7-M6（M6）: CSV反映監査ログ・Role基準日 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_AUDIT_AND_EFFECTIVE_DATE_M6_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_AUDIT_AND_EFFECTIVE_DATE_M6_WORKLOG.md) | M7-M6: 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_AUDIT_AND_EFFECTIVE_DATE_M6_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_AUDIT_AND_EFFECTIVE_DATE_M6_REPORT.md) | M7-M6: 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_D2_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_D2_PLAN.md) | D2: participants 差分プレビューUI（名前解決ベース）PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_D2_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_D2_WORKLOG.md) | D2: 差分プレビューUI WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_D2_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_D2_REPORT.md) | D2: 差分プレビューUI REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_D3_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_D3_PLAN.md) | D3: 削除候補 + BO保護付き削除オプション PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_D3_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_D3_WORKLOG.md) | D3: 削除候補 + BO保護付き削除オプション WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_D3_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_DIFF_UPDATE_D3_REPORT.md) | D3: 削除候補 + BO保護付き削除オプション REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_RESOLUTION_FLOW_M7_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_RESOLUTION_FLOW_M7_PLAN.md) | M7-M7: CSV 未解決データのガイド付き解決フロー PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_RESOLUTION_FLOW_M7_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_RESOLUTION_FLOW_M7_WORKLOG.md) | M7-M7: 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_RESOLUTION_FLOW_M7_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_RESOLUTION_FLOW_M7_REPORT.md) | M7-M7: 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_FINAL_CHECK_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_FINAL_CHECK_PLAN.md) | M7-FINAL-CHECK: CSV 同期フロー最終確認（横断レビュー）PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_FINAL_CHECK_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_FINAL_CHECK_WORKLOG.md) | M7-FINAL-CHECK: 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_FINAL_CHECK_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_FINAL_CHECK_REPORT.md) | M7-FINAL-CHECK: 同上 REPORT（14 観点の結果）。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_SUGGESTION_M8_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_SUGGESTION_M8_PLAN.md) | M8: CSV 未解決向けあいまい一致候補（suggestions API・UI）PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_SUGGESTION_M8_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_SUGGESTION_M8_WORKLOG.md) | M8: 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_SUGGESTION_M8_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_SUGGESTION_M8_REPORT.md) | M8: 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_RESOLUTION_ORDER_M85_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_RESOLUTION_ORDER_M85_PLAN.md) | M8.5: CSV member 解決順（resolution→名前）の preview/apply 統一 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_RESOLUTION_ORDER_M85_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_RESOLUTION_ORDER_M85_WORKLOG.md) | M8.5: 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_RESOLUTION_ORDER_M85_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_MEMBER_RESOLUTION_ORDER_M85_REPORT.md) | M8.5: 同上 REPORT。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_RESOLUTION_MANAGEMENT_M9_PLAN.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_RESOLUTION_MANAGEMENT_M9_PLAN.md) | M9: resolution 管理UI強化 + 同名member警告 PLAN。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_RESOLUTION_MANAGEMENT_M9_WORKLOG.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_RESOLUTION_MANAGEMENT_M9_WORKLOG.md) | M9: 同上 WORKLOG。 |
| [phases/PHASE_MEETINGS_PARTICIPANTS_RESOLUTION_MANAGEMENT_M9_REPORT.md](process/phases/PHASE_MEETINGS_PARTICIPANTS_RESOLUTION_MANAGEMENT_M9_REPORT.md) | M9: 同上 REPORT。 |
| [phases/PHASE_M5_MEMBERS_FLAG_EDIT_PLAN.md](process/phases/PHASE_M5_MEMBERS_FLAG_EDIT_PLAN.md) | Phase M-5: Members フラグ編集（Interested / Want 1on1）PLAN。 |
| [phases/PHASE_M5_MEMBERS_FLAG_EDIT_WORKLOG.md](process/phases/PHASE_M5_MEMBERS_FLAG_EDIT_WORKLOG.md) | Phase M-5: Members フラグ編集 WORKLOG。 |
| [phases/PHASE_M5_MEMBERS_FLAG_EDIT_REPORT.md](process/phases/PHASE_M5_MEMBERS_FLAG_EDIT_REPORT.md) | Phase M-5: Members フラグ編集 REPORT。 |
| [phases/PHASE_M6_MEMBER_SHOW_PLAN.md](process/phases/PHASE_M6_MEMBER_SHOW_PLAN.md) | Phase M-6: Member Show / Drawer 履歴強化 PLAN。 |
| [phases/PHASE_M6_MEMBER_SHOW_WORKLOG.md](process/phases/PHASE_M6_MEMBER_SHOW_WORKLOG.md) | Phase M-6: Member Show / Drawer 履歴強化 WORKLOG。 |
| [phases/PHASE_M6_MEMBER_SHOW_REPORT.md](process/phases/PHASE_M6_MEMBER_SHOW_REPORT.md) | Phase M-6: Member Show / Drawer 履歴強化 REPORT。 |
| [phases/PHASE_MEMBERS_CSV_IMPORT_200_PLAN.md](process/phases/PHASE_MEMBERS_CSV_IMPORT_200_PLAN.md) | Phase Members CSV Import 200: 第200回参加者CSV 汎用コマンド PLAN。 |
| [phases/PHASE_MEMBERS_CSV_IMPORT_200_WORKLOG.md](process/phases/PHASE_MEMBERS_CSV_IMPORT_200_WORKLOG.md) | Phase Members CSV Import 200 WORKLOG。 |
| [phases/PHASE_MEMBERS_CSV_IMPORT_200_REPORT.md](process/phases/PHASE_MEMBERS_CSV_IMPORT_200_REPORT.md) | Phase Members CSV Import 200 REPORT。 |
| [phases/PHASE_DASHBOARD_MOCK_ALIGN_PLAN.md](process/phases/PHASE_DASHBOARD_MOCK_ALIGN_PLAN.md) | Phase D: Dashboard モック一致 PLAN。 |
| [phases/PHASE_DASHBOARD_MOCK_ALIGN_WORKLOG.md](process/phases/PHASE_DASHBOARD_MOCK_ALIGN_WORKLOG.md) | Phase D: Dashboard モック一致 WORKLOG。 |
| [phases/PHASE_DASHBOARD_MOCK_ALIGN_REPORT.md](process/phases/PHASE_DASHBOARD_MOCK_ALIGN_REPORT.md) | Phase D: Dashboard モック一致 REPORT。 |
| [phases/PHASE_RELIGO_SIDEBAR_MOCK_ALIGN_PLAN.md](process/phases/PHASE_RELIGO_SIDEBAR_MOCK_ALIGN_PLAN.md) | Phase 1: Religo Sidebar モック準拠化 PLAN。 |
| [phases/PHASE_RELIGO_SIDEBAR_MOCK_ALIGN_WORKLOG.md](process/phases/PHASE_RELIGO_SIDEBAR_MOCK_ALIGN_WORKLOG.md) | Phase 1: Religo Sidebar モック準拠化 WORKLOG。 |
| [phases/PHASE_RELIGO_SIDEBAR_MOCK_ALIGN_REPORT.md](process/phases/PHASE_RELIGO_SIDEBAR_MOCK_ALIGN_REPORT.md) | Phase 1: Religo Sidebar モック準拠化 REPORT。 |
| [phases/PHASE_RELIGO_APPBAR_MOCK_ALIGN_PLAN.md](process/phases/PHASE_RELIGO_APPBAR_MOCK_ALIGN_PLAN.md) | Phase 2: Religo AppBar モック準拠化 PLAN。 |
| [phases/PHASE_RELIGO_APPBAR_MOCK_ALIGN_WORKLOG.md](process/phases/PHASE_RELIGO_APPBAR_MOCK_ALIGN_WORKLOG.md) | Phase 2: Religo AppBar モック準拠化 WORKLOG。 |
| [phases/PHASE_RELIGO_APPBAR_MOCK_ALIGN_REPORT.md](process/phases/PHASE_RELIGO_APPBAR_MOCK_ALIGN_REPORT.md) | Phase 2: Religo AppBar モック準拠化 REPORT。 |
| [phases/PHASE_E1_DASHBOARD_API_WORKLOG.md](process/phases/PHASE_E1_DASHBOARD_API_WORKLOG.md) | Phase E-1: Dashboard API 動的化 WORKLOG。 |
| [phases/PHASE_E1_DASHBOARD_API_REPORT.md](process/phases/PHASE_E1_DASHBOARD_API_REPORT.md) | Phase E-1: Dashboard API 動的化 REPORT。 |
| [phases/PHASE_E4_OWNER_SETTINGS_PLAN.md](process/phases/PHASE_E4_OWNER_SETTINGS_PLAN.md) | Phase E-4: Owner 設定（永続化）PLAN。 |
| [phases/PHASE_E4_OWNER_SETTINGS_WORKLOG.md](process/phases/PHASE_E4_OWNER_SETTINGS_WORKLOG.md) | Phase E-4: Owner 設定 WORKLOG。 |
| [phases/PHASE_E4_OWNER_SETTINGS_REPORT.md](process/phases/PHASE_E4_OWNER_SETTINGS_REPORT.md) | Phase E-4: Owner 設定 REPORT。 |
| [phases/PHASE_C1_CONNECTIONS_LAYOUT_REPORT.md](process/phases/PHASE_C1_CONNECTIONS_LAYOUT_REPORT.md) | Phase C-1: Connections レイアウト REPORT。 |
| [phases/PHASE_C2_CONNECTIONS_MEMBERS_REPORT.md](process/phases/PHASE_C2_CONNECTIONS_MEMBERS_REPORT.md) | Phase C-2: Connections Members ペイン REPORT。 |
| [phases/PHASE_C3_CONNECTIONS_MEETING_BO_REPORT.md](process/phases/PHASE_C3_CONNECTIONS_MEETING_BO_REPORT.md) | Phase C-3: Connections Meeting + BO REPORT。 |
| [phases/PHASE_C4_CONNECTIONS_RELATIONSHIP_LOG_REPORT.md](process/phases/PHASE_C4_CONNECTIONS_RELATIONSHIP_LOG_REPORT.md) | Phase C-4: Connections Relationship Log REPORT。 |
| [phases/PHASE_C6_CONNECTIONS_INTELLIGENCE_PLAN.md](process/phases/PHASE_C6_CONNECTIONS_INTELLIGENCE_PLAN.md) | Phase C-6: Connections Intelligence（Relationship Summary / Next Action）PLAN。 |
| [phases/PHASE_C6_CONNECTIONS_INTELLIGENCE_WORKLOG.md](process/phases/PHASE_C6_CONNECTIONS_INTELLIGENCE_WORKLOG.md) | Phase C-6: Connections Intelligence WORKLOG。 |
| [phases/PHASE_C6_CONNECTIONS_INTELLIGENCE_REPORT.md](process/phases/PHASE_C6_CONNECTIONS_INTELLIGENCE_REPORT.md) | Phase C-6: Connections Intelligence REPORT。 |
| [phases/PHASE_C7_RELATIONSHIP_SCORE_PLAN.md](process/phases/PHASE_C7_RELATIONSHIP_SCORE_PLAN.md) | Phase C-7: Relationship Score PLAN。 |
| [phases/PHASE_C7_RELATIONSHIP_SCORE_WORKLOG.md](process/phases/PHASE_C7_RELATIONSHIP_SCORE_WORKLOG.md) | Phase C-7: Relationship Score WORKLOG。 |
| [phases/PHASE_C7_RELATIONSHIP_SCORE_REPORT.md](process/phases/PHASE_C7_RELATIONSHIP_SCORE_REPORT.md) | Phase C-7: Relationship Score REPORT。 |
| [phases/PHASE_C8_INTRODUCTION_HINT_PLAN.md](process/phases/PHASE_C8_INTRODUCTION_HINT_PLAN.md) | Phase C-8: Introduction Hint PLAN。 |
| [phases/PHASE_C8_INTRODUCTION_HINT_WORKLOG.md](process/phases/PHASE_C8_INTRODUCTION_HINT_WORKLOG.md) | Phase C-8: Introduction Hint WORKLOG。 |
| [phases/PHASE_C8_INTRODUCTION_HINT_REPORT.md](process/phases/PHASE_C8_INTRODUCTION_HINT_REPORT.md) | Phase C-8: Introduction Hint REPORT。 |

### BNI 活動戦略（docs/strategy/networking/）

|| ファイル | 説明 |
||----------|------|
|| [BNI_DragonFly_Guest_Strategy_202603.md](strategy/networking/BNI_DragonFly_Guest_Strategy_202603.md) | BNI DragonFly ゲスト招待戦略（2026/03）。 |
|| [BNI_DragonFly_Joining_Speeches_202603.md](strategy/networking/BNI_DragonFly_Joining_Speeches_202603.md) | BNI 入会スピーチ集（25秒プレゼン・朝礼・例会・選んだ理由・tugilo思想）。2026/03 入会時確定版。 |
|| [BNI_Tugilo_Usage_Strategy.md](strategy/networking/BNI_Tugilo_Usage_Strategy.md) | **tugilo 今後のBNI活用方針:** BNIを困りごと・入口・商品導線のPDCAラボとして使う運用方針。Track C（診断→PoC→伴走）/ Track P（月額クラウド）・**CAL/tugical予約はBNIフロントカテゴリ候補**（自社導線・再来店・失客防止・集客パワーチームの予約基盤）・小中さんカテゴリ棲み分け・週次運用・121確認事項。Track P 商品SSOTは [tugilo Cloud モジュールカタログ](../../tugilo_site/www/tugilo_site/docs/business/tugilo_cloud_module_catalog.md)（tugilo_site）。 |
|| [BNI_Tsugihiro_Atsushi_Intro_Living_Document.md](strategy/networking/BNI_Tsugihiro_Atsushi_Intro_Living_Document.md) | **次廣淳（tugilo）常設:** 冒頭 **提示用サマリー**・**§12 DragonFly Instagramアンケート回答案**・**§11 BNI特化BM（小中モデル参照・Track P/C・予約管理思想・フロントカテゴリ候補）**・BO・25秒WP（**§2.0 採用履歴と磨きの系譜**・定番 **§2.5.7**・週替わり **§2.5.8**（26年／属人化／士業／多店舗・Dashboard切替 Phase 307。**2026-09-29** Bはパソコンの中のファイル）・前版 §2.5.6・前版 §2.1・**§2.5 症状型**）・**§10 BNI活用**（入口設計・実験サイクル・1本化モデル）・**§8 121**・**§9 人間×AI**・変更ログ。 |

### BNI DragonFly（docs/networking/bni/dragonfly/）

| ファイル | 説明 |
|----------|------|
| [REQUIREMENTS_MEMBER_PARTICIPANTS.md](networking/bni/dragonfly/REQUIREMENTS_MEMBER_PARTICIPANTS.md) | メンバーマスター・参加者・ブレイクアウトメモの要件定義。 |
| [REQUIREMENTS_MEMBERS_CSV_200.md](networking/bni/dragonfly/REQUIREMENTS_MEMBERS_CSV_200.md) | 第200回メンバー表 CSV（dragonfly_59people.csv）の要件整理。関連 SSOT・実装・種別対応・DoD 案。 |
| [STATUS_MVP_199.md](networking/bni/dragonfly/STATUS_MVP_199.md) | 第199回 MVP の完了範囲・未実装・技術的注意点。 |
| [api/DRAGONFLY_MVP_API_GUIDE.md](networking/bni/dragonfly/api/DRAGONFLY_MVP_API_GUIDE.md) | DragonFly MVP API のエンドポイント・curl 例・レスポンス・エラー仕様。 |
| [breakout/DRAGONFLY_BREAKOUT_SEEDING_POLICY_20260303.md](networking/bni/dragonfly/breakout/DRAGONFLY_BREAKOUT_SEEDING_POLICY_20260303.md) | 第199回ブレイクアウトの暫定割当ルールと冪等性・正式割当反映手順。 |

### 実装設計（docs/design/）

| ファイル | 説明 |
|----------|------|
| [bni/dragonfly/BNI_MEMBER_PARTICIPANTS_IMPLEMENTATION_DESIGN.md](design/bni/dragonfly/BNI_MEMBER_PARTICIPANTS_IMPLEMENTATION_DESIGN.md) | メンバー・参加者管理のDB設計・リレーション・実装順序。 |
| [dragonfly/DRAGONFLY_DATA_MODEL_V1.md](design/dragonfly/DRAGONFLY_DATA_MODEL_V1.md) | DragonFly SPA 用データモデル v1.1（恒久フラグ・理由ログ、ハイブリッドフラグ、1on1 履歴、既存スキーマとの住み分け）。 |
| [dragonfly/DRAGONFLY_API_DESIGN_V1.md](design/dragonfly/DRAGONFLY_API_DESIGN_V1.md) | DragonFly SPA 用 API 設計 v1（flags / contact events / 1on1 sessions / summary）。 |
| [dragonfly/DRAGONFLY_MIGRATION_PLAN_V1.md](design/dragonfly/DRAGONFLY_MIGRATION_PLAN_V1.md) | DragonFly 新規テーブル Migration 計画 v1（contact_flags / contact_events / one_on_one_sessions）。 |
| [dragonfly/DRAGONFLY_REACT_ADMIN_ARCHITECTURE_V1.md](design/dragonfly/DRAGONFLY_REACT_ADMIN_ARCHITECTURE_V1.md) | DragonFly ReactAdmin 構成設計 v1（Resources / DragonFlyBoard 3 ペイン / DataProvider / 状態管理）。 |

### 決定事項（docs/decisions/）

| ファイル | 説明 |
|----------|------|
| [dragonfly/DRAGONFLY_DECISIONS_V1.md](decisions/dragonfly/DRAGONFLY_DECISIONS_V1.md) | DragonFly V1 未決事項の確定（D-01〜D-08: owner の渡し方、extra_status、1on1 自動ON、contact_events、FK、URL、Summary 責務）。 |

### 要件（docs/requirements/）

| ファイル | 説明 |
|----------|------|
| [dragonfly/DRAGONFLY_SPA_REQUIREMENTS_V1.md](requirements/dragonfly/DRAGONFLY_SPA_REQUIREMENTS_V1.md) | DragonFly SPA（Laravel API + ReactAdmin + MUI）の SSOT 要件書 v1（1on1 候補・1on1 履歴含む）。 |
| [bni_shizuoka_joint_social_roster_requirements.md](requirements/bni_shizuoka_joint_social_roster_requirements.md) | **BNI 静岡合同懇親会 参加者名簿 要件定義**。Google フォーム回答から A4 印刷用名簿とスマホ閲覧用名簿を作るための入力列、チャプター別参加者数順・参加者名順、`その他` チャプター扱い、個人情報・公開範囲、確認事項を整理。 |
| [myria_mu_exterior_referral_system_requirements.md](requirements/myria_mu_exterior_referral_system_requirements.md) | **Myria-mu 外構紹介管理プラットフォーム 要件定義書**。インフルエンサー・顧客・Myria-mu担当者・施工店の業務要件として、ペルソナ、業務フロー、機能要件、データ要件、権限要件、非機能要件、スコープ、スコープ外を整理。施工店ステータス、案件履歴、施工店評価を集計可能にする構造、イラスト制作管理、施工店対応エリア、NPS相当アンケート項目を定義。 |
| [printing_order_management_system_requirements.md](requirements/printing_order_management_system_requirements.md) | **印刷業向け** 受発注・見積・請求の Web 統合。As-Is / To-Be、必須機能、MVP・段階案（A/B/C）、補助金・パッケージ化、tugilo 原則（提案・Fit&Gap のベース）。 |
| [printing_excel_vba_fit_gap_report.md](requirements/printing_excel_vba_fit_gap_report.md) | **印刷業向け既存 Excel/VBA 調査**（4 ブック実解析）。シート・VBA 構成、業務ロジック、連携、Fit&Gap 表、DB 候補、120 万円 MVP スコープ、提案書要点。 |
| [printing_order_management_system_requirements_final.md](requirements/printing_order_management_system_requirements_final.md) | **印刷業向け要件整理 正規版**（提案書前段）。良い点→課題→リスク→目的→解決方針、必須要件、初期スコープ／除外、補助金観点、ヒアリング一覧。 |
