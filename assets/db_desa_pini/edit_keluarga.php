<?php
include 'koneksi.php';

$id_kk = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_kk <= 0) {
    die('ID keluarga tidak valid.');
}

$family = mysqli_query($conn, "SELECT * FROM kepala_keluarga WHERE id_kk = '$id_kk' LIMIT 1");
$row = mysqli_fetch_assoc($family);

if (!$row) {
    die('Data keluarga tidak ditemukan.');
}

if (isset($_POST['update'])) {
    $no_kk = mysqli_real_escape_string($conn, $_POST['no_kk'] ?? '');
    $nama_kepala = mysqli_real_escape_string($conn, $_POST['nama_kepala'] ?? '');
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');
    $rt = mysqli_real_escape_string($conn, $_POST['rt'] ?? '');
    $rw = mysqli_real_escape_string($conn, $_POST['rw'] ?? '');

    $sql = "UPDATE kepala_keluarga SET
            no_kk = '$no_kk',
            nama_kepala = '$nama_kepala',
            alamat = '$alamat',
            rt = '$rt',
            rw = '$rw'
            WHERE id_kk = '$id_kk'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data keluarga berhasil diperbarui!'); window.location='kepala_keluarga.php';</script>";
        exit;
    }

    $error = 'Gagal memperbarui data keluarga.';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kartu Keluarga | Desa Pini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: linear-gradient(180deg,#eef2ff 0%, #ffffff 100%); font-family: Arial, sans-serif; }
        .card-panel { max-width: 900px; margin: 40px auto; background: #fff; border-radius: 18px; padding: 24px; box-shadow: 0 12px 30px rgba(0,0,0,0.08); }
        .btn-primary-custom { background: linear-gradient(135deg,#4f46e5,#8b5cf6); color: #fff; border: 0; border-radius: 999px; padding: 10px 16px; }
        .btn-soft { background: #eef2ff; border: 1px solid #dbe4ff; border-radius: 999px; padding: 10px 16px; color: #111827; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="card-panel">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h3 class="mb-1">Edit Kartu Keluarga</h3>
                    <p class="text-muted mb-0">Perbarui data kepala keluarga berdasarkan nomor KK.</p>
                </div>
                <a href="kepala_keluarga.php" class="btn-soft"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>

            <?php if (!empty($error)) : ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor KK</label>
                        <input type="text" name="no_kk" class="form-control" value="<?= htmlspecialchars($row['no_kk'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Kepala Keluarga</label>
                        <input type="text" name="nama_kepala" class="form-control" value="<?= htmlspecialchars($row['nama_kepala'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">RT</label>
                        <input type="text" name="rt" class="form-control" value="<?= htmlspecialchars($row['rt'] ?? '') ?>" maxlength="3">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">RW</label>
                        <input type="text" name="rw" class="form-control" value="<?= htmlspecialchars($row['rw'] ?? '') ?>" maxlength="3">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="4" required><?= htmlspecialchars($row['alamat'] ?? '') ?></textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                        <a href="kepala_keluarga.php" class="btn-soft">Batal</a>
                        <button type="submit" name="update" class="btn-primary-custom">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
