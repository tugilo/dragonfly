# 応援したい人リスト（現行）セットアップ

| 項目 | 内容 |
|------|------|
| 作成 | 2026-12-09 14:10 JST |
| 試作（自動同期） | [応援したい人リスト](https://docs.google.com/spreadsheets/d/1HY1z_HWZSIO5KBu4QDPyVxhlYjtjNy3DCK_kZBwghJs/edit)（tugi@tugilo.com / BNI フォルダ） |
| 取込前バックアップ | [応援したい人リスト_取込前_2026-12-09](https://docs.google.com/spreadsheets/d/1Pdq0a7R_Cc0qzX2k-t2nb0-1vCeJu23nmrfeXa4eLw0/edit) |
| いまの正本（手動運用） | [★DragonFly 40人リスト（ 2026-11-10）](https://docs.google.com/spreadsheets/d/1ZDG5Be6oxzp1RqwtghTu5ncn58OvfKBkNWn_kGo92X4/edit)。入退会はまとめの行と個人タブを手で追加・削除（2026-12-10 15:29 JST 次廣確認）。試作への切り替えは LTST で相談。 |
| 名簿マスター | [BNIバイスプレジデント関連VICE](https://docs.google.com/spreadsheets/d/19D8OY9Iey45RzRb1oxWohBMVSrUiZ2xScVJyJfP9GGg/edit)「メンバー」（ファイル名は VICE。運用上は名簿マスターと呼ぶ） |

## 方針

受講管理シートと同じ型です。

1. **まとめ**の顔ぶれは **名簿マスター**（VICE「メンバー」、No がある行）から取る  
2. 個人タブは「姓 名」で、テンプレートから自動生成する  
3. 入会・退会を検知したら、ファイル全体を BNI フォルダへ日付付きコピーしてから更新する  
4. 退会者の個人タブ内容は「退会者保管」へ退避してから削除する  

## 初回に実施済み（2026-12-09）

- tugilo の BNI フォルダへ現行コピーを作成（日付なし）  
- 取込前バックアップを作成  
- まとめを VICE 順に並べ替え（55名）。RF 文言は取込前スナップショットから氏名キーで引き継ぎ  
- 岡治タブを「岡治 昴樹」→「岡治 昂樹」にリネーム（VICE の氏名に合わせる）  
- 「退会者保管」「変更ログ」を追加  
- まとめ列: `No` / `氏名` / `カテゴリ` / `今期の役職` / RF4列 / `入会日` / `更新日` / 件数（K–S） 

 

## GAS の安装（完了・2026-12-09 16:35 JST）

コンテナ紐づけプロジェクト: [応援したい人リスト 名簿同期](https://script.google.com/home/projects/1ulpc6yXP_R_qfEUFbK6Jbqurx9KGisjoMl08SEJ7eg2JmwTz83zgD3T7/edit)

| 項目 | 状態 |
|------|------|
| コード | [`dragonfly_ouenlist_roster_sync.gs`](dragonfly_ouenlist_roster_sync.gs) を `コード.gs` に反映済み |
| 初回同期 | `syncRosterNow` 実行完了（権限承認済み） |
| 時間トリガー | `syncRosterNow` を **10分ごと** で安装済み |
| シートメニュー | 「応援リスト」→ 今すぐ同期 / トリガー安装・削除（再読み込み後に表示） |

再安装が必要な場合の手順:

1. 現行シートを開く →「拡張機能」→「Apps Script」  
2. [`dragonfly_ouenlist_roster_sync.gs`](dragonfly_ouenlist_roster_sync.gs) を貼って保存  
3. `syncRosterNow` → 権限承認 → `installTriggers`

## 動作

| 処理 | 内容 |
|------|------|
| 名簿同期 | 名簿マスター → まとめ（カテゴリ・入会日。今期の役職はマスターに今期列があるとき反映） |
| 氏名リンク | まとめ B 列（No の右）から各個人タブへジャンプ（同期時に gid を再設定） |
| 個人シート | まとめにいるがタブが無い人はテンプレートを複製して作成 |
| 入退会バックアップ | 差分があるとき `応援したい人リスト_backup_YYYY-MM-dd_HHmm` を BNI フォルダへ作成 |
| 退会 | 個人タブを退会者保管へ退避後に削除。まとめから行を外す |

## 業種検索 Web UI（本体と分離）

業種キーワード検索は **別のスタンドアロン GAS Web アプリ** にする。本体シートには書き込まない。

手順: [`dragonfly_ouenlist_industry_search_setup_20261209.md`](dragonfly_ouenlist_industry_search_setup_20261209.md)

## 注意

- 2026-11-10 ファイルはいまの正本として手動運用中。試作側の GAS はこのファイルに載せない（切り替えは LTST 合意後）  
- VICE の「名」列がかなになっている行がある（例: 岡治）。同期は **氏名** 列を分割して使う  
- 最終的な持ち主は DragonFly アカウントへ移す（LTST 合意後）。いまは tugilo 上の試作・現行  
- 業種検索のデプロイ・公開範囲は名簿同期 GAS と混ぜない  

