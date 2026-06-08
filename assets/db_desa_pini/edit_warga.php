<?php
include 'koneksi.php';

if (!isset($_GET['id_warga'])) {
    header('Location: data_warga.php');
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id_warga']);
$error = '';

$data = mysqli_query($conn, "SELECT * FROM warga WHERE id_warga='$id'");
$d = mysqli_fetch_assoc($data);

if (!$d) {
    die('Data warga tidak ditemukan.');
}

if (isset($_POST['update'])) {
    $nik = mysqli_real_escape_string($conn, $_POST['nik'] ?? '');
    $nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
    $jk = mysqli_real_escape_string($conn, $_POST['jenis_kelamin'] ?? '');
    $rt = mysqli_real_escape_string($conn, $_POST['rt'] ?? '');
    $rw = mysqli_real_escape_string($conn, $_POST['rw'] ?? '');
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');

    $query = "
        UPDATE warga
        SET
            nik = '$nik',
            nama = '$nama',
            jenis_kelamin = '$jk',
            rt = '$rt',
            rw = '$rw',
            alamat = '$alamat'
        WHERE id_warga = '$id'
    ";

    $update = mysqli_query($conn, $query);

    if ($update) {
        header('Location: data_warga.php');
        exit;
    } else {
        $error = 'Gagal memperbarui data: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Warga</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="overlay">
        <div class="card-home edit-card">
            <div class="edit-header">
                <h1>Edit Data Warga</h1>
                <p>Perbarui data warga dengan form yang lebih rapi dan mudah dipahami.</p>
            </div>
            
            <?php if (!empty($error)) : ?>
                <div class="alert-error">
                <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="form-card">
                <div class="form-grid">
                    <div class="field-group">
                        <label for="nik">NIK</label>
                        <input
                            type="text"
                            id="nik"
                            name="nik"
                            value="<?= htmlspecialchars($d['nik'] ?? ''); ?>"
                            placeholder="Masukkan NIK"
                            required
                        >
                    </div>
                    <div class="field-group">
                        <label for="nama">Nama</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="<?= htmlspecialchars($d['nama'] ?? ''); ?>"
                            placeholder="Masukkan nama"
                            required
                        >
                    </div>
                    <div class="field-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="Laki-laki" <?= strtolower(trim((string)($d['jenis_kelamin'] ?? ''))) === 'laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?= strtolower(trim((string)($d['jenis_kelamin'] ?? ''))) === 'perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="field-group">
                        <label for="rt">RT</label>
                        <input
                            type="text"
                            id="rt"
                            name="rt"
                            value="<?= htmlspecialchars($d['rt'] ?? ''); ?>"
                            placeholder="Contoh: 001"
                            inputmode="numeric"
                        >
                    </div>
                    <div class="field-group">
                        <label for="rw">RW</label>
                        <input
                            type="text"
                            id="rw"
                            name="rw"
                            value="<?= htmlspecialchars($d['rw'] ?? ''); ?>"
                            placeholder="Contoh: 002"
                            inputmode="numeric"
                        >
                    </div>
                    <div class="field-group field-full">
                        <label for="alamat">Alamat</label>
                        <textarea
                            id="alamat"
                            name="alamat"
                            placeholder="Masukkan alamat lengkap"
                            required
                        ><?= htmlspecialchars($d['alamat'] ?? ''); ?></textarea>
                    </div>
                </div>
                <div class="btn-login">
                    <button type="submit" name="update" class="btn-custom">
                        Simpan Perubahan
                    </button>
                    <a href="data_warga.php" class="btn-custom secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>