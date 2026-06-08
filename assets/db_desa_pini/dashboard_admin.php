<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login_admin.php");
    exit;
}

include 'koneksi.php';

$totalWarga = 0;
$laki = 0;
$perempuan = 0;

$resultTotal = mysqli_query($conn, "SELECT COUNT(*) AS total FROM warga");
if ($resultTotal) {
    $rowTotal = mysqli_fetch_assoc($resultTotal);
    $totalWarga = $rowTotal['total'];
}

$resultLaki = mysqli_query($conn, "SELECT COUNT(*) AS total FROM warga WHERE jenis_kelamin='Laki-laki'");
if ($resultLaki) {
    $rowLaki = mysqli_fetch_assoc($resultLaki);
    $laki = $rowLaki['total'];
}

$resultPerempuan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM warga WHERE jenis_kelamin='Perempuan'");
if ($resultPerempuan) {
    $rowPerempuan = mysqli_fetch_assoc($resultPerempuan);
    $perempuan = $rowPerempuan['total'];
}

$recentWarga = mysqli_query($conn, "SELECT nik, nama, jenis_kelamin, alamat, rt, rw FROM warga ORDER BY id_warga DESC LIMIT 5");

$persentaseLaki = $totalWarga > 0 ? round(($laki / $totalWarga) * 100, 1) : 0;
$persentasePerempuan = $totalWarga > 0 ? round(($perempuan / $totalWarga) * 100, 1) : 0;
$hariIni = date('d M Y');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Sistem Informasi Desa Pini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg: #eef3ff;
            --bg-soft: #f8fbff;
            --primary: #4f46e5;
            --primary-2: #8b5cf6;
            --success: #10b981;
            --danger: #f43f5e;
            --info: #06b6d4;
            --text: #0f172a;
            --muted: #475569;
            --border: rgba(148, 163, 184, 0.18);
            --panel: rgba(255, 255, 255, 0.98);
            --shadow: 0 24px 60px rgba(15, 23, 42, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(79, 70, 229, 0.14), transparent 20%),
                        radial-gradient(circle at bottom right, rgba(14, 165, 233, 0.12), transparent 18%),
                        linear-gradient(180deg, #eef3ff 0%, #f8fafc 52%, #ffffff 100%);
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,0.5) 1px, transparent 1px);
            background-size: 48px 48px;
            opacity: 0.12;
            pointer-events: none;
        }

        a {
            text-decoration: none;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            padding: 30px 20px;
            position: sticky;
            top: 0;
            height: 100vh;
            background: linear-gradient(180deg, #1f2937 0%, #3b82f6 44%, #7c3aed 100%);
            color: #f8fafc;
            box-shadow: inset -1px 0 0 rgba(255, 255, 255, 0.08);
            overflow-y: auto;
        }

        .sidebar::-webkit-scrollbar {
            width: 8px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.18);
            border-radius: 999px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 8px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            margin-bottom: 20px;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            padding: 6px;
            background: rgba(255, 255, 255, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand h3 {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .brand p {
            margin: 4px 0 0;
            font-size: 0.83rem;
            color: rgba(255, 255, 255, 0.78);
        }

        .nav-stack {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            color: rgba(255, 255, 255, 0.88);
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            transform: translateX(2px);
        }

        .nav-link i {
            width: 18px;
            text-align: center;
            font-size: 1.05rem;
        }

        .nav-divider {
            margin: 18px 8px;
            border: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }

        .main-content {
            flex: 1;
            padding: 28px 30px 34px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .topbar h1 {
            font-size: 1.55rem;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.04em;
        }

        .topbar p {
            color: var(--muted);
            margin: 6px 0 0;
            font-size: 0.98rem;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(148, 163, 184, 0.22);
            padding: 10px 14px;
            border-radius: 999px;
            color: var(--text);
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        }

        .pill i {
            font-size: 1rem;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            color: #fff;
            font-weight: 700;
            box-shadow: 0 20px 35px rgba(79, 70, 229, 0.24);
        }

        .hero-panel {
            position: relative;
            overflow: hidden;
            border-radius: 32px;
            padding: 34px;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.96) 0%, rgba(99, 102, 241, 0.93) 46%, rgba(59, 130, 246, 0.96) 100%);
            color: #fff;
            box-shadow: 0 28px 80px rgba(79, 70, 229, 0.16);
            margin-bottom: 26px;
        }

        .hero-panel::before,
        .hero-panel::after {
            content: '';
            position: absolute;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
        }

        .hero-panel::before {
            width: 260px;
            height: 260px;
            top: -90px;
            right: -50px;
        }

        .hero-panel::after {
            width: 160px;
            height: 160px;
            bottom: -60px;
            left: -40px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.3fr 0.9fr;
            gap: 20px;
            align-items: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 7px 12px;
            background: rgba(255, 255, 255, 0.16);
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 14px;
        }

        .hero-panel h2 {
            margin: 0;
            font-size: 1.9rem;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .hero-panel p {
            margin: 12px 0 0;
            color: rgba(255, 255, 255, 0.88);
            max-width: 640px;
            line-height: 1.7;
        }

        .hero-stats {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .mini-stat {
            min-width: 108px;
            padding: 12px 14px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(6px);
        }

        .mini-stat span {
            display: block;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.86);
            margin-bottom: 6px;
        }

        .mini-stat strong {
            font-size: 1.1rem;
        }

        .hero-side {
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: stretch;
        }

        .hero-side-card {
            background: rgba(15, 23, 42, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            padding: 16px 18px;
            backdrop-filter: blur(8px);
        }

        .hero-side-card small {
            display: block;
            color: rgba(255, 255, 255, 0.76);
            margin-bottom: 8px;
        }

        .hero-side-card strong {
            font-size: 1.15rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .metric-card {
            background: #ffffff;
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }

        .metric-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 28px 56px rgba(15, 23, 42, 0.12);
        }

        .metric-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }

        .metric-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: #fff;
        }

        .metric-icon.primary { background: linear-gradient(135deg, var(--primary), #6366f1); }
        .metric-icon.success { background: linear-gradient(135deg, var(--success), #34d399); }
        .metric-icon.danger { background: linear-gradient(135deg, var(--danger), #fb7185); }
        .metric-icon.info { background: linear-gradient(135deg, var(--info), #38bdf8); }

        .metric-label {
            font-size: 0.88rem;
            color: var(--muted);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .metric-value {
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .metric-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 14px;
            font-size: 0.88rem;
            color: var(--muted);
        }

        .metric-meta strong {
            color: var(--text);
        }

        .metric-progress {
            margin-top: 12px;
            height: 8px;
            border-radius: 999px;
            background: rgba(226, 232, 240, 0.9);
            overflow: hidden;
        }

        .metric-progress > span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--primary), var(--primary-2));
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 18px;
            margin-bottom: 20px;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            padding: 22px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 18px;
        }

        .panel-header h3 {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .panel-subtitle {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 0.92rem;
        }

        .legend-row {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            justify-content: flex-end;
            font-size: 0.9rem;
            color: var(--muted);
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-weight: 600;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
        }

        .legend-dot.male { background: var(--success); }
        .legend-dot.female { background: var(--danger); }

        .chart-wrap {
            position: relative;
            min-height: 300px;
        }

        .action-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .action-item {
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 20px;
            padding: 18px 20px;
            transition: transform 0.18s ease, border-color 0.18s ease, background 0.18s ease;
            background: #f8fafc;
        }

        .action-item:hover {
            transform: translateY(-1px);
            border-color: rgba(79, 70, 229, 0.28);
            background: #eef2ff;
        }

        .action-item a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            color: var(--text);
        }

        .action-item small {
            display: block;
            color: var(--muted);
            margin-top: 4px;
        }

        .action-item i {
            color: var(--primary);
            font-size: 1.1rem;
        }

        .table-panel {
            overflow: hidden;
        }

        .table-responsive {
            border-radius: 22px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid rgba(148, 163, 184, 0.18);
        }

        .modern-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.94rem;
        }

        .modern-table thead th {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.98), rgba(99, 102, 241, 0.95));
            color: #fff;
            text-align: left;
            padding: 16px 18px;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .modern-table tbody td {
            padding: 15px 18px;
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            vertical-align: middle;
        }

        .modern-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .modern-table tbody tr:hover {
            background: rgba(79, 70, 229, 0.04);
        }

        .tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .tag.male {
            background: rgba(16, 185, 129, 0.12);
            color: #047857;
        }

        .tag.female {
            background: rgba(244, 63, 94, 0.12);
            color: #be123c;
        }

        .empty-state {
            padding: 36px 20px;
            text-align: center;
            color: var(--muted);
        }

        .empty-state i {
            display: block;
            font-size: 2.1rem;
            margin-bottom: 12px;
            color: rgba(79, 70, 229, 0.24);
        }

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 900px) {
            .app-shell {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                padding: 20px 16px 28px;
            }

            .hero-content {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 640px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .hero-panel {
                padding: 22px;
            }

            .hero-panel h2 {
                font-size: 1.45rem;
            }

            .panel,
            .metric-card {
                padding: 18px;
            }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">
                <img src="assets/image1.png" alt="Logo Desa Pini">
            </div>
            <div>
                <h3>Desa Pini</h3>
                <p>Panel Admin</p>
            </div>
        </div>

        <nav class="nav-stack">
            <a href="dashboard_admin.php" class="nav-link active">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="data_warga.php" class="nav-link">
                <i class="bi bi-people-fill"></i>
                <span>Data Warga</span>
            </a>
            <a href="tambah_warga.php" class="nav-link">
                <i class="bi bi-person-plus-fill"></i>
                <span>Tambah Warga</span>
            </a>
            <a href="kepala_keluarga.php" class="nav-link">
                <i class="bi bi-shield-lock"></i>
                <span>Kepala Keluarga</span>
            </a>
            <a href="grafik.php" class="nav-link">
                <i class="bi bi-bar-chart-fill"></i>
                <span>Grafik</span>
            </a>
            <a href="struktur_desa_pini.php" class="nav-link">
                <i class="bi bi-diagram-3"></i>
                <span>Struktur Desa</span>
            </a>
            <a href="output_data.php" class="nav-link">
                <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                <span>Output Data</span>
                <a href="logout.php" class="nav-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
            </a>
        </nav>
        </nav>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Ringkasan data warga Desa Pini dengan tampilan modern dan mudah dipantau.</p>
            </div>
            <div class="topbar-actions">
                <div class="pill"><i class="bi bi-calendar3"></i> <?= $hariIni; ?></div>
                <div class="pill"><i class="bi bi-circle-fill" style="color:#10b981;"></i> Sistem aktif</div>
                <a href="output_data.php" class="primary-btn">
                    <i class="bi bi-download"></i>
                    Eksport Data
                </a>
            </div>
        </div>

        <section class="hero-panel">
            <div class="hero-content">
                <div>
                    <div class="hero-badge"><i class="bi bi-shield-check"></i> Admin terverifikasi</div>
                    <h2>Selamat datang di pusat kendali Desa Pini</h2>
                    <p>Kelola data penduduk, pantau komposisi warga, dan akses informasi terbaru dengan antarmuka yang lebih bersih, ringan, dan informatif.</p>
                    <div class="hero-stats">
                        <div class="mini-stat">
                            <span>Total warga</span>
                            <strong><?= $totalWarga; ?></strong>
                        </div>
                        <div class="mini-stat">
                            <span>Laki-laki</span>
                            <strong><?= $laki; ?></strong>
                        </div>
                        <div class="mini-stat">
                            <span>Perempuan</span>
                            <strong><?= $perempuan; ?></strong>
                        </div>
                    </div>
                </div>

                <div class="hero-side">
                    <div class="hero-side-card">
                        <small>Komposisi gender</small>
                        <strong><?= $persentaseLaki; ?>% laki-laki</strong>
                        <div class="metric-progress" style="margin-top:12px; height: 10px;">
                            <span style="width: <?= $persentaseLaki; ?>%; background: linear-gradient(90deg, #34d399, #10b981);"></span>
                        </div>
                    </div>
                    <div class="hero-side-card">
                        <small>Status data terbaru</small>
                        <strong><?= mysqli_num_rows($recentWarga) > 0 ? 'Tersedia' : 'Belum ada'; ?></strong>
                        <p style="margin:10px 0 0; color: rgba(255,255,255,0.86);">Data registrasi terbaru dapat langsung dilihat di tabel bawah.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="stats-grid">
            <div class="metric-card">
                <div class="metric-top">
                    <div>
                        <div class="metric-label">Total Warga</div>
                        <div class="metric-value"><?= $totalWarga; ?></div>
                    </div>
                    <div class="metric-icon primary"><i class="bi bi-people"></i></div>
                </div>
                <div class="metric-meta">
                    <span>Pengguna terdaftar</span>
                    <strong>100%</strong>
                </div>
                <div class="metric-progress"><span style="width: 100%;"></span></div>
            </div>

            <div class="metric-card">
                <div class="metric-top">
                    <div>
                        <div class="metric-label">Laki-laki</div>
                        <div class="metric-value"><?= $laki; ?></div>
                    </div>
                    <div class="metric-icon success"><i class="bi bi-person-fill"></i></div>
                </div>
                <div class="metric-meta">
                    <span>Persentase</span>
                    <strong><?= $persentaseLaki; ?>%</strong>
                </div>
                <div class="metric-progress"><span style="width: <?= $persentaseLaki; ?>%; background: linear-gradient(90deg, #10b981, #34d399);"></span></div>
            </div>

            <div class="metric-card">
                <div class="metric-top">
                    <div>
                        <div class="metric-label">Perempuan</div>
                        <div class="metric-value"><?= $perempuan; ?></div>
                    </div>
                    <div class="metric-icon danger"><i class="bi bi-person-heart"></i></div>
                </div>
                <div class="metric-meta">
                    <span>Persentase</span>
                    <strong><?= $persentasePerempuan; ?>%</strong>
                </div>
                <div class="metric-progress"><span style="width: <?= $persentasePerempuan; ?>%; background: linear-gradient(90deg, #f43f5e, #fb7185);"></span></div>
            </div>

            <div class="metric-card">
                <div class="metric-top">
                    <div>
                        <div class="metric-label">Data terbaru</div>
                        <div class="metric-value"><?= mysqli_num_rows($recentWarga); ?></div>
                    </div>
                    <div class="metric-icon info"><i class="bi bi-clock-history"></i></div>
                </div>
                <div class="metric-meta">
                    <span>Warga terdaftar</span>
                    <strong>5 terakhir</strong>
                </div>
                <div class="metric-progress"><span style="width: 65%; background: linear-gradient(90deg, #06b6d4, #38bdf8);"></span></div>
            </div>
        </section>

        <section class="dashboard-grid">
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Grafik komposisi warga</h3>
                        <p class="panel-subtitle">Ringkasan jumlah laki-laki dan perempuan secara visual.</p>
                    </div>
                    <div class="legend-row">
                        <span class="legend-item"><span class="legend-dot male"></span> Laki-laki</span>
                        <span class="legend-item"><span class="legend-dot female"></span> Perempuan</span>
                    </div>
                </div>
                <div class="chart-wrap">
                    <canvas id="wargaChart"></canvas>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Akses cepat</h3>
                        <p class="panel-subtitle">Navigasi langsung ke fitur utama dashboard.</p>
                    </div>
                </div>

                <div class="action-list">
                    <div class="action-item">
                        <a href="data_warga.php">
                            <div>
                                <strong>Data Warga</strong>
                                <small>Lihat daftar dan informasi lengkap penduduk.</small>
                            </div>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="action-item">
                        <a href="tambah_warga.php">
                            <div>
                                <strong>Tambah Warga</strong>
                                <small>Tambah data warga baru secara cepat.</small>
                            </div>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="action-item">
                        <a href="grafik.php">
                            <div>
                                <strong>Grafik Statistik</strong>
                                <small>Analisa data lebih mendalam lewat grafik.</small>
                            </div>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="action-item">
                        <a href="autput_data.php">
                            <div>
                                <strong>Output Data</strong>
                                <small>Unduh dan lihat hasil data penduduk.</small>
                            </div>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="panel table-panel">
            <div class="panel-header">
                <div>
                    <h3>Registrasi warga terbaru</h3>
                    <p class="panel-subtitle">Update data warga paling baru untuk memantau aktivitas harian.</p>
                </div>
            </div>

            <?php if($recentWarga && mysqli_num_rows($recentWarga) > 0): ?>
                <div class="table-responsive">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>RT</th>
                                <th>RW</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while($row = mysqli_fetch_assoc($recentWarga)): ?>
                                <tr>
                                    <td><strong><?= $no++; ?></strong></td>
                                    <td><span style="font-family: 'Courier New', monospace; background: rgba(99, 102, 241, 0.08); padding: 4px 9px; border-radius: 999px;"><?= htmlspecialchars($row['nik']); ?></span></td>
                                    <td><?= htmlspecialchars($row['nama']); ?></td>
                                    <td>
                                        <?php if ($row['jenis_kelamin'] == 'Laki-laki'): ?>
                                            <span class="tag male"><i class="bi bi-person-fill"></i> Laki-laki</span>
                                        <?php else: ?>
                                            <span class="tag female"><i class="bi bi-person-fill"></i> Perempuan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['rt']); ?></td>
                                    <td><?= htmlspecialchars($row['rw']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada data registrasi warga baru.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>

<script>
    Chart.defaults.font.family = 'Poppins, sans-serif';
    Chart.defaults.color = '#64748b';
    Chart.defaults.borderColor = '#e2e8f0';

    const wargaChart = new Chart(document.getElementById('wargaChart'), {
        type: 'bar',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                label: 'Jumlah Warga',
                data: [<?= $laki; ?>, <?= $perempuan; ?>],
                backgroundColor: ['#10b981', '#f43f5e'],
                borderRadius: 14,
                borderSkipped: false,
                borderWidth: 0,
                maxBarThickness: 56
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.92)',
                    padding: 12,
                    cornerRadius: 12,
                    callbacks: {
                        label: function(context) {
                            return 'Jumlah: ' + context.parsed.y + ' orang';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#e2e8f0', drawBorder: false },
                    ticks: { precision: 0 }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    document.querySelectorAll('.metric-value').forEach((el) => {
        const finalValue = parseInt(el.textContent, 10);
        if (!Number.isFinite(finalValue) || finalValue <= 0) {
            return;
        }

        let currentValue = 0;
        const increment = Math.max(1, Math.ceil(finalValue / 28));

        const timer = setInterval(() => {
            currentValue += increment;
            if (currentValue >= finalValue) {
                el.textContent = finalValue;
                clearInterval(timer);
            } else {
                el.textContent = currentValue;
            }
        }, 24);
    });
</script>
</body>
</html>
