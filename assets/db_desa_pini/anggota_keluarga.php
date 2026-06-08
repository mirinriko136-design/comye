<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$keluarga = mysqli_query(
    $conn,
    "SELECT * FROM kepala_keluarga WHERE id_kk='$id'"
);

$k = mysqli_fetch_array($keluarga);

if (!$k) {
    die('Data keluarga tidak ditemukan.');
}

if (isset($_POST['tambah'])) {

    $nik             = mysqli_real_escape_string($conn, $_POST['nik'] ?? '');
    $nama            = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
    $jk              = mysqli_real_escape_string($conn, $_POST['jk'] ?? '');
    $tanggal_lahir   = (int)($_POST['tanggal_lahir'] ?? 0);
    $bulan_lahir     = (int)($_POST['bulan_lahir'] ?? 0);
    $tahun_lahir     = (int)($_POST['tahun_lahir'] ?? 0);
    $hubungan        = mysqli_real_escape_string($conn, $_POST['hubungan'] ?? '');

    mysqli_query(
        $conn,
        "INSERT INTO anggota_keluarga 
        (id_kk, nik, nama, jenis_kelamin, tanggal_lahir, bulan_lahir, tahun_lahir, hubungan) 
        VALUES 
        ('$id', '$nik', '$nama', '$jk', '$tanggal_lahir', '$bulan_lahir', '$tahun_lahir', '$hubungan')"
    );

    echo "
    <script>
        alert('Anggota keluarga ditambah');
        window.location='anggota_keluarga.php?id=$id';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Anggota Keluarga | Desa Pini</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-2: #8b5cf6;
            --text: #0f172a;
            --muted: #475569;
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: linear-gradient(180deg, #eef3ff 0%, #f8fbff 45%, #ffffff 100%);
            color: var(--text);
            min-height: 100vh;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1f2937 0%, #3b82f6 44%, #7c3aed 100%);
            color: #fff;
            padding: 28px 18px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            margin-bottom: 18px;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.14);
            display: grid;
            place-items: center;
        }

        .brand h3 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
        }

        .brand p {
            margin: 2px 0 0;
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.78);
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            color: rgba(255, 255, 255, 0.92);
            text-decoration: none;
            font-weight: 600;
            transition: all .2s ease;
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
        }

        .main-content {
            flex: 1;
            padding: 28px 30px 36px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .topbar p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 0.98rem;
        }

        .panel {
            background: #fff;
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 24px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            padding: 24px;
        }

        .info-box {
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            border: 1px solid rgba(79, 70, 229, 0.15);
            border-radius: 18px;
            padding: 16px;
        }

        .form-label {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--text);
        }

        .form-control,
        .form-select {
            border-radius: 14px;
            border: 1px solid rgba(148, 163, 184, 0.26);
            background: #f8fafc;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.14);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            border: none;
            border-radius: 999px;
            padding: 10px 16px;
            font-weight: 700;
            color: #fff;
            box-shadow: 0 18px 32px rgba(79, 70, 229, 0.22);
        }

        .btn-soft {
            background: #eef2ff;
            border: 1px solid rgba(79, 70, 229, 0.18);
            border-radius: 999px;
            padding: 10px 16px;
            font-weight: 700;
            color: var(--text);
        }

        .table-wrap {
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid rgba(148, 163, 184, 0.18);
        }

        .table-modern {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        .table-modern th {
            background: linear-gradient(135deg, #4f46e5, #8b5cf6);
            color: #fff;
            padding: 14px 16px;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .table-modern td {
            padding: 14px 16px;
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
        }

        .table-modern tr:hover {
            background: rgba(79, 70, 229, 0.04);
        }

        .empty {
            padding: 18px;
            text-align: center;
            color: var(--muted);
        }

        @media (max-width: 980px) {

            .app-shell {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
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
                    <i class="bi bi-house-fill"></i>
                </div>

                <div>
                    <h3>Desa Pini</h3>
                    <p>Panel Admin</p>
                </div>
            </div>

            <nav class="d-flex flex-column gap-2">

                <a href="dashboard_admin.php" class="nav-link">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>

                <a href="data_warga.php" class="nav-link">
                    <i class="bi bi-people-fill"></i>
                    <span>Data Warga</span>
                </a>

                <a href="kepala_keluarga.php" class="nav-link active">
                    <i class="bi bi-diagram-3"></i>
                    <span>Kepala Keluarga</span>
                </a>

                <a href="grafik.php" class="nav-link">
                    <i class="bi bi-bar-chart-fill"></i>
                    <span>Grafik</span>
                </a>

            </nav>

        </aside>

        <main class="main-content">

            <div class="topbar">

                <div>
                    <h1>Anggota Keluarga</h1>

                    <p>
                        Kelola daftar anggota dari KK yang dipilih secara
                        lebih rapi dan terstruktur.
                    </p>
                </div>

                <a href="kepala_keluarga.php"
                    class="btn-soft text-decoration-none">

                    <i class="bi bi-arrow-left"></i>
                    Kembali

                </a>

            </div>

            <section class="panel mb-4">

                <div class="info-box mb-3">

                    <h5 class="fw-bold mb-1">
                        Detail Kartu Keluarga
                    </h5>

                    <p class="mb-1">
                        <strong>No. KK:</strong>
                        <?= htmlspecialchars($k['no_kk']); ?>
                    </p>

                    <p class="mb-0">
                        <strong>Kepala Keluarga:</strong>
                        <?= htmlspecialchars($k['nama_kepala']); ?>
                    </p>

                    <p class="mb-0">
                        <strong>RT/RW:</strong>
                        <?= htmlspecialchars($k['rt'] ?? ''); ?>/<?= htmlspecialchars($k['rw'] ?? ''); ?>
                    </p>

                </div>

                <div class="row g-3 align-items-end">

                    <div class="col-md-6">

                        <label class="form-label">
                            NIK
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            form="formTambah"
                            name="nik"
                            maxlength="20"
                            placeholder="Masukkan NIK jika ada">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Nama Anggota
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            form="formTambah"
                            name="nama"
                            required>

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Jenis Kelamin
                        </label>

                        <select
                            class="form-select"
                            form="formTambah"
                            name="jk">

                            <option>Laki-laki</option>
                            <option>Perempuan</option>

                        </select>

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Tanggal Lahir
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            form="formTambah"
                            name="tanggal_lahir"
                            min="1"
                            max="31"
                            placeholder="1-31">

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Bulan Lahir
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            form="formTambah"
                            name="bulan_lahir"
                            min="1"
                            max="12"
                            placeholder="1-12">

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Tahun Lahir
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            form="formTambah"
                            name="tahun_lahir"
                            min="1900"
                            max="2100"
                            placeholder="YYYY">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Hubungan dalam Keluarga
                        </label>

                        <select
                            class="form-select"
                            form="formTambah"
                            name="hubungan">

                            <option>Kepala Keluarga</option>
                            <option>Istri</option>
                            <option>Anak</option>
                            <option>Famili Lain</option>

                        </select>

                    </div>

                    <div class="col-md-6 text-md-end">

                        <button
                            type="submit"
                            form="formTambah"
                            name="tambah"
                            class="btn-primary-custom">

                            Tambah Anggota

                        </button>

                    </div>

                </div>

                <form
                    id="formTambah"
                    method="POST"
                    class="d-none">
                </form>

            </section>

            <section class="panel">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                    <div>

                        <h5 class="fw-bold mb-1">
                            Daftar Anggota
                        </h5>

                        <p class="text-muted mb-0">
                            Semua anggota yang terhubung dengan kartu keluarga ini.
                        </p>

                    </div>

                    <span class="badge bg-light text-dark border">

                        <?= mysqli_num_rows(
                            mysqli_query(
                                $conn,
                                "SELECT * FROM anggota_keluarga WHERE id_kk='$id'"
                            )
                        ); ?>

                        Orang

                    </span>

                </div>

                <div class="table-wrap">

                    <table class="table-modern">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>Tgl/Bln/Thn</th>
                                <th>Hubungan</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            $no = 1;

                            $anggota = mysqli_query(
                                $conn,
                                "SELECT * FROM anggota_keluarga WHERE id_kk='$id'"
                            );

                            while ($a = mysqli_fetch_array($anggota)) {
                            ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($a['nik'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($a['nama']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($a['jenis_kelamin']); ?>
                                    </td>

                                    <td>
                                        <?= (int)($a['tanggal_lahir'] ?? 0); ?>/<?= (int)($a['bulan_lahir'] ?? 0); ?>/<?= (int)($a['tahun_lahir'] ?? 0); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($a['hubungan']); ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                    <?php if (mysqli_num_rows($anggota) == 0) { ?>

                        <div class="empty">
                            Belum ada anggota yang ditambahkan pada keluarga ini.
                        </div>

                    <?php } ?>

                </div>

            </section>

        </main>

    </div>

</body>

</html>