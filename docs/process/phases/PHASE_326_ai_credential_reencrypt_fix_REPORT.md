# Phase 326 REPORT — AI / Zoom 資格情報の再暗号化保存 500 修正

- **Phase Type:** implement
- **Date:** 2026-12-17 16:58 JST
- **Status:** completed（develop merge 済）

## Summary

復号不能な暗号化 Secret（APP_KEY 不一致等）が残っていると、設定画面からの再保存が Eloquent dirty 判定で `DecryptException` → HTTP 500 になっていた。`replaceEncryptedAttribute()` で安全に上書きできるようにした。

## Test

- `php artisan test` → **627 passed**
- `npm run build` → 成功

## DoD

- [x] 復号不能 api_key でも PUT で再保存可能（テスト）
- [x] Zoom secrets も同様
- [x] 既存テスト green
- [x] develop merge
- [ ] main 反映（develop push の約5分後）

## 取り込み証跡（Merge Evidence）

```
merge commit id: 9e72a4d0925e02fbc602b0a052ca43533df54378
source branch: feature/phase326-ai-credential-reencrypt-fix
target branch: develop
phase id: 326
phase type: implement
related ssot: SPEC-013 / SPEC-012（Zoom BYO credentials）

test command: php artisan test
test result: 627 passed

changed files:
docs/INDEX.md
docs/dragonfly_progress.md
docs/process/PHASE_REGISTRY.md
docs/process/phases/PHASE_326_ai_credential_reencrypt_fix_PLAN.md
docs/process/phases/PHASE_326_ai_credential_reencrypt_fix_REPORT.md
docs/process/phases/PHASE_326_ai_credential_reencrypt_fix_WORKLOG.md
www/app/Http/Controllers/Ai/UserAiCredentialController.php
www/app/Http/Controllers/Zoom/UserZoomCredentialController.php
www/app/Models/Concerns/ReadsEncryptedAttributes.php
www/resources/js/admin/pages/ReligoSettings.jsx
www/tests/Feature/Ai/UserAiCredentialTest.php
www/tests/Feature/Zoom/UserZoomCredentialTest.php

scope check: OK
ssot check: OK
dod check: OK
```
