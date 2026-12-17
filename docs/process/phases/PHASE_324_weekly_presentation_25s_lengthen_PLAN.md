# PLAN: Phase 324 — ウィークリー稿 A〜E を25秒に合わせて少し長くする

| 項目 | 内容 |
|------|------|
| **Phase ID** | **324** |
| **種別** | implement |
| **Related SSOT** | SPEC-004 — [DASHBOARD_WEEKLY_PRESENTATION_REQUIREMENTS.md](../../SSOT/DASHBOARD_WEEKLY_PRESENTATION_REQUIREMENTS.md) |
| **参照** | Living Document §2.0 / §2.5.7 / §2.5.8、[Phase 307](PHASE_307_weekly_presentation_patterns_PLAN.md) |
| **ブランチ** | `feature/phase324-weekly-presentation-25s-lengthen` |
| **開始** | 2026-11-17 10:24 JST |
| **モック比較** | UI コードは変えない（本文データのみ）。モック比較: [MOCK_UI_VERIFICATION.md](../../SSOT/MOCK_UI_VERIFICATION.md) に従い、FIT_AND_GAP の更新は不要と判断する。 |

---

## 1. 背景

§2.5.8 の A〜E は空白除き約110〜127字（300字/分換算で22〜25秒）。2026-11-17 10:22 JST、次廣さんから「どれも25秒には少し短い」との指摘。実際の話速は350字/分前後と見て、各稿に場面か効果の一言を足し、約147〜157字にする。前々版 §2.5.6（約240字）は尺オーバーだったので、その手前に収める。

## 2. 方針

- 構成（名乗り → 事業内容 → 紹介してほしい人 → カテゴリと氏名の締め）と芯「探す・書き写す・確認する」は変えない。
- `TsugihiroWeeklyPresentationPatternsSeeder` の本文を差し替える。
- シーダー再実行で選択中のパターン（ローカルは B）が A に戻らないよう、既存の `weekly_presentation_active_id` が新パターンにあれば残す。無ければ A。
- 利用履歴 `member_weekly_presentation_usages` は触らない。
- ローカル DB は `db:seed --class=TsugihiroWeeklyPresentationPatternsSeeder` で反映。`dragonfly.sql` の再エクスポートはしない（作業ツリーが別件で dirty）。

## 3. Scope

### 含む

- `www/database/seeders/TsugihiroWeeklyPresentationPatternsSeeder.php`
- ローカル DB（members.id=37）への反映
- Living Document §2.0 / §2.5.7 / §2.5.8 / §7 変更ログ
- SPEC-004 変更履歴、INDEX、progress、PHASE_REGISTRY、本三点

### 含まない

- UI・API・migration の変更
- db-export / db-push / 本番反映
- 症状型 §2.5.1〜D、対面 §2.6

## 4. DoD

- [x] Dashboard ウィークリータブの A〜E が新稿（147〜157字）で表示される
- [x] 選択中パターン（B）と利用履歴7件が残る
- [x] Living Document の §2.5.7 / §2.5.8 がシーダーと同文
- [x] `php artisan test` が成功する

## 5. 変更予定ファイル

| 種別 | パス |
|------|------|
| seeder | `www/database/seeders/TsugihiroWeeklyPresentationPatternsSeeder.php` |
| docs | Living Document、SPEC-004、INDEX、progress、PHASE_REGISTRY、本三点 |
