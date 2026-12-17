/**
 * 応援したい人リスト — 業種つながり検索 Web アプリ（読取専用）
 *
 * 【重要】このスクリプトは「応援したい人リスト」本体に紐づけない。
 * script.google.com でスタンドアロンプロジェクトを新規作成し、
 * 本ファイルを Code.gs、同梱 HTML を Index.html として貼る。
 *
 * - 本体シートへの書き込みは一切しない（読取のみ）
 * - 名簿同期 GAS（roster_sync）とは別プロジェクト
 * - 管理・再デプロイはチャプター用 Google アカウントで行う想定
 *
 * デプロイ:
 * 1. プロジェクトの設定で Script Properties に LIVING_SPREADSHEET_ID を任意設定可
 *    （未設定時は下記 DEFAULT_LIVING_SPREADSHEET_ID）
 * 2. デプロイ → 新しいデプロイ → 種類: ウェブアプリ
 *    - 実行ユーザー: 自分（デプロイしたアカウント）
 *    - アクセスできるユーザー: DragonFly 運用に合わせて選択
 * 3. デプロイアカウントに本体シートの「閲覧者」以上が必要
 */

var DEFAULT_LIVING_SPREADSHEET_ID = '1HY1z_HWZSIO5KBu4QDPyVxhlYjtjNy3DCK_kZBwghJs';
var SUMMARY_SHEET = 'まとめ';
var RESERVED_SHEETS = {
  'まとめ': true,
  'テンプレート': true,
  '退会者保管': true,
  '変更ログ': true,
  '_スクリプト': true,
  'まとめ_取込前_20261209': true
};

// 個人シート想定列（1行目ヘッダ）
var COL = {
  name: 2, // B 名前
  category: 3, // C カテゴリー
  goal: 4, // D 目標や課題
  relation: 5, // E 関係性
  wantIntro: 6, // F 紹介して欲しい人
  status: 7, // G ステータス
  priority: 8 // H 優先度
};

function doGet() {
  // HtmlService は HTML 内 meta だけでは viewport が効かないことがある。
  // 未設定だとスマホが ~980px 幅扱いになり PC レイアウトのまま縮む。
  return HtmlService.createHtmlOutputFromFile('Index')
    .setTitle('業種つながり検索 — 応援したい人リスト')
    .addMetaTag('viewport', 'width=device-width, initial-scale=1, viewport-fit=cover')
    .setXFrameOptionsMode(HtmlService.XFrameOptionsMode.ALLOWALL);
}

function getLivingSpreadsheetId_() {
  var props = PropertiesService.getScriptProperties();
  var fromProp = props.getProperty('LIVING_SPREADSHEET_ID');
  return fromProp || DEFAULT_LIVING_SPREADSHEET_ID;
}

/** UI 初期表示用メタ情報（本体は読取のみ） */
function getAppMeta() {
  var id = getLivingSpreadsheetId_();
  var ss = SpreadsheetApp.openById(id);
  return {
    spreadsheetId: id,
    spreadsheetName: ss.getName(),
    spreadsheetUrl: ss.getUrl(),
    readOnly: true,
    note: 'この画面は応援したい人リストを参照するだけで、書き込みません。'
  };
}

/**
 * 業種キーワードで検索する。
 * @param {string} keyword
 * @return {Object}
 */
function searchByIndustry(keyword) {
  var q = String(keyword || '').trim();
  if (!q) {
    return { ok: false, error: 'キーワードを入力してください（例: 造園）', query: q };
  }
  if (q.length > 40) {
    return { ok: false, error: 'キーワードは40文字以内にしてください', query: q };
  }

  var ss = SpreadsheetApp.openById(getLivingSpreadsheetId_());
  var qNorm = normalizeText_(q);

  var listHits = searchPersonalLists_(ss, qNorm, q);
  var wishHits = searchSummaryWishes_(ss, qNorm, q);

  return {
    ok: true,
    query: q,
    searchedAt: Utilities.formatDate(new Date(), 'Asia/Tokyo', 'yyyy-MM-dd HH:mm') + ' JST',
    listHits: listHits,
    wishHits: wishHits,
    listCount: listHits.length,
    wishCount: wishHits.length
  };
}

