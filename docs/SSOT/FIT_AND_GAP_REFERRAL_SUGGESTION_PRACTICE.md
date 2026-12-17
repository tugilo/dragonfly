# フィット＆ギャップ：リファーラル提案 × 実践ルール（COMMON §0.9）

**調査・要件日:** 2026-12-17 17:22 JST  
**要件 SSOT:** [REFERRAL_SUGGESTION_COMMON.md](REFERRAL_SUGGESTION_COMMON.md) §0.9、[ONETOONE_REFERRAL_SUGGESTION_REQUIREMENTS.md](ONETOONE_REFERRAL_SUGGESTION_REQUIREMENTS.md) §3.4（SPEC-015）  
**契機:** 本番 `one_to_ones.id=230`（砂山・ゲスト）の提案で紹介者・倉持さんが `via_connector` として出た

---

## 1. サマリ

| 領域 | Fit | Gap |
|------|-----|-----|
| 相手中心の問い | COMMON North Star に「会うべき相手」はある | 「subject のために誰へ繋ぐか」がプロンプト／UI の主軸になっていない |
| 他チャプター → 自章メンバー | 名簿に自章メンバーはある | **自章メンバーへのリファーラルを本命出力にしない**（同章除外が広すぎる） |
| ゲスト → 章内メンバー | guest type は DB にある | Normalizer が章内 `to_member_id` をほぼ弾く。紹介者経由フロー未実装 |
| 紹介者除外 | — | **紹介者を候補から除外する不変条件がない** |
| 社外・つなぎ手経由 | `via_connector`・自己つなぎ手ガード（Phase 276）あり | 議事録に紹介者名があると **紹介者＝つなぎ手**として誤提案しうる |

**結論:** Phase 328（2026-12-17）で P0–P1 のサーバ／AI／UI 最小を実装。P6（他章名簿横断）は未着手。

---

## 2. 実例（砂山 `#230`）

| 項目 | 値 |
|------|----|
| subject | `members.id=485` 砂山 紀隆（guest） |
| 紹介者 | 倉持 賢一（`#10`） |
| owner / requester | 次廣 淳（`#37`） |
| run | 本番 `one_to_one_referral_suggestion_runs.id=40`（2026-12-17 17:10 JST） |
| corpus_meta | consented_owner_count=0（横断コーパス空） |

| suggestion | direction | 問題 |
|------------|-----------|------|
| `#71` | `owner_to_target` / 社外ラベル | 社外像としては許容。相手中心の「誰に繋ぐか」ではない |
| `#72` | `via_connector` / from=倉持 | **紹介者本人が候補**。実践上無意味 |

---

## 3. Gap 一覧

| ID | Gap | 優先 | 対応案 |
|----|-----|------|--------|
| P1 | 他チャプター 121 で自章メンバー候補を出さない | P0 | **328 実装** — `allow_home_member_targets` + `via_referrer_to_member` |
| P2 | ゲストで章内メンバー候補を出さない／弾く | P0 | **328 実装** — 同上 |
| P3 | 紹介者を候補から除外しない | P0 | **328 実装** — `ReferralOneToOneSubjectContext` + Normalizer reject |
| P4 | 紹介者経由 UX（伝える／依頼）がない | P1 | **328 実装** — `ReferralSuggestionList`「紹介者に依頼」ボタン |
| P5 | 横断コーパス空でも `member_network` が付く | P1 | **328 部分** — ゲスト＋紹介者 connector かつ source 無し時のみ抑制 |
| P6 | 他チャプター名簿を候補に含めない | P2 | 任意で他章メンバーを候補に（実践「他章にも繋ぐ」） |

---

## 4. 推奨次 Phase

**Phase 328（案）: リファーラル提案 — 実践シナリオ implement**

- Scope: `ReferralSuggestionAiService`、`ReferralSuggestionPayloadNormalizer`、必要なら UI、テスト、本 Fit&Gap 更新
- DoD:
  - ゲスト 121 で紹介者がつなぎ先として保存されない
  - 他チャプター／ゲストで自章メンバー候補が出うる
  - ゲスト経路の UI が紹介者依頼を既定にする（または明示）

---

## 5. 変更履歴

| 日付 | 内容 |
|------|------|
| 2026-12-17 17:22 JST | 初版（Phase 327 docs）。 |
| 2026-12-17 17:35 JST | Phase 328 implement 反映（P0–P1 実装状況）。 |
