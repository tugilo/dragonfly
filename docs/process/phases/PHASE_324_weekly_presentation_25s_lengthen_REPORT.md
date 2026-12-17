# REPORT: Phase 324 — ウィークリー稿 A〜E を25秒に合わせて少し長くする

| 項目 | 内容 |
|------|------|
| **完了** | 2026-11-17 10:28 JST |
| **種別** | implement |
| **Related SSOT** | SPEC-004 |

## Summary

Dashboard ウィークリータブの A〜E を、空白除き110〜127字から147〜157字に伸ばした。各稿に場面か効果の一言を足しただけで、構成と芯は変えていない。シーダーは既存の選択パターンを残すようにし、ローカル DB に反映した（active = B・利用履歴7件は維持）。Living Document §2.5.7 / §2.5.8 も同文にした。

## 文字数（空白除き）

| ID | 旧 | 新 |
|----|----|----|
| A 定番 | 約125 | 157 |
| B 26年 | 125 | 156 |
| C 属人化 | 約110 | 147 |
| D 士業 | 約115 | 153 |
| E 多店舗 | 約110 | 155 |

## DoD Check

| Item | Result |
|------|--------|
| Dashboard に新稿 | OK（ブラウザで B 新稿を確認、DB で A〜E の文字数を確認） |
| 選択・履歴の維持 | OK（active = B、利用履歴7件） |
| Living Document と同文 | OK |
| テスト | OK（625 passed / 2304 assertions） |

## 残課題

- 本番 DB への反映は未実施（db-push は人間承認が必要）。
- commit / merge / push は未実施。`docs/INDEX.md`・`docs/dragonfly_progress.md` に別件の未コミット差分が混在しているため、取り込み方を次廣さんに確認する。

## Merge Evidence

未記録（commit / merge 後に追記）。

### changed files（Phase 324）

```
docs/INDEX.md
docs/SSOT/DASHBOARD_WEEKLY_PRESENTATION_REQUIREMENTS.md
docs/dragonfly_progress.md
docs/process/PHASE_REGISTRY.md
docs/process/phases/PHASE_324_weekly_presentation_25s_lengthen_PLAN.md
docs/process/phases/PHASE_324_weekly_presentation_25s_lengthen_WORKLOG.md
docs/process/phases/PHASE_324_weekly_presentation_25s_lengthen_REPORT.md
docs/strategy/networking/BNI_Tsugihiro_Atsushi_Intro_Living_Document.md
www/database/seeders/TsugihiroWeeklyPresentationPatternsSeeder.php
```
