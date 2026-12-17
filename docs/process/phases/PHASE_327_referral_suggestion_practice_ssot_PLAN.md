# Phase 327 PLAN — リファーラル提案を実践ルールに合わせて SSOT 改定

- **Phase Type:** docs
- **Date:** 2026-12-17 17:22 JST
- **Branch:** `feature/phase327-referral-suggestion-practice-ssot`

## Purpose

次廣さんの BNI 実践（他チャプター 121・ビジター／ゲストのつなぎ方）を、リファーラル提案の製品要件（COMMON / SPEC-015）に反映する。実装は本 Phase では行わない。

## Related SSOT

- `docs/SSOT/REFERRAL_SUGGESTION_COMMON.md`（共通理念）
- SPEC-015 `docs/SSOT/ONETOONE_REFERRAL_SUGGESTION_REQUIREMENTS.md`
- SPEC-016 は姉妹参照のみ（定例会入口の詳細変更は最小）
- `docs/02_specifications/SSOT_REGISTRY.md`

## Background（2026-12-17 ヒアリング）

| 実践 | 要点 |
|------|------|
| 他チャプターと 121 | **必ず自チャプターのメンバー 1 人以上**にリファーラルを出す |
| ビジター／ゲスト | 章内でつなげそうなら **紹介者へ伝え、紹介者から繋いでもらう**。他チャプターへもつなぐことがある |
| 共通 | **相手のことを考え「どの人に繋いだらよいか」**が提案の中心 |

現行 COMMON の「DragonFly 2026-06: 同章内は対象外」は **章内メンバー同士（定例会で既接続）**向けであり、上記実践と衝突していた（例: 砂山 `#230` で紹介者・倉持さんが候補になる）。

## Scope

- `docs/SSOT/REFERRAL_SUGGESTION_COMMON.md`
- `docs/SSOT/ONETOONE_REFERRAL_SUGGESTION_REQUIREMENTS.md`
- `docs/SSOT/FIT_AND_GAP_REFERRAL_SUGGESTION_PRACTICE.md`（新規・実装ギャップ）
- `docs/02_specifications/SSOT_REGISTRY.md`（注記）
- `docs/process/phases/PHASE_327_*`
- `docs/process/PHASE_REGISTRY.md`
- `docs/INDEX.md` / `docs/dragonfly_progress.md`

## Out of scope

- `www/**` の実装・プロンプト変更（後続 implement Phase）
- 既存誤提案の DB 修正
- SPEC-016 の大幅改定

## DoD

1. COMMON に実践シナリオ（他チャプター／ゲスト＋紹介者経由／紹介者除外）が明記されている
2. SPEC-015 が COMMON を参照し、121 入口の期待出力が矛盾しない
3. Fit&Gap に現行実装との差と次 Phase 候補が書かれている
4. INDEX / 進捗 / Registry が更新されている

## Tasks

1. PLAN / WORKLOG / REPORT 作成・feature ブランチ
2. COMMON §0 改定＋実践シナリオ節
3. SPEC-015 追記
4. Fit&Gap 新規
5. Registry / INDEX / 進捗 / REPORT
