# Phase 326 PLAN — AI / Zoom 資格情報の再暗号化保存 500 修正

- **Phase Type:** implement
- **Date:** 2026-12-17 16:55 JST
- **Branch:** `feature/phase326-ai-credential-reencrypt-fix`

## Purpose

本番 `/admin#/settings` で、既存の暗号化 API キーが復号できない状態（APP_KEY 不一致・別環境 DB 混入等）のとき、新しい API キーを入力して保存すると **HTTP 500** になる。再入力による復旧を可能にする。

## Related SSOT

- SPEC-013（`docs/SSOT/ONETOONE_PREP_PROFILE_REQUIREMENTS.md` / SSOT_REGISTRY）
- SPEC-012 拡張（ユーザーごと Zoom credentials・Phase 189）

## Root cause（確認済）

Eloquent `encrypted` キャスト属性が DB 上で復号不能なとき、`Model::save()` → `isDirty()` → `originalIsEquivalent()` が **original 側を decrypt** して `DecryptException` が未捕捉で 500 になる。

## Scope

- `www/app/Models/Concerns/ReadsEncryptedAttributes.php`
- `www/app/Http/Controllers/Ai/UserAiCredentialController.php`
- `www/app/Http/Controllers/Zoom/UserZoomCredentialController.php`（同系統の再発防止）
- `www/tests/Feature/Ai/UserAiCredentialTest.php`
- `www/tests/Feature/Zoom/UserZoomCredentialTest.php`（該当ケースがあれば）
- `docs/process/phases/PHASE_326_*`
- `docs/process/PHASE_REGISTRY.md`
- `docs/INDEX.md` / `docs/dragonfly_progress.md`（完了時）

## Out of scope

- APP_KEY ローテーション運用そのもの
- React UI の大幅変更（エラー文言の最小改善のみ可）
- 本番 DB の手動クリア（アプリ側で再保存可能にするのが正）

## DoD

1. 復号不能な `api_key` があるユーザーでも、新しい `api_key` を PUT すると **200** で `has_api_key=true` / `credential_decrypt_error=false`
2. Zoom `client_secret` / `webhook_secret_token` も同様に上書き可能
3. 既存の UserAiCredential / UserZoomCredential テストが green
4. 回帰用テストを追加
5. `php artisan test` 全体 green

## Tasks

1. `ReadsEncryptedAttributes` に復号不能時の安全な置換ヘルパを追加
2. AI / Zoom credential update で置換ヘルパを使う
3. テスト追加・実行
4. REPORT / Registry / 進捗更新
