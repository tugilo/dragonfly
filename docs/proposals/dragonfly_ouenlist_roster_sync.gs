/**
 * 応援したい人リスト — 名簿マスター同期・個人シート生成・入退会バックアップ
 *
 * 使い方（初回）:
 * 1. 対象スプレッドシートを開き「拡張機能」→「Apps Script」
 * 2. このファイルの内容を Code.gs に貼り付けて保存
 * 3. 初回は syncRosterNow を手動実行（権限承認・Drive コピー権限）
 * 4. installTriggers を実行（10分ごと同期）
 *
 * 参照元（名簿マスター）: BNIバイスプレジデント関連VICE「メンバー」
 * 受講管理シートと同じく、IMPORTRANGE ではなく値の書き込みで同期する。
 */

var ROSTER_SPREADSHEET_ID = '19D8OY9Iey45RzRb1oxWohBMVSrUiZ2xScVJyJfP9GGg';
var ROSTER_SHEET_NAME = 'メンバー';
var SUMMARY_SHEET = 'まとめ';
var TEMPLATE_SHEET = 'テンプレート';
var LEFT_SHEET = '退会者保管';
var LOG_SHEET = '変更ログ';
var BACKUP_FOLDER_ID = '1VzWkuy_McSEJbA8yu7Cv9kutZrllBYij'; // tugilo Drive / BNI
/** 今期。VICE に「{N}期の役職」列があればそれをまとめ D 列へ反映する */
var CURRENT_TERM = 11;
var RESERVED_SHEETS = {
  'まとめ': true,
  'テンプレート': true,
  '退会者保管': true,
  '変更ログ': true,
  '_スクリプト': true
};

function onOpen() {
  SpreadsheetApp.getUi()
    .createMenu('応援リスト')
    .addItem('名簿マスターを今すぐ同期', 'syncRosterNow')
    .addItem('トリガーを安装（10分）', 'installTriggers')
    .addItem('トリガーを削除', 'removeTriggers')
    .addToUi();
}

function installTriggers() {
  removeTriggers();
  ScriptApp.newTrigger('syncRosterNow')
    .timeBased()
    .everyMinutes(10)
    .create();
  SpreadsheetApp.getActive().toast('10分ごとの同期トリガーを安装しました');
}

function removeTriggers() {
  ScriptApp.getProjectTriggers().forEach(function (t) {
    if (t.getHandlerFunction() === 'syncRosterNow') {
      ScriptApp.deleteTrigger(t);
    }
  });
}

function syncRosterNow() {
  var ss = SpreadsheetApp.getActive();
  ensureOpsSheets_(ss);

  var viceMembers = readViceMembers_();
  var summary = ss.getSheetByName(SUMMARY_SHEET);
  var current = readSummaryMembers_(summary);
  var joins = [];
  var leaves = [];

  var viceKeys = {};
  viceMembers.forEach(function (m) {
    viceKeys[m.key] = m;
  });
  var currentKeys = {};
  current.forEach(function (m) {
    currentKeys[m.key] = m;
  });

  viceMembers.forEach(function (m) {
    if (!currentKeys[m.key]) joins.push(m);
  });
  current.forEach(function (m) {
    if (!viceKeys[m.key]) leaves.push(m);
  });

  if (joins.length || leaves.length) {
    createMembershipBackup_(ss, joins, leaves);
  }

  leaves.forEach(function (m) {
    archiveMemberSheet_(ss, m);
  });

  var preserved = {};
  current.forEach(function (m) {
    preserved[m.key] = m;
  });

  writeSummaryFromVice_(summary, viceMembers, preserved);

  viceMembers.forEach(function (m) {
    ensureMemberSheet_(ss, m);
  });
  writeNameHyperlinks_(ss, viceMembers);

  logChange_(ss, joins, leaves);
  SpreadsheetApp.getActive().toast(
    '同期完了: 在籍' + viceMembers.length +
      ' / 入会' + joins.length +
      ' / 退会' + leaves.length
  );
}

function findTermRoleColumnIndex_(headers) {
  var want = String(CURRENT_TERM) + '期の役職';
  for (var i = 0; i < headers.length; i++) {
    if (String(headers[i] || '').trim() === want) return i;
  }
  // VICE に今期列が無い間は上書きしない（まとめの今期の役職を維持）
  return -1;
}

