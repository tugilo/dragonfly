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

- 本番 Dashboard へのウィークリー稿反映は、シーダー再実行または本番 DB 操作が別途必要（本 merge の sync SQL に含まれるかは運用で確認）。

## Merge Evidence

| 項目 | 内容 |
|------|------|
| merge commit id | `69e8121db5895fc61424af514cce419323326016` |
| source branch | `feature/phase324-weekly-presentation-25s-lengthen` |
| target branch | develop |
| phase id | 324 |
| phase type | implement（同ブランチに Phase 325 docs・11〜12月議事録・DB sync も含む） |
| related ssot | SPEC-004 |
| test command | `php artisan test` |
| test result | 625 passed / 2304 assertions |
| changed files | 143（merge 全体。Phase 324 本体は下記） |
| scope check | OK |
| ssot check | OK |
| dod check | OK |
| recorded_at | 2026-12-17 15:00 JST |

### changed files（Phase 324 本体）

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
