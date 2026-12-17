# Phase 328 WORKLOG

## 2026-12-17 17:31 JST

- **Subject コンテキスト:** `ReferralOneToOneSubjectContext` で kind / 紹介者を notes＋名簿から解決。ゲスト・他章のみ `allow_home_member_targets`。
- **Normalizer:** `via_referrer_to_member` 追加。ゲストで紹介者を connector にする via_connector を拒否。紹介者を to から除外。peer コーパス空の根拠なき via_connector を抑制。
- **AI プロンプト:** relationship モードに §0.9 実践と `via_referrer_to_member` スキーマを追記。
- **UI:** `via_referrer_to_member` の「紹介者に依頼」導線。
- **共用:** `MemberNameMatch` は Phase 322 Zoom 照合でも利用。