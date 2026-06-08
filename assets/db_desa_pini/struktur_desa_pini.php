<?php
// ============================================================
//  Data Struktur Organisasi Desa Pini
// ============================================================

$kades = [
    "nama"    => "Riko Mirin, S.T.",
    "jabatan" => "Kepala Desa Pini",
    "nip"     => "19850312 201001 1 002"
];

$sekdes = [
    "nama"    => "Jhon Gualbertus Yeimo S.T",
    "jabatan" => "Sekretaris Desa",
    "nip"     => "19900524 201503 2 001"
];

// Staf / anggota level bawah
$staf = [
    [
        "nama"    => "Anike Ria Kafiar",
        "jabatan" => "Bendahara Desa",
        "nip"     => "19900524 201503 3 001"
    ],
    [
        "nama"    => "Maling Magayang",
        "jabatan" => "Abarat I Desa",
        "nip"     => "19900524 201503 3 001"
    ],
    [
        "nama"    => "Neles Tabla",
        "jabatan" => "Kaut Pembangunan",
        "nip"     => "19900524 201503 3 001"
    ],
    [
        "nama"    => "Lameks Yalak",
        "jabatan" => "Ketua LMD",
        "nip"     => "19900524 201503 3 001"
    ],
    [
        "nama"    => "Hans Tibul",
        "jabatan" => "Ketua Humas",
        "nip"     => "19900524 201503 3 002"
    ],
    [
        "nama"    => "Elkon",
        "jabatan" => "Hansip",
        "nip"     => "19900524 201503 3 002"
    ],
    [
        "nama"    => "Elkon",
        "jabatan" => "Seksi Perlengkapan",
        "nip"     => "19900524 201503 3 002"
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ── Dasar ── */
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        /* ── Kertas / halaman ── */
        .page {
            max-width: 900px;
            margin: 36px auto;
            padding: 36px 40px 48px;
            border-radius: 10px;
            box-shadow: 0 4px 24px rgba(22, 24, 11, 0);
        }

        /* ── Header ── */
        .header-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            padding-bottom: 16px;
            border-bottom: 3px double #1a4f8a;
            margin-bottom: 28px;
        }
        .logo-placeholder {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #e8f0fb;
            border: 2px solid #1a4f8a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            color: #1a4f8a;
            text-align: center;
            line-height: 1.3;
            flex-shrink: 0;
        }
        .header-text { text-align: center; }
        .header-text h1 {
            font-size: 17px;
            font-weight: 800;
            color: #1a3a5c;
            text-transform: uppercase;
            letter-spacing: .8px;
            margin: 0;
        }
        .header-text h2 {
            font-size: 14px;
            font-weight: 600;
            color: #2c5f8a;
            text-transform: uppercase;
            margin: 4px 0 0;
        }
        .header-text h3 {
            font-size: 13px;
            font-weight: 400;
            color: #6c757d;
            margin: 3px 0 0;
        }
        .title-bagan {
            text-align: center;
            font-size: 15px;
            font-weight: 800;
            color: #1a3a5c;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 32px;
        }

        /* ── Node / Kotak ── */
        .node {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            background: #fff;
            border: 1.5px solid #adb5bd;
            border-radius: 8px;
            padding: 12px 16px;
            min-width: 160px;
            text-align: center;
        }
        .node .badge-jabatan {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 4px 10px;
            border-radius: 20px;
            margin-bottom: 8px;
        }
        .node h5 {
            font-size: 13px;
            font-weight: 700;
            color: #212529;
            margin: 0 0 4px;
            line-height: 1.3;
        }
        .node small {
            font-size: 10px;
            color: #6c757d;
            line-height: 1.4;
        }

        /* warna per level */
        .node-kades  { border-color: #628ec0; border-width: 2px; }
        .node-kades  .badge-jabatan { background:#dbeafe; color:#1a4f8a; }
        .node-sekdes { border-color: #0f6e56; border-width: 2px; }
        .node-sekdes .badge-jabatan { background:#d1fae5; color:#0f6e56; }
        .node-staf   { border-color: #3c6f9b; }
        .node-staf   .badge-jabatan { background:#f1f3f5; color:#495057; }

        /* ── Garis penghubung ── */
        .v-line {
            width: 2px;
            height: 28px;
            background: #4f6893;
            margin: 0 auto;
        }
        /* Garis horizontal di atas staf */
        .h-bar {
            height: 2px;
            background: #9cafa3;
            width: 90%;
            max-width: 900px;
            margin: 0 auto;
        }

        /* ── Baris staf ── */
        .staf-row {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .staf-col {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .staf-col .v-line { height: 22px; }

        /* ── Footer ── */
        .footer-bagan {
            text-align: center;
            margin-top: 36px;
            padding-top: 14px;
            border-top: 1px solid #3b74ad;
            font-size: 11px;
            color: #1a538d;
            letter-spacing: .5px;
        }

        /* ── Print ── */
        @media print {
            body { background: #9b5252; }
            .page { box-shadow: none; margin: 0; padding: 20px; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

<div class="page">

    <!-- TOMBOL CETAK -->
    <div class="text-end mb-3">
        <button class="btn btn-sm btn-outline-secondary btn-print" onclick="window.print()">
            Cetak / Simpan PDF
        </button>
    </div>

    <!-- HEADER -->
    <div class="header-wrapper">
        <div class="logo-placeholder"><br>KAB</div>
        <div class="header-text">
            <h1>Pemerintah Kabupaten Yahukimo</h1>
            <h2>Distrik Ubahak  Desa Pini</h2>
            <h3>Provinsi Papua Pegunungan</h3>
            <h3>Alamat:Jln.Sirpus Raya block//main@gmail.com</h3>
        </div>
        <div class="image1.png logo-placeholder">LOGO<br>DESA</div>
    </div>

    <div class="title-bagan">Struktur Pemerintah Desa Pini</div>

    <!-- ═══════════════════════════════════════
         POHON ORGANISASI
    ═══════════════════════════════════════ -->
    <div class="d-flex flex-column align-items-center">

        <!-- Level 1 : Kepala Desa -->
        <div class="node node-kades">
            <span class="badge-jabatan"><?= $kades['jabatan'] ?></span>
            <h5><?= $kades['nama'] ?></h5>
            <small>NIP: <?= $kades['nip'] ?></small>
        </div>

        <div class="v-line"></div>

        <!-- Level 2 : Sekretaris Desa -->
        <div class="node node-sekdes">
            <span class="badge-jabatan"><?= $sekdes['jabatan'] ?></span>
            <h5><?= $sekdes['nama'] ?></h5>
            <small>NIP: <?= $sekdes['nip'] ?></small>
        </div>

        <!-- Garis T ke staf -->
        <div class="v-line"></div>
        <div class="h-bar"></div>

        <!-- Level 3 : Staf -->
        <div class="staf-row mt-0">
            <?php foreach ($staf as $s): ?>
            <div class="staf-col">
                <div class="v-line"></div>
                <div class="node node-staf">
                    <span class="badge-jabatan"><?= $s['jabatan'] ?></span>
                    <h5><?= $s['nama'] ?></h5>
                    <small>NIP: <?= $s['nip'] ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
    <!-- ═══════════════════════════════════════ -->

    <div class="footer-bagan">
        Ditetapkan di Desa Pini, Distrik Ubahak, Kabupaten Yahukimo Tahun 2026
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>