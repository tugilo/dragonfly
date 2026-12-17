# Phase 326 REPORT — AI / Zoom 資格情報の再暗号化保存 500 修正

- **Phase Type:** implement
- **Date:** 2026-12-17 16:58 JST
- **Status:** 実装完了（merge / 本番反映は未）

## Summary

復号不能な暗号化 Secret（APP_KEY 不一致等）が残っていると、設定画面からの再保存が Eloquent dirty 判定で `DecryptException` → HTTP 500 になっていた。`replaceEncryptedAttribute()` で安全に上書きできるようにした。

## Changed files（予定）

- `www/app/Models/Concerns/ReadsEncryptedAttributes.php`
- `www/app/Http/Controllers/Ai/UserAiCredentialController.php`
- `www/app/Http/Controllers/Zoom/UserZoomCredentialController.php`
- `www/resources/js/admin/pages/ReligoSettings.jsx`
- `www/tests/Feature/Ai/UserAiCredentialTest.php`
- `www/tests/Feature/Zoom/UserZoomCredentialTest.php`
- `docs/process/phases/PHASE_326_*`
- `docs/process/PHASE_REGISTRY.md`
- `docs/INDEX.md` / `docs/dragonfly_progress.md`

## Test

- `php artisan test` → **627 passed**
- `npm run build` → 成功

## DoD

- [x] 復号不能 api_key でも PUT で再保存可能（テスト）
- [x] Zoom secrets も同様
- [x] 既存テスト green
- [ ] develop merge / 本番デプロイ（ユーザー承認後）

## Merge Evidence

（merge 後に追記）
