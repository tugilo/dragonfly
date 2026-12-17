# Phase 328 REPORT — リファーラル実践シナリオ implement

- **Phase Type:** implement
- **Status:** completed（develop merge 済み）
- **Related SSOT:** SPEC-015 §3.4 / COMMON §0.9

## 結果

- Normalizer・紹介者解決・AI プロンプト・リスト UI を COMMON §0.9 に沿って実装。
- Unit: `ReferralSuggestionPracticeNormalizerTest` / 既存 ViaConnector テストは回帰確認。
- test command: `php artisan test` — **636 passed**
- build: `npm run build` — OK

## Merge Evidence

- merge commit id: `b30f176bdc729cc7ab22d3f943f27870a62b8b01`
- source branch: `feature/phase328-referral-suggestion-practice`
- target branch: `develop`
- phase id: 328（322 同梱）
- phase type: implement
- related ssot: SPEC-015 §3.4 / COMMON §0.9
- test command: `php artisan test`
- test result: 636 passed
- scope check: OK
- ssot check: OK
- dod check: OK
- changed files: 328/322 merge 全体（ReferralSuggestion* / ReferralOneToOneSubjectContext / ZoomMemberResolver 等 23 files）