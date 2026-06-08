<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Kartu Keluarga Digital</title>
<style>
  :root {
    --red: #CC0001;
    --red-light: #fff0f0;
    --red-mid: #f9c4c4;
    --navy: #1a2744;
    --navy-light: #eef1f8;
    --gray: #6b7280;
    --gray-light: #f4f5f7;
    --gray-border: #e2e4e8;
    --green: #16a34a;
    --green-bg: #f0fdf4;
    --yellow: #b45309;
    --yellow-bg: #fffbeb;
    --danger: #dc2626;
    --danger-bg: #fef2f2;
    --white: #ffffff;
    --text: #111827;
    --text-muted: #6b7280;
    --radius: 10px;
    --radius-sm: 6px;
    --shadow: 0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.04);
    --shadow-md: 0 4px 12px rgba(0,0,0,0.10);
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    background: #f0f2f5;
    color: var(--text);
    min-height: 100vh;
    padding: 24px 16px 48px;
  }

  .container { max-width: 960px; margin: 0 auto; }

  /* ── Header ── */
  .kk-header {
    background: var(--navy);
    border-radius: var(--radius);
    padding: 20px 28px;
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 20px;
    box-shadow: var(--shadow-md);
  }
  .logo-ring {
    width: 60px; height: 60px; border-radius: 50%;
    background: var(--red); border: 3px solid rgba(255,255,255,0.25);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }
  .logo-ring span { color: #fff; font-size: 13px; font-weight: 700; letter-spacing: 1px; }
  .header-text h1 { color: #fff; font-size: 22px; font-weight: 700; letter-spacing: -0.3px; }
  .header-text p { color: rgba(255,255,255,0.6); font-size: 13px; margin-top: 2px; }
  .no-kk-badge {
    margin-left: auto; background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2); border-radius: 8px;
    padding: 8px 16px; text-align: right;
  }
  .no-kk-badge .lbl { font-size: 11px; color: rgba(255,255,255,0.55); }
  .no-kk-badge .val { font-size: 15px; font-weight: 600; color: #fff; font-family: 'Courier New', monospace; letter-spacing: 1px; }

  /* ── Cards ── */
  .card {
    background: var(--white);
    border: 1px solid var(--gray-border);
    border-radius: var(--radius);
    padding: 20px 24px;
    margin-bottom: 16px;
    box-shadow: var(--shadow);
  }
  .card-title {
    font-size: 12px; font-weight: 600; text-transform: uppercase;
    letter-spacing: 0.06em; color: var(--text-muted);
    display: flex; align-items: center; gap: 7px;
    margin-bottom: 16px; padding-bottom: 12px;
    border-bottom: 1px solid var(--gray-border);
  }
  .card-title .icon {
    width: 28px; height: 28px; border-radius: 7px;
    background: var(--navy-light); display: flex;
    align-items: center; justify-content: center;
  }
  .card-title .icon svg { width: 15px; height: 15px; stroke: var(--navy); }

  /* ── Fields ── */
  .field-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; }
  .field-grid.cols2 { grid-template-columns: repeat(2, 1fr); }
  .field-grid.cols3 { grid-template-columns: repeat(3, 1fr); }
  .field-span2 { grid-column: span 2; }

  .field { display: flex; flex-direction: column; gap: 5px; }
  .field label { font-size: 12px; font-weight: 500; color: var(--text-muted); }
  .field input, .field select {
    border: 1.5px solid var(--gray-border);
    border-radius: var(--radius-sm);
    padding: 8px 11px;
    font-size: 13.5px;
    color: var(--text);
    background: var(--white);
    transition: border-color 0.15s, box-shadow 0.15s;
    height: 38px;
    width: 100%;
    font-family: inherit;
  }
  .field input:focus, .field select:focus {
    outline: none;
    border-color: var(--navy);
    box-shadow: 0 0 0 3px rgba(26,39,68,0.08);
  }
  .field input.err { border-color: var(--danger); }
  .field input.ok { border-color: var(--green); }
  .field-hint { font-size: 11px; color: var(--danger); margin-top: 3px; display: none; }
  .field-hint.show { display: block; }

  /* ── Table ── */
  .table-scroll { overflow-x: auto; margin-top: 4px; }
  table { width: 100%; border-collapse: collapse; font-size: 12.5px; min-width: 900px; }
  thead th {
    background: var(--gray-light); color: var(--text-muted);
    font-weight: 600; font-size: 11px; text-transform: uppercase;
    letter-spacing: 0.05em; padding: 9px 8px; text-align: left;
    border-bottom: 1.5px solid var(--gray-border);
    white-space: nowrap;
  }
  tbody tr { transition: background 0.1s; }
  tbody tr:hover { background: #fafbfc; }
  tbody td { padding: 6px 5px; border-bottom: 1px solid var(--gray-border); vertical-align: middle; }
  tbody tr:last-child td { border-bottom: none; }
  td input, td select {
    width: 100%; border: 1.5px solid var(--gray-border);
    border-radius: 5px; padding: 5px 7px;
    font-size: 12px; color: var(--text);
    background: var(--white); height: 30px;
    font-family: inherit; transition: border-color 0.15s;
  }
  td input:focus, td select:focus { outline: none; border-color: var(--navy); }
  td input.nik-input { font-family: 'Courier New', monospace; font-size: 12px; }
  td input.nik-ok { border-color: var(--green); background: var(--green-bg); }
  td input.nik-warn { border-color: #d97706; background: var(--yellow-bg); }
  td input.nik-err { border-color: var(--danger); background: var(--danger-bg); }
  .row-no { width: 30px; text-align: center; color: var(--text-muted); font-weight: 500; }

  /* ── Buttons ── */
  .btn-add {
    margin-top: 12px; padding: 8px 16px;
    border: 1.5px dashed var(--gray-border);
    border-radius: var(--radius-sm); background: transparent;
    color: var(--text-muted); font-size: 13px;
    cursor: pointer; display: inline-flex; align-items: center; gap: 7px;
    transition: all 0.15s; font-family: inherit;
  }
  .btn-add:hover { border-color: var(--navy); color: var(--navy); background: var(--navy-light); }
  .btn-del {
    background: none; border: none; color: var(--danger);
    cursor: pointer; padding: 4px 6px; border-radius: 5px;
    display: flex; align-items: center; justify-content: center;
    transition: background 0.15s;
  }
  .btn-del:hover { background: var(--danger-bg); }

  .actions { display: flex; gap: 10px; margin-top: 20px; }
  .btn-primary {
    flex: 1; padding: 11px 20px; background: var(--navy);
    color: #fff; border: none; border-radius: var(--radius-sm);
    font-size: 14px; font-weight: 600; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    transition: background 0.15s; font-family: inherit;
  }
  .btn-primary:hover { background: #243360; }
  .btn-secondary {
    padding: 11px 20px; background: var(--white);
    border: 1.5px solid var(--gray-border); border-radius: var(--radius-sm);
    font-size: 14px; font-weight: 500; cursor: pointer;
    display: flex; align-items: center; gap: 8px;
    color: var(--text); transition: all 0.15s; font-family: inherit;
  }
  .btn-secondary:hover { border-color: var(--navy); color: var(--navy); }
  .btn-red {
    padding: 11px 20px; background: var(--red);
    color: #fff; border: none; border-radius: var(--radius-sm);
    font-size: 14px; font-weight: 500; cursor: pointer;
    display: flex; align-items: center; gap: 8px;
    transition: background 0.15s; font-family: inherit;
  }
  .btn-red:hover { background: #a80001; }

  /* ── Validasi panel ── */
  .val-panel {
    background: var(--white); border: 1px solid var(--gray-border);
    border-radius: var(--radius); padding: 20px 24px;
    margin-bottom: 16px; box-shadow: var(--shadow); display: none;
  }
  .val-panel.show { display: block; }
  .val-title { font-size: 14px; font-weight: 600; color: var(--text); margin-bottom: 14px; display: flex; align-items: center; gap: 8px; }
  .val-summary { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; margin-bottom: 16px; }
  .val-box { border-radius: var(--radius-sm); padding: 12px 14px; }
  .val-box .lbl { font-size: 11px; color: var(--text-muted); }
  .val-box .num { font-size: 22px; font-weight: 700; margin-top: 3px; }
  .box-green { background: var(--green-bg); } .box-green .num { color: var(--green); }
  .box-yellow { background: var(--yellow-bg); } .box-yellow .num { color: var(--yellow); }
  .box-red { background: var(--danger-bg); } .box-red .num { color: var(--danger); }
  .val-item {
    display: flex; gap: 10px; align-items: flex-start;
    padding: 10px 0; border-bottom: 1px solid var(--gray-border);
  }
  .val-item:last-child { border-bottom: none; padding-bottom: 0; }
  .val-dot {
    width: 22px; height: 22px; border-radius: 50%; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; margin-top: 1px;
  }
  .dot-ok { background: var(--green-bg); color: var(--green); }
  .dot-warn { background: var(--yellow-bg); color: var(--yellow); }
  .dot-err { background: var(--danger-bg); color: var(--danger); }
  .val-body .title { font-size: 13px; font-weight: 600; color: var(--text); }
  .val-body .desc { font-size: 12px; color: var(--text-muted); margin-top: 2px; line-height: 1.5; }
  .val-body .fix { font-size: 12px; color: var(--yellow); margin-top: 4px; }

  /* ── Toast ── */
  #toast {
    position: fixed; bottom: 24px; right: 24px;
    background: var(--navy); color: #fff; padding: 12px 18px;
    border-radius: var(--radius-sm); font-size: 13px; font-weight: 500;
    opacity: 0; pointer-events: none; transition: opacity 0.3s;
    box-shadow: var(--shadow-md); z-index: 999;
  }
  #toast.show { opacity: 1; }

  /* ── Print ── */
  @media print {
    body { background: #fff; padding: 0; }
    .kk-header { background: var(--navy) !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .actions, .btn-add, .btn-del, .val-panel { display: none !important; }
    td input, td select, .field input, .field select {
      border: none; padding: 0; height: auto; font-size: 13px;
    }
  }

  @media (max-width: 600px) {
    .kk-header { flex-wrap: wrap; }
    .no-kk-badge { margin-left: 0; width: 100%; }
    .field-grid, .field-grid.cols2, .field-grid.cols3 { grid-template-columns: 1fr; }
    .field-span2 { grid-column: span 1; }
    .val-summary { grid-template-columns: 1fr; }
    .actions { flex-direction: column; }
  }
</style>
</head>
<body>
<div class="container">

  <!-- Header -->
  <div class="kk-header">
    <div class="logo-ring"><span>RI</span></div>
    <div class="header-text">
      <h1>Kartu Keluarga</h1>
      <p>Republik Indonesia &mdash; Administrasi Kependudukan</p>
    </div>
    <div class="no-kk-badge">
      <div class="lbl">Nomor KK</div>
      <div class="val" id="nokkDisplay">–</div>
    </div>
  </div>

  <!-- Identitas KK -->
  <div class="card">
    <div class="card-title">
      <div class="icon">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
      </div>
      Identitas Kartu Keluarga
    </div>
    <div class="field-grid cols3">
      <div class="field">
        <label>Nomor KK <span style="color:var(--danger)">*</span></label>
        <input type="text" id="noKK" maxlength="16" placeholder="16 digit" oninput="syncNoKK(this)" value="7324042909100001"/>
        <div class="field-hint" id="hintNoKK">Nomor KK harus 16 digit angka</div>
      </div>
      <div class="field">
        <label>Nama Kepala Keluarga <span style="color:var(--danger)">*</span></label>
        <input type="text" id="namaKepala" placeholder="Nama lengkap" value="ILARNIOON"/>
      </div>
      <div class="field">
        <label>Tanggal Pembuatan</label>
        <input type="date" id="tglDibuat" value="2013-01-01"/>
      </div>
    </div>
  </div>

  <!-- Alamat -->
  <div class="card">
    <div class="card-title">
      <div class="icon">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
      </div>
      Alamat
    </div>
    <div class="field-grid" style="grid-template-columns: 1fr 1fr 1fr;">
      <div class="field field-span2">
        <label>Alamat Lengkap</label>
        <input type="text" id="alamat" value="JL. DESA KOTA RAJA" placeholder="Nama jalan / blok / nomor"/>
      </div>
      <div class="field">
        <label>RT / RW</label>
        <input type="text" id="rtrw" value="002 / 001" placeholder="000 / 000"/>
      </div>
      <div class="field">
        <label>Desa / Kelurahan</label>
        <input type="text" id="kelurahan" value="PINANG INDAH"/>
      </div>
      <div class="field">
        <label>Kecamatan</label>
        <input type="text" id="kecamatan" value="PULAU LAUT TIMUR"/>
      </div>
      <div class="field">
        <label>Kabupaten / Kota</label>
        <input type="text" id="kabkota" value="KOTABARU"/>
      </div>
      <div class="field">
        <label>Provinsi</label>
        <input type="text" id="provinsi" value="KALIMANTAN SELATAN"/>
      </div>
      <div class="field">
        <label>Kode Pos</label>
        <input type="text" id="kodepos" value="72163" maxlength="5" placeholder="00000"/>
      </div>
    </div>
  </div>

  <!-- Tabel Anggota -->
  <div class="card">
    <div class="card-title">
      <div class="icon">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
      </div>
      Daftar Anggota Keluarga
    </div>
    <div class="table-scroll">
      <table id="anggotaTable">
        <thead>
          <tr>
            <th style="width:32px">No</th>
            <th style="width:148px">NIK</th>
            <th style="width:160px">Nama Lengkap</th>
            <th style="width:55px">L/P</th>
            <th style="width:120px">Tempat Lahir</th>
            <th style="width:110px">Tanggal Lahir</th>
            <th style="width:100px">Agama</th>
            <th style="width:130px">Pendidikan</th>
            <th style="width:120px">Pekerjaan</th>
            <th style="width:130px">Hubungan KK</th>
            <th style="width:110px">Status Kawin</th>
            <th style="width:34px"></th>
          </tr>
        </thead>
        <tbody id="anggotaBody"></tbody>
      </table>
    </div>
    <button class="btn-add" onclick="addRow()">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      Tambah Anggota
    </button>
  </div>

  <!-- Validasi panel -->
  <div class="val-panel" id="valPanel">
    <div class="val-title">
      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      Hasil Validasi
    </div>
    <div class="val-summary" id="valSummary"></div>
    <div id="valItems"></div>
  </div>

  <!-- Actions -->
  <div class="actions">
    <button class="btn-primary" onclick="validasiData()">
      <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      Validasi Data
    </button>
    <button class="btn-secondary" onclick="simpanData()">
      <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
      Simpan JSON
    </button>
    <button class="btn-red" onclick="window.print()">
      <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.056 48.056 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
      Cetak
    </button>
  </div>

</div>

<div id="toast"></div>

<script>
const AGAMA = ['Islam','Kristen Protestan','Kristen Katolik','Hindu','Buddha','Konghucu'];
const PENDIDIKAN = ['Tidak/Belum Sekolah','Belum Tamat SD','Tamat SD','SLTP','SLTA','Diploma I/II','Akademi/Diploma III','Diploma IV/Strata I','Strata II','Strata III'];
const PEKERJAAN = ['Belum/Tidak Bekerja','Mengurus Rumah Tangga','Pelajar/Mahasiswa','Pensiunan','Pegawai Negeri Sipil','TNI','POLRI','Perdagangan','Petani/Pekebun','Nelayan/Perikanan','Industri','Konstruksi','Transportasi','Karyawan Swasta','Wiraswasta','Lainnya'];
const HUBUNGAN = ['Kepala Keluarga','Suami','Istri','Anak','Menantu','Cucu','Orang Tua','Mertua','Famili Lain','Pembantu','Lainnya'];
const STATUS_KAWIN = ['Belum Kawin','Kawin','Cerai Hidup','Cerai Mati'];

const DEFAULT_DATA = [
  {nik:'7324042901800001',nama:'ILARNIOON',jk:'L',tptLahir:'PINANG INDAH',tglLahir:'1980-01-29',agama:'Islam',pendidikan:'Strata I',pekerjaan:'Wiraswasta',hub:'Kepala Keluarga',kawin:'Kawin'},
  {nik:'7324044502840001',nama:'CHAVY INDAH',jk:'P',tptLahir:'KOTABARU',tglLahir:'1984-05-05',agama:'Islam',pendidikan:'SLTA',pekerjaan:'Mengurus Rumah Tangga',hub:'Istri',kawin:'Kawin'},
  {nik:'7324042407070001',nama:'BILAL',jk:'L',tptLahir:'KOTABARU',tglLahir:'2007-07-24',agama:'Islam',pendidikan:'SLTP',pekerjaan:'Pelajar/Mahasiswa',hub:'Anak',kawin:'Belum Kawin'},
  {nik:'7324047110090001',nama:'SERLY',jk:'P',tptLahir:'KOTABARU',tglLahir:'2009-10-31',agama:'Islam',pendidikan:'Belum Tamat SD',pekerjaan:'Pelajar/Mahasiswa',hub:'Anak',kawin:'Belum Kawin'},
];

function sel(list, val) {
  return list.map(o => `<option${o===val?' selected':''}>${o}</option>`).join('');
}

function addRow(d = {}) {
  const tbody = document.getElementById('anggotaBody');
  const n = tbody.rows.length + 1;
  const isFirst = n === 1 && !d.hub;
  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td class="row-no">${n}</td>
    <td><input class="nik-input" type="text" value="${d.nik||''}" maxlength="16" placeholder="16 digit NIK" oninput="checkNIK(this)"/></td>
    <td><input type="text" value="${d.nama||''}" placeholder="Nama lengkap"/></td>
    <td><select>${sel(['L','P'], d.jk||'L')}</select></td>
    <td><input type="text" value="${d.tptLahir||''}" placeholder="Kota"/></td>
    <td><input type="date" value="${d.tglLahir||''}"/></td>
    <td><select>${sel(AGAMA, d.agama||'Islam')}</select></td>
    <td><select>${sel(PENDIDIKAN, d.pendidikan||'SLTA')}</select></td>
    <td><select>${sel(PEKERJAAN, d.pekerjaan||'Belum/Tidak Bekerja')}</select></td>
    <td><select>${sel(HUBUNGAN, d.hub||(isFirst?'Kepala Keluarga':'Anak'))}</select></td>
    <td><select>${sel(STATUS_KAWIN, d.kawin||'Belum Kawin')}</select></td>
    <td><button class="btn-del" onclick="hapusBaris(this)" title="Hapus">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button></td>
  `;
  tbody.appendChild(tr);
  const nikEl = tr.querySelector('.nik-input');
  if (d.nik) checkNIK(nikEl);
}

function hapusBaris(btn) {
  btn.closest('tr').remove();
  renumber();
}

function renumber() {
  document.querySelectorAll('#anggotaBody tr').forEach((tr, i) => {
    tr.querySelector('.row-no').textContent = i + 1;
  });
}

function syncNoKK(el) {
  const v = el.value.replace(/\D/g,'');
  el.value = v;
  document.getElementById('nokkDisplay').textContent = v || '–';
  const hint = document.getElementById('hintNoKK');
  if (v.length === 16) { el.classList.add('ok'); el.classList.remove('err'); hint.classList.remove('show'); }
  else if (v.length > 0) { el.classList.add('err'); el.classList.remove('ok'); hint.classList.add('show'); }
  else { el.classList.remove('ok','err'); hint.classList.remove('show'); }
}

function checkNIK(el) {
  const v = el.value.replace(/\D/g,'');
  el.value = v;
  el.classList.remove('nik-ok','nik-warn','nik-err');
  if (v.length === 0) return;
  if (v.length !== 16) { el.classList.add('nik-err'); return; }
  // Cek kode wilayah sesuai KK
  const kkKode = document.getElementById('noKK').value.substring(0,6);
  if (v.substring(0,6) !== kkKode && kkKode.length === 6) {
    el.classList.add('nik-warn'); return;
  }
  el.classList.add('nik-ok');
}

function getAnggota() {
  return Array.from(document.querySelectorAll('#anggotaBody tr')).map(tr => {
    const inputs = tr.querySelectorAll('input, select');
    return {
      nik: inputs[0].value, nama: inputs[1].value, jk: inputs[2].value,
      tptLahir: inputs[3].value, tglLahir: inputs[4].value,
      agama: inputs[5].value, pendidikan: inputs[6].value,
      pekerjaan: inputs[7].value, hub: inputs[8].value, kawin: inputs[9].value
    };
  });
}

function validasiNIK(nik, jk, tglLahir) {
  const issues = [];
  if (nik.length !== 16) { issues.push('Panjang NIK harus 16 digit'); return issues; }
  // Decode tanggal dari NIK (digit 7-12)
  const ddRaw = parseInt(nik.substring(6,8));
  const mm = parseInt(nik.substring(8,10));
  const yy = parseInt(nik.substring(10,12));
  const isPerempuan = ddRaw > 40;
  const dd = isPerempuan ? ddRaw - 40 : ddRaw;
  if (jk === 'P' && !isPerempuan) issues.push('Perempuan: dd NIK harus dd+40');
  if (jk === 'L' && isPerempuan) issues.push('Laki-laki: dd NIK tidak boleh >40');
  if (dd < 1 || dd > 31) issues.push('Tanggal pada NIK tidak valid');
  if (mm < 1 || mm > 12) issues.push('Bulan pada NIK tidak valid');
  if (tglLahir) {
    const parts = tglLahir.split('-');
    const tYear = parseInt(parts[0]); const tMonth = parseInt(parts[1]); const tDay = parseInt(parts[2]);
    const nikYear = yy <= 25 ? 2000+yy : 1900+yy;
    if (tDay !== dd) issues.push(`Hari lahir (${tDay}) tidak cocok dengan NIK (${dd})`);
    if (tMonth !== mm) issues.push(`Bulan lahir (${tMonth}) tidak cocok dengan NIK (${mm})`);
    if (tYear !== nikYear) issues.push(`Tahun lahir (${tYear}) tidak cocok dengan NIK (${nikYear})`);
  }
  return issues;
}

function validasiData() {
  const panel = document.getElementById('valPanel');
  const sumEl = document.getElementById('valSummary');
  const itemsEl = document.getElementById('valItems');
  panel.classList.add('show');
  panel.scrollIntoView({behavior:'smooth', block:'nearest'});

  const items = [];
  let ok = 0, warn = 0, err = 0;

  // Validasi No KK
  const noKK = document.getElementById('noKK').value;
  if (noKK.length !== 16) {
    items.push({type:'err', title:'Nomor KK tidak valid', desc:`Panjang: ${noKK.length} digit. Harus tepat 16 digit.`, fix:`Koreksi: pastikan nomor KK 16 digit.`});
    err++;
  } else {
    items.push({type:'ok', title:'Nomor KK valid (16 digit)', desc:`Kode wilayah: ${noKK.substring(0,2)} (Provinsi) — ${noKK.substring(0,4)} (Kabupaten)`});
    ok++;
  }

  // Nama kepala keluarga
  const namaKepala = document.getElementById('namaKepala').value.trim();
  if (!namaKepala) {
    items.push({type:'err', title:'Nama kepala keluarga kosong', desc:'Wajib diisi.'}); err++;
  } else { ok++; }

  const anggota = getAnggota();

  // Cek ada kepala keluarga
  const kepala = anggota.filter(a => a.hub === 'Kepala Keluarga');
  if (kepala.length === 0) {
    items.push({type:'err', title:'Tidak ada Kepala Keluarga', desc:'Minimal satu anggota harus berhubungan sebagai Kepala Keluarga.'}); err++;
  } else if (kepala.length > 1) {
    items.push({type:'err', title:'Kepala Keluarga lebih dari satu', desc:'Hanya boleh ada satu Kepala Keluarga per KK.'}); err++;
  } else {
    items.push({type:'ok', title:'Kepala Keluarga terdaftar', desc:`${kepala[0].nama} tercatat sebagai Kepala Keluarga.`}); ok++;
  }

  // Validasi NIK setiap anggota
  anggota.forEach((a, i) => {
    if (!a.nik) {
      items.push({type:'err', title:`Anggota ${i+1} (${a.nama||'?'}): NIK kosong`, desc:'NIK wajib diisi.'}); err++;
      return;
    }
    const nikIssues = validasiNIK(a.nik, a.jk, a.tglLahir);
    const kkPref = noKK.substring(0,6);
    if (noKK.length===16 && a.nik.substring(0,6) !== kkPref) {
      nikIssues.push(`Kode wilayah NIK (${a.nik.substring(0,6)}) tidak cocok dengan kode KK (${kkPref})`);
    }
    if (nikIssues.length === 0) {
      items.push({type:'ok', title:`NIK ${a.nama||'Anggota '+(i+1)} valid`, desc:`${a.nik} — format dan tanggal lahir sesuai.`}); ok++;
    } else if (nikIssues.length <= 2) {
      items.push({type:'warn', title:`NIK ${a.nama||'Anggota '+(i+1)}: perlu dicek`, desc:nikIssues.join('. '), fix:'Cocokan dengan KTP fisik.'}); warn++;
    } else {
      items.push({type:'err', title:`NIK ${a.nama||'Anggota '+(i+1)}: tidak valid`, desc:nikIssues.join('. ')}); err++;
    }
  });

  // Cek duplikat NIK
  const niks = anggota.map(a=>a.nik).filter(Boolean);
  const dupNik = niks.filter((n,i)=>niks.indexOf(n)!==i);
  if (dupNik.length > 0) {
    items.push({type:'err', title:'NIK duplikat ditemukan', desc:`NIK ${dupNik.join(', ')} muncul lebih dari sekali.`}); err++;
  } else if (niks.length > 0) {
    items.push({type:'ok', title:'Tidak ada NIK duplikat', desc:'Semua NIK anggota unik.'}); ok++;
  }

  // Render
  sumEl.innerHTML = `
    <div class="val-box box-green"><div class="lbl">Valid</div><div class="num">${ok}</div></div>
    <div class="val-box box-yellow"><div class="lbl">Perlu dicek</div><div class="num">${warn}</div></div>
    <div class="val-box box-red"><div class="lbl">Error</div><div class="num">${err}</div></div>
  `;

  const icons = {
    ok: `<svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>`,
    warn: `<svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>`,
    err: `<svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>`
  };

  itemsEl.innerHTML = items.map(it => `
    <div class="val-item">
      <div class="val-dot dot-${it.type}">${icons[it.type]}</div>
      <div class="val-body">
        <div class="title">${it.title}</div>
        ${it.desc ? `<div class="desc">${it.desc}</div>`:''}
        ${it.fix ? `<div class="fix">&#9658; ${it.fix}</div>`:''}
      </div>
    </div>
  `).join('');

  showToast(err===0 && warn===0 ? 'Semua data valid!' : `Ditemukan ${err} error, ${warn} peringatan.`);
}

function simpanData() {
  const data = {
    noKK: document.getElementById('noKK').value,
    namaKepala: document.getElementById('namaKepala').value,
    tglDibuat: document.getElementById('tglDibuat').value,
    alamat: {
      jalan: document.getElementById('alamat').value,
      rtrw: document.getElementById('rtrw').value,
      kelurahan: document.getElementById('kelurahan').value,
      kecamatan: document.getElementById('kecamatan').value,
      kabkota: document.getElementById('kabkota').value,
      provinsi: document.getElementById('provinsi').value,
      kodepos: document.getElementById('kodepos').value,
    },
    anggota: getAnggota()
  };
  const blob = new Blob([JSON.stringify(data, null, 2)], {type:'application/json'});
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = `KK_${data.noKK||'data'}.json`;
  a.click();
  showToast('Data disimpan sebagai JSON!');
}

function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg; t.classList.add('show');
  setTimeout(()=>t.classList.remove('show'), 3000);
}

// Init
document.getElementById('noKK').dispatchEvent(new Event('input'));
syncNoKK(document.getElementById('noKK'));
DEFAULT_DATA.forEach(d => addRow(d));
</script>
</body>
</html>
