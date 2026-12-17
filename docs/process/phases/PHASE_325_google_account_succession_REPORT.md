# Phase 325 REPORT

| 項目 | 内容 |
|------|------|
| Phase | 325 運営資産を DragonFly の Google アカウントで継承する計画 |
| Phase Type | docs |
| 日付 | 2026-12-05 11:48 JST |
| 確定版 | [継承計画](../../proposals/dragonfly_google_account_ltst_brief_20261205.md) 2026-12-05 11:36 JST |
| Status | completed。調査・設計・資料作成は完了。merge は未実施 |

## 実施内容

- 詳細計画を、所有権の条件、GAS、分類、棚卸し、段階、役割、手順まで拡張した
- LTST 向けの短い説明と 30 秒原稿を分けた
- 棚卸し台帳の案を作り、既知ファイルを候補として入れた
- 公式ヘルプの URL と確認日を記録した
- Drive の所有権、共有、複製、GAS、名簿は変更していない
- 2026-12-05 11:36 JST を確定版とした。トリガーはインストール型全体。実行中の処理が終わるまで切り替えない。NextCloud は元と同じ範囲。月次担当は LT が決める。複製後の持ち主をチャプターに戻す
- 2026-12-05 11:48 JST の最終レビューで、前回までの指摘はすべて反映済みと確認した。11:36 版を、12/10 の方針合意を求める確定版とする
- 調査・設計・資料作成は完了。これ以降、設計や資料の改善を目的に計画書は変えない

## 次工程

2026-12-10 の LTST で方針に合意し、各役職の運営資産を棚卸しする。合意が得られるまで、Google Drive の所有権、共有権限、GAS、実データは変えない。

## Phase 2 に残す確認

公式で確認済み: IMPORTRANGE の許可範囲、Web アプリの実行ユーザー、個人アカウントの2年未使用。実環境では未確認のまま残す: 受講管理 Web アプリの公開設定、名簿のメンバー ID 列、サービスアカウントの管理主体・用途・権限・廃止方法、独自ドメインと共有ドライブの譲渡可否、部屋割りと定着率の共有、GAS ソースの控えの置き場所、LTST の開始時刻。推測で確定しない。

## 変更ファイル

- `docs/proposals/dragonfly_google_account_ltst_brief_20261205.md`
- `docs/proposals/dragonfly_google_account_ltst_talk_20261210.md`
- `docs/proposals/dragonfly_google_account_inventory_20261205.csv`
- `docs/proposals/dragonfly_training_sheet_ownership_transfer_20261203.md`
- `docs/INDEX.md`
- `docs/dragonfly_progress.md`
- `docs/process/PHASE_REGISTRY.md`
- `docs/process/phases/PHASE_325_google_account_succession_PLAN.md`
- `docs/process/phases/PHASE_325_google_account_succession_WORKLOG.md`
- `docs/process/phases/PHASE_325_google_account_succession_REPORT.md`

## テスト

docs フェーズのため `php artisan test` は未実施。

## DoD

- 詳細計画、短い説明、30秒原稿、台帳、チェックリスト、入退会手順、引き継ぎ手順、PLAN / WORKLOG / REPORT: あり
- 公式 URL と 2026-12-05 の確認日: あり
- 開始時刻の推測: していない（TODO）
- Drive の変更: していない

## Merge Evidence

| 項目 | 内容 |
|------|------|
| merge commit id | `69e8121db5895fc61424af514cce419323326016` |
| source branch | `feature/phase324-weekly-presentation-25s-lengthen`（本 Phase 専用ブランチは未作成。同ブランチで develop へ取り込み） |
| target branch | develop |
| phase id | 325 |
| phase type | docs |
| related ssot | 製品 SPEC は対象外。運営思想の属人化削減 |
| test command | スキップ（docs）。同 merge 内の implement 分は `php artisan test` 625 passed |
| test result | スキップ（docs） |
| scope check | OK |
| ssot check | OK |
| dod check | OK |
| recorded_at | 2026-12-17 15:00 JST |