function searchPersonalLists_(ss, qNorm, qRaw) {
  var sheets = ss.getSheets();
  var out = [];
  for (var s = 0; s < sheets.length; s++) {
    var sh = sheets[s];
    var title = sh.getName();
    if (RESERVED_SHEETS[title]) continue;

    var lastRow = sh.getLastRow();
    if (lastRow < 2) continue;
    var lastCol = Math.max(sh.getLastColumn(), 8);
    var values = sh.getRange(2, 1, lastRow - 1, lastCol).getDisplayValues();

    for (var i = 0; i < values.length; i++) {
      var row = values[i];
      var personName = String(row[COL.name - 1] || '').trim();
      if (!personName) continue;

      var category = String(row[COL.category - 1] || '');
      var wantIntro = String(row[COL.wantIntro - 1] || '');
      var goal = String(row[COL.goal - 1] || '');
      var hay = normalizeText_(category + ' ' + wantIntro + ' ' + goal + ' ' + personName);
      if (hay.indexOf(qNorm) < 0) continue;

      out.push({
        owner: title,
        ownerSheetUrl: sheetUrl_(ss, sh),
        personName: personName,
        category: category,
        wantIntro: wantIntro,
        status: String(row[COL.status - 1] || ''),
        priority: String(row[COL.priority - 1] || ''),
        matchedIn: matchedFields_(qNorm, {
          'カテゴリー': category,
          '紹介して欲しい人': wantIntro,
          '目標や課題': goal,
          '名前': personName
        })
      });
    }
  }
  out.sort(function (a, b) {
    var c = a.owner.localeCompare(b.owner, 'ja');
    return c !== 0 ? c : a.personName.localeCompare(b.personName, 'ja');
  });
  return out;
}

function searchSummaryWishes_(ss, qNorm, qRaw) {
  var summary = ss.getSheetByName(SUMMARY_SHEET);
  if (!summary) return [];
  var last = summary.getLastRow();
  if (last < 2) return [];

  // A:No B:氏名 C:カテゴリ D:役職 E〜H:RF
  var values = summary.getRange(2, 1, last - 1, 8).getDisplayValues();
  var out = [];
  for (var i = 0; i < values.length; i++) {
    var name = String(values[i][1] || '').trim();
    if (!name) continue;
    var memberCat = String(values[i][2] || '');
    var need = String(values[i][4] || '');
    var goal = String(values[i][5] || '');
    var referral = String(values[i][6] || '');
    var how = String(values[i][7] || '');
    var hay = normalizeText_(need + ' ' + goal + ' ' + referral + ' ' + how);
    if (hay.indexOf(qNorm) < 0) continue;

    out.push({
      member: name,
      memberCategory: memberCat,
      role: String(values[i][3] || ''),
      snippet: firstSnippet_(qRaw, [need, goal, referral, how]),
      matchedIn: matchedFields_(qNorm, {
        'ニーズ': need,
        '目標': goal,
        'リファーラル': referral,
        '伝え方': how
      })
    });
  }
  return out;
}

function matchedFields_(qNorm, map) {
  var keys = Object.keys(map);
  var hit = [];
  for (var i = 0; i < keys.length; i++) {
    var k = keys[i];
    if (normalizeText_(map[k]).indexOf(qNorm) >= 0) hit.push(k);
  }
  return hit;
}

function firstSnippet_(qRaw, texts) {
  var q = String(qRaw || '');
  for (var i = 0; i < texts.length; i++) {
    var t = String(texts[i] || '').replace(/\s+/g, ' ').trim();
    if (!t) continue;
    var idx = t.indexOf(q);
    if (idx < 0) {
      // 全角半角差などで見つからない場合は先頭を返す
      if (normalizeText_(t).indexOf(normalizeText_(q)) >= 0) {
        return t.length > 120 ? t.substring(0, 120) + '…' : t;
      }
      continue;
    }
    var start = Math.max(0, idx - 20);
    var end = Math.min(t.length, idx + q.length + 40);
    var snip = t.substring(start, end);
    if (start > 0) snip = '…' + snip;
    if (end < t.length) snip = snip + '…';
    return snip;
  }
  return '';
}

function normalizeText_(s) {
  return String(s || '')
    .toLowerCase()
    .replace(/[Ａ-Ｚａ-ｚ０-９]/g, function (ch) {
      return String.fromCharCode(ch.charCodeAt(0) - 0xFEE0);
    })
    .replace(/[\s\u3000]/g, '');
}

function sheetUrl_(ss, sh) {
  return 'https://docs.google.com/spreadsheets/d/' + ss.getId() + '/edit#gid=' + sh.getSheetId();
}
