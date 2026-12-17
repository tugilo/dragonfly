# Phase 327 REPORT — リファーラル提案を実践ルールに合わせて SSOT 改定

- **Phase Type:** docs
- **Date:** 2026-12-17 17:24 JST
- **Status:** completed（develop merge 済）

## Summary

リファーラル提案の To-Be を、次廣さんの BNI 実践に合わせて COMMON / SPEC-015 に反映した。

| 改定 | 内容 |
|------|------|
| COMMON §0 | 相手中心・提案の意味を改定。「同章内除外」＝章内メンバー同士に限定 |
| COMMON §0.9 | 他チャプター→自章 1+、ゲスト→紹介者経由、紹介者除外 |
| SPEC-015 §3.4 | 121 入口の subject 種別ごとの期待出力 |
| Fit&Gap | 現行実装ギャップと Phase 328 案 |

## DoD

- [x] COMMON に実践シナリオ
- [x] SPEC-015 整合
- [x] Fit&Gap
- [x] INDEX / 進捗 / Registry
- [x] develop merge
- [ ] main 反映（develop push の約5分後）

## 取り込み証跡（Merge Evidence）

```
merge commit id: 94234e926cf180386075816d45923c0774c637f8
source branch: feature/phase327-referral-suggestion-practice-ssot
target branch: develop
phase id: 327
phase type: docs
related ssot: SPEC-015 / REFERRAL_SUGGESTION_COMMON §0.9

test command: （docs フェーズのためスキップ）
test result: スキップ（docs）

changed files:
docs/02_specifications/SSOT_REGISTRY.md
docs/INDEX.md
docs/SSOT/FIT_AND_GAP_REFERRAL_SUGGESTION_PRACTICE.md
docs/SSOT/ONETOONE_REFERRAL_SUGGESTION_REQUIREMENTS.md
docs/SSOT/REFERRAL_SUGGESTION_COMMON.md
docs/dragonfly_progress.md
docs/process/PHASE_REGISTRY.md
docs/process/phases/PHASE_327_referral_suggestion_practice_ssot_PLAN.md
docs/process/phases/PHASE_327_referral_suggestion_practice_ssot_REPORT.md
docs/process/phases/PHASE_327_referral_suggestion_practice_ssot_WORKLOG.md

scope check: OK
ssot check: OK（UPDATE REQUIRED を本 Phase で実施）
dod check: OK
```

## 次

**Phase 328（案）:** プロンプト・Normalizer・UI で §0.9 を実装（Fit&Gap P1–P4）。