function readViceMembers_() {
  var roster = SpreadsheetApp.openById(ROSTER_SPREADSHEET_ID);
  var sheet = roster.getSheetByName(ROSTER_SHEET_NAME);
  var values = sheet.getDataRange().getValues();
  if (!values.length) return [];
  var headers = values[0];
  var roleIdx = findTermRoleColumnIndex_(headers);
  var out = [];
  for (var i = 1; i < values.length; i++) {
    var row = values[i];
    var no = String(row[0] || '').trim();
    var full = String(row[1] || '').trim();
    if (!no || !full) continue;
    var parts = splitFullName_(full);
    var sei = parts[0];
    var mei = parts[1];
    var sheetName = sei + ' ' + mei;
    out.push({
      no: no,
      sei: sei,
      mei: mei,
      full: full,
      sheet: sheetName,
      category: String(row[12] || '').trim(), // カテゴリー
      roleCurrent: roleIdx >= 0 ? String(row[roleIdx] || '').trim() : '',
      join: row[25] || '',
      key: normalizeKey_(sei + mei)
    });
  }
  return out;
}

function splitFullName_(full) {
  var cleaned = String(full).replace(/\u3000/g, ' ').trim();
  var idx = cleaned.indexOf(' ');
  if (idx < 0) return [cleaned, ''];
  return [cleaned.substring(0, idx), cleaned.substring(idx + 1).trim()];
}

function normalizeKey_(s) {
  return String(s || '').replace(/[\s\u3000]/g, '');
}

function readSummaryMembers_(summary) {
  var last = Math.max(summary.getLastRow(), 1);
  if (last < 2) return [];
  // A:No B:氏名 C:カテゴリ D:今期の役職 E〜H:RF I:入会 J:更新
  var values = summary.getRange(2, 1, last - 1, 10).getValues();
  var out = [];
  for (var i = 0; i < values.length; i++) {
    var sheetName = String(values[i][1] || '').trim();
    if (!sheetName) continue;
    var parts = splitFullName_(sheetName);
    var sei = parts[0];
    var mei = parts[1];
    out.push({
      row: i + 2,
      no: values[i][0],
      sei: sei,
      mei: mei,
      sheet: sheetName,
      category: values[i][2],
      roleCurrent: values[i][3],
      need: values[i][4],
      goal: values[i][5],
      referral: values[i][6],
      how: values[i][7],
      join: values[i][8],
      renew: values[i][9],
      key: normalizeKey_(sei + mei)
    });
  }
  return out;
}

function writeSummaryFromVice_(summary, viceMembers, preserved) {
  var last = summary.getLastRow();
  if (last > 1) {
    summary.getRange(2, 1, last - 1, summary.getLastColumn()).clearContent();
  }

  var rows = [];
  var countFormulas = [];
  for (var i = 0; i < viceMembers.length; i++) {
    var m = viceMembers[i];
    var old = preserved[m.key] || {};
    var r = i + 2;
    rows.push([
      i + 1, // A: No
      '', // B: HYPERLINK（ensure 後に writeNameHyperlinks_）
      m.category || old.category || '',
      m.roleCurrent || old.roleCurrent || '',
      old.need || '',
      old.goal || '',
      old.referral || '',
      old.how || '',
      m.join || old.join || '',
      old.renew || ''
    ]);
    countFormulas.push([
      '=IFERROR(IF(INDIRECT("\'"&B' + r + '&"\'!B8")="田中じろう",0,998-COUNTIF(INDIRECT("\'"&B' + r + '&"\'!B2:B1000"),"")),0)',
      '=IFERROR(COUNTIF(INDIRECT("\'"&$B' + r + '&"\'!G2:G41"),L$1),0)',
      '=IFERROR(COUNTIF(INDIRECT("\'"&$B' + r + '&"\'!G2:G41"),M$1),0)',
      '=IFERROR(COUNTIF(INDIRECT("\'"&$B' + r + '&"\'!G2:G41"),N$1),0)',
      '=IFERROR(COUNTIF(INDIRECT("\'"&$B' + r + '&"\'!G2:G41"),O$1),0)',
      '=IFERROR(COUNTIF(INDIRECT("\'"&$B' + r + '&"\'!G2:G41"),P$1),0)',
      '=IFERROR(COUNTIF(INDIRECT("\'"&$B' + r + '&"\'!G2:G41"),Q$1),0)',
      '=IFERROR(COUNTIF(INDIRECT("\'"&$B' + r + '&"\'!G2:G41"),R$1),0)',
      '=IFERROR(COUNTIF(INDIRECT("\'"&$B' + r + '&"\'!G2:G41"),S$1),0)'
    ]);
  }

  if (!rows.length) return;
  summary.getRange(1, 1, 1, 4).setValues([['No', '氏名（シートへ）', 'カテゴリ', '今期の役職']]);
  summary.getRange(2, 1, rows.length, 10).setValues(rows);
  summary.getRange(2, 11, rows.length, 9).setFormulas(countFormulas);
}

