<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login_admin.php');
    exit;
}

include 'koneksi.php';

$errors = [];

$old = [
    'nik'             => '',
    'nama'            => '',
    'jenis_kelamin'   => '',
    'rt'              => '',
    'rw'              => '',
    'alamat'          => ''
];

if (isset($_POST['simpan'])) {

    $nik     = trim($_POST['nik'] ?? '');
    $nama    = trim($_POST['nama'] ?? '');
    $jk      = trim($_POST['jenis_kelamin'] ?? '');
    $alamat  = trim($_POST['alamat'] ?? '');
    $rt      = trim($_POST['rt'] ?? '');
    $rw      = trim($_POST['rw'] ?? '');

    $old = [
        'nik'             => $nik,
        'nama'            => $nama,
        'jenis_kelamin'   => $jk,
        'rt'              => $rt,
        'rw'              => $rw,
        'alamat'          => $alamat
    ];

    // VALIDASI
    if ($nik === '' || !preg_match('/^[0-9]{16}$/', $nik)) {
        $errors[] = 'NIK harus berisi 16 digit angka.';
    }

    if ($nama === '') {
        $errors[] = 'Nama tidak boleh kosong.';
    }

    if ($jk !== 'Laki-Laki' && $jk !== 'Perempuan') {
        $errors[] = 'Jenis kelamin tidak valid.';
    }

    if ($rt === '' || !preg_match('/^[0-9]{1,3}$/', $rt)) {
        $errors[] = 'RT harus berupa 1-3 digit angka.';
    }

    if ($rw === '' || !preg_match('/^[0-9]{1,3}$/', $rw)) {
        $errors[] = 'RW harus berupa 1-3 digit angka.';
    }

    if ($alamat === '') {
        $errors[] = 'Alamat tidak boleh kosong.';
    }

    // CEK NIK DUPLIKAT
    if (empty($errors)) {

        $checkStmt = mysqli_prepare(
            $conn,
            "SELECT COUNT(*) FROM warga WHERE nik = ?"
        );

        if ($checkStmt) {

            mysqli_stmt_bind_param($checkStmt, 's', $nik);
            mysqli_stmt_execute($checkStmt);
            mysqli_stmt_bind_result($checkStmt, $existingNik);
            mysqli_stmt_fetch($checkStmt);
            mysqli_stmt_close($checkStmt);

            if ($existingNik > 0) {
                $errors[] = 'NIK sudah terdaftar. Gunakan NIK lain.';
            }

        } else {
            $errors[] = 'Gagal memeriksa data NIK: ' . mysqli_error($conn);
        }
    }

    // SIMPAN DATA
    if (empty($errors)) {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO warga 
            (nik, nama, jenis_kelamin, rt, rw, alamat) 
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                'ssssss',
                $nik,
                $nama,
                $jk,
                $rt,
                $rw,
                $alamat
            );

            $exec = mysqli_stmt_execute($stmt);
            $affected = mysqli_stmt_affected_rows($stmt);

            mysqli_stmt_close($stmt);

            if ($exec && $affected > 0) {

                $_SESSION['flash'] = [
                    'type' => 'success',
                    'msg'  => 'Data berhasil disimpan.'
                ];

                header('Location: data_warga.php');
                exit;

            } else {
                $errors[] = 'Gagal menyimpan data: ' . mysqli_error($conn);
            }

        } else {
            $errors[] = 'Terjadi kesalahan database: ' . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registrasi Data Warga</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="style.css">

    <style>

        body 
        .reg-card {
            max-width: 400px;
           
        }

        .reg-card .card-body {
            background-color: transparent;
            padding: 0.6rem 0.9rem 0.6rem;
        }

        .form-control,
        .form-select {
            font-size: 0.95rem;
         
            height: 38px;
            padding: 6px 10px;
        }

        textarea.form-control {
            height: auto;
        }

        .form-label,
        .form-text {
            font-size: 0.20rem;
        }

        .btn-primary {
            background-color: #3b5c7d;
            border-color: #284f76;
            padding: 0.45rem 0.85rem;
            font-size: 0.92rem;
        }

        .container.py-1 {
            padding-top: 0.6rem;
            padding-bottom: 0.6rem;
        }

    </style>
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-12 col-md-9 col-lg-5">

            <div class="card shadow-sm border-0 reg-card">

                <div class="card-header text-center py-1">

                    <h3 class="mb-1">
                        Form Registrasi Data Warga
                    </h3>

                    <p class="mb-0">
                        Lengkapi data warga sesuai NIK tanpa spasi.
                        Semua field wajib diisi.
                    </p>

                </div>

                <div class="card-body">

                    <?php if (!empty($errors)) : ?>

                        <div class="alert alert-danger" role="alert">

                            <ul class="mb-0">

                                <?php foreach ($errors as $e) : ?>

                                    <li>
                                        <?php echo htmlspecialchars($e); ?>
                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        </div>

                    <?php endif; ?>

                    <form method="POST" novalidate>

                        <!-- NIK -->
                        <div class="mb-3">

                            <label for="nik" class="form-label">
                                NIK
                            </label>

                            <input
                                type="text"
                                name="nik"
                                id="nik"
                                class="form-control"
                                placeholder="Masukkan 16 digit NIK"
                                required
                                pattern="[0-9]{16}"
                                maxlength="16"
                                value="<?php echo htmlspecialchars($old['nik']); ?>"
                            >

                            <div class="form-text">
                                NIK harus 16 digit angka tanpa spasi.
                            </div>

                        </div>

                        <!-- NAMA -->
                        <div class="mb-3">

                            <label for="nama" class="form-label">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="nama"
                                id="nama"
                                class="form-control"
                                placeholder="Masukkan nama lengkap"
                                required
                                value="<?php echo htmlspecialchars($old['nama']); ?>"
                            >

                        </div>
                        <div class="row g-3">

                            <!-- JENIS KELAMIN -->
                            <div class="col-md-6">

                                <label for="jenis_kelamin" class="form-label">
                                    Jenis Kelamin
                                </label>

                                <select
                                    name="jenis_kelamin"
                                    id="jenis_kelamin"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Pilih Jenis Kelamin
                                    </option>

                                    <option
                                        value="Laki-Laki"
                                        <?php echo ($old['jenis_kelamin'] === 'Laki-Laki') ? 'selected' : ''; ?>
                                    >
                                        Laki-Laki
                                    </option>

                                    <option
                                        value="Perempuan"
                                        <?php echo ($old['jenis_kelamin'] === 'Perempuan') ? 'selected' : ''; ?>
                                    >
                                        Perempuan
                                    </option>

                                </select>

                            </div>

                            <!-- RT -->
                            <div class="col-md-3">

                                <label for="rt" class="form-label">
                                    RT
                                </label>

                                <input
                                    type="text"
                                    name="rt"
                                    id="rt"
                                    class="form-control"
                                    placeholder="001"
                                    required
                                    pattern="[0-9]{1,3}"
                                    maxlength="3"
                                    value="<?php echo htmlspecialchars($old['rt']); ?>"
                                >

                            </div>

                            <!-- RW -->
                            <div class="col-md-3">

                                <label for="rw" class="form-label">
                                    RW
                                </label>

                                <input
                                    type="text"
                                    name="rw"
                                    id="rw"
                                    class="form-control"
                                    placeholder="001"
                                    required
                                    pattern="[0-9]{1,3}"
                                    maxlength="3"
                                    value="<?php echo htmlspecialchars($old['rw']); ?>"
                                >

                            </div>

                        </div>

                        <!-- ALAMAT -->
                        <div class="mb-3 mt-3">

                            <label for="alamat" class="form-label">
                                Alamat
                            </label>

                            <textarea
                                name="alamat"
                                id="alamat"
                                class="form-control"
                                rows="4"
                                placeholder="Masukkan alamat lengkap"
                                required
                            ><?php echo htmlspecialchars($old['alamat']); ?></textarea>

                        </div>

                        <!-- BUTTON -->
                        <div class="d-flex justify-content-between gap-2">

                            <a
                                href="data_warga.php"
                                class="btn btn-outline-secondary"
                            >
                                Kembali
                            </a>

                            <button
                                type="submit"
                                name="simpan"
                                class="btn btn-primary"
                            >
                                Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>