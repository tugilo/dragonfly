# Phase 326 WORKLOG — AI / Zoom 資格情報の再暗号化保存 500 修正

tool: cursor

## 2026-12-17 16:55 JST — 原因特定

- 本番 `PUT /api/ai/credentials` が **500 Server Error**（GET は `credential_decrypt_error: true` / `has_api_key: false`）。
- ローカル再現: 壊れた ciphertext を DB に直書き → `$cred->api_key = 'new'; $cred->save()` で `DecryptException: The payload is invalid.`
- スタック: `save` → `isDirty` → `getDirty` → `originalIsEquivalent` → `castAttribute` → `fromEncryptedString`（original の復号失敗）。

## 判断

- UI 側の再入力導線は既にあるが、save 経路が落ちるため復旧できない。
- 修正は encrypted 属性の「復号不能 original を先に null 化してから set」が最小。AI と Zoom の両方に適用する。

## 2026-12-17 16:58 JST — 実装

- `ReadsEncryptedAttributes::replaceEncryptedAttribute()` を追加。
  - 復号不能時: DB を null → 当該属性だけ `syncOriginalAttribute` → `setAttribute`
  - 複数属性連続置換で `setRawAttributes` 全体 sync すると、先に置換した属性が dirty から外れ DB null のまま残るため、属性単位 sync に変更。
- `UserAiCredentialController` / `UserZoomCredentialController` の secret 更新で利用。
- 設定画面の 500 時メッセージを少し具体化（`ReligoSettings.jsx`）。
- テスト追加: AI / Zoom の「壊れた ciphertext 上書き」各 1。
- `php artisan test` 627 passed / `npm run build` 成功。ローカルで user_id=2 の壊れたキー上書きも確認。
