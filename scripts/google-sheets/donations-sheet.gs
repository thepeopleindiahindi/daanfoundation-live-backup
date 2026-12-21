/**
 * Daan Foundation: Donations + Leads receiver (Google Apps Script web app).
 * Tab "Donations": one row per donation number, updated when its status changes.
 * Tab "Leads": one row per unfinished donation form; rows older than 30 days are removed.
 * The website only writes. Nobody can read the sheet through the web app URL.
 * Never put the SECRET in this file, in chat or in git: it lives in Script properties.
 * After any change here: Deploy > Manage deployments > Edit > New version (the URL stays the same).
 */
var DON_HEAD = ['Donation', 'First seen', 'Last update', 'Name', 'Phone', 'Email', 'Cause', 'Amount', 'Method', 'Status', 'Team note'];
var LEAD_HEAD = ['Lead', 'First seen', 'Last update', 'Name', 'Phone', 'Email', 'Cause', 'Amount', 'Status', 'Team note'];
var LEAD_DAYS = 30;
var TZ = 'Asia/Kolkata';

/** Run once by hand: creates the spreadsheet and a random secret. Running it again changes nothing. */
function setup() {
  var p = PropertiesService.getScriptProperties();
  if (!p.getProperty('SHEET_ID')) {
    var ss = SpreadsheetApp.create('Daan Foundation Donations');
    var first = ss.getSheets()[0];
    first.setName('Donations');
    prepare_(first, DON_HEAD);
    prepare_(ss.insertSheet('Leads'), LEAD_HEAD);
    p.setProperty('SHEET_ID', ss.getId());
  }
  if (!p.getProperty('SECRET')) {
    p.setProperty('SECRET', (Utilities.getUuid() + Utilities.getUuid()).replace(/-/g, ''));
  }
  Logger.log('Ready. Spreadsheet: ' + SpreadsheetApp.openById(p.getProperty('SHEET_ID')).getUrl());
}

function prepare_(sh, head) {
  sh.getRange(1, 1, sh.getMaxRows(), head.length).setNumberFormat('@');
  sh.getRange(1, 1, 1, head.length).setValues([head]).setFontWeight('bold');
  sh.setFrozenRows(1);
}

/** Text only: a value typed by a visitor must never run as a formula. */
function clean_(v) {
  v = String(v === undefined || v === null ? '' : v).slice(0, 500);
  return /^[=+\-@\t\r]/.test(v) ? "'" + v : v;
}

function answer_(t) {
  return ContentService.createTextOutput(t).setMimeType(ContentService.MimeType.TEXT);
}

function doGet() {
  return answer_('forbidden');
}

function doPost(e) {
  var p = PropertiesService.getScriptProperties();
  var d;
  try {
    d = JSON.parse(e.postData.contents);
  } catch (x) {
    return answer_('forbidden');
  }
  var secret = p.getProperty('SECRET');
  if (!secret || !d || String(d.secret || '') !== secret) {
    return answer_('forbidden');
  }
  if (!d.id || (d.type !== 'donation' && d.type !== 'lead')) {
    return answer_('error bad request');
  }
  var lock = LockService.getScriptLock();
  if (!lock.tryLock(20000)) {
    return answer_('error busy'); // the site tries again
  }
  try {
    var ss = SpreadsheetApp.openById(p.getProperty('SHEET_ID'));
    var now = Utilities.formatDate(new Date(), TZ, 'yyyy-MM-dd HH:mm');
    var mid = [d.name, d.phone, d.email, d.cause, d.amount];
    if (d.type === 'lead') {
      var leads = ss.getSheetByName('Leads');
      purge_(leads);
      save_(leads, String(d.id), now, mid.concat([d.status]));
    } else {
      save_(ss.getSheetByName('Donations'), String(d.id), now, mid.concat([d.method, d.status]));
    }
    return answer_('ok');
  } catch (x) {
    return answer_('error ' + x.message);
  } finally {
    lock.releaseLock();
  }
}

/** Updates the row of this id, or adds it. "First seen" and "Team note" are never overwritten. */
function save_(sh, id, now, fields) {
  var row = find_(sh, id);
  var values = [now].concat(fields).map(clean_);
  if (row) {
    sh.getRange(row, 3, 1, values.length).setValues([values]);
    return;
  }
  var r = sh.getLastRow() + 1;
  if (r > sh.getMaxRows()) {
    sh.insertRowsAfter(sh.getMaxRows(), 200);
  }
  var all = [clean_(id), now].concat(values, ['']);
  sh.getRange(r, 1, 1, all.length).setNumberFormat('@').setValues([all]);
}

function find_(sh, id) {
  var last = sh.getLastRow();
  if (last < 2) {
    return 0;
  }
  var ids = sh.getRange(2, 1, last - 1, 1).getDisplayValues();
  for (var i = 0; i < ids.length; i++) {
    if (ids[i][0] === id) {
      return i + 2;
    }
  }
  return 0;
}

/** Removes leads not updated for LEAD_DAYS days. */
function purge_(sh) {
  var last = sh.getLastRow();
  if (last < 2) {
    return;
  }
  var limit = Utilities.formatDate(new Date(Date.now() - LEAD_DAYS * 86400000), TZ, 'yyyy-MM-dd HH:mm');
  var seen = sh.getRange(2, 3, last - 1, 1).getDisplayValues();
  for (var i = seen.length - 1; i >= 0; i--) {
    if (seen[i][0] && seen[i][0] < limit) {
      sh.deleteRow(i + 2);
    }
  }
}
