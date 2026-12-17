# Phase 322 WORKLOG

## 2026-12-17（Phase 328 同一作業ツリーで実装）

- **ZoomMemberResolver:** 氏名は `MemberNameMatch` で空白除去後に SQL `REPLACE` 照合。email 最優先。`type=member` かつ未退会を優先し、曖昧（active member 複数）は `unmatched`。
- **ZoomMeetingSyncService:** `matchMember` を Resolver に委譲。
- **UI:** `CounterpartPickerDialog` の検索も空白正規化でヒット。
- **テスト:** `ZoomMemberResolverTest`（空白・member 優先・曖昧・suggest）。