/** まとめ B 列に各個人シートへのリンクを付ける */
function writeNameHyperlinks_(ss, viceMembers) {
  var summary = ss.getSheetByName(SUMMARY_SHEET);
  var formulas = [];
  for (var i = 0; i < viceMembers.length; i++) {
    var m = viceMembers[i];
    var label = String(m.sheet || '').replace(/"/g, '""');
    var sh = ss.getSheetByName(m.sheet) || findSheetByKey_(ss, m.key);
    if (sh) {
      formulas.push(['=HYPERLINK("#gid=' + sh.getSheetId() + '","' + label + '")']);
    } else {
      formulas.push(['="' + label + '"']);
    }
  }
  if (formulas.length) {
    summary.getRange(2, 2, formulas.length, 1).setFormulas(formulas);
  }
}

function ensureMemberSheet_(ss, member) {
  var existing = findSheetByKey_(ss, member.key);
  if (existing) {
    if (existing.getName() !== member.sheet) {
      try {
        existing.setName(member.sheet);
      } catch (e) {
        // 同名衝突時はキー一致シートを維持
      }
    }
    return existing;
  }

  var template = ss.getSheetByName(TEMPLATE_SHEET);
  if (!template) throw new Error('テンプレートシートがありません');
  var created = template.copyTo(ss);
  created.setName(member.sheet);
  ss.setActiveSheet(created);
  ss.moveActiveSheet(ss.getNumSheets());
  return created;
}

function findSheetByKey_(ss, key) {
  var sheets = ss.getSheets();
  var aliases = alternateKeys_(key);
  for (var i = 0; i < sheets.length; i++) {
    var name = sheets[i].getName();
    if (RESERVED_SHEETS[name]) continue;
    var nk = normalizeKey_(name);
    if (aliases.indexOf(nk) >= 0) return sheets[i];
  }
  return null;
}

/** 表記ゆれ（昴/昂 など）の候補キー */
function alternateKeys_(key) {
  var list = [key];
  if (key.indexOf('昂') >= 0) list.push(key.replace(/昂/g, '昴'));
  if (key.indexOf('昴') >= 0) list.push(key.replace(/昴/g, '昂'));
  return list;
}

function archiveMemberSheet_(ss, member) {
  var sheet = ss.getSheetByName(member.sheet) || findSheetByKey_(ss, member.key);
  if (!sheet) return;
  var left = ss.getSheetByName(LEFT_SHEET);
  var stamp = Utilities.formatDate(new Date(), 'Asia/Tokyo', 'yyyy-MM-dd');
  var values = sheet.getDataRange().getValues();
  left.appendRow([stamp, member.sei, member.mei, member.sheet, '退会検知']);
  if (values.length) {
    left.getRange(left.getLastRow() + 1, 1, values.length, values[0].length).setValues(values);
    left.appendRow(['---']);
  }
  ss.deleteSheet(sheet);
}

function createMembershipBackup_(ss, joins, leaves) {
  var stamp = Utilities.formatDate(new Date(), 'Asia/Tokyo', 'yyyy-MM-dd_HHmm');
  var name = ss.getName() + '_backup_' + stamp;
  var file = DriveApp.getFileById(ss.getId());
  var folder = DriveApp.getFolderById(BACKUP_FOLDER_ID);
  file.makeCopy(name, folder);
}

function ensureOpsSheets_(ss) {
  if (!ss.getSheetByName(LEFT_SHEET)) {
    var left = ss.insertSheet(LEFT_SHEET);
    left.appendRow(['退避日', '姓', '名', '旧シート名', '事由']);
    left.hideSheet();
  }
  if (!ss.getSheetByName(LOG_SHEET)) {
    var log = ss.insertSheet(LOG_SHEET);
    log.appendRow(['日時', '入会', '退会', '在籍数']);
  }
}

function logChange_(ss, joins, leaves) {
  var log = ss.getSheetByName(LOG_SHEET);
  var stamp = Utilities.formatDate(new Date(), 'Asia/Tokyo', 'yyyy-MM-dd HH:mm');
  log.appendRow([
    stamp,
    joins.map(function (m) { return m.sheet; }).join(', '),
    leaves.map(function (m) { return m.sheet; }).join(', '),
    ss.getSheetByName(SUMMARY_SHEET).getLastRow() - 1
  ]);
}
