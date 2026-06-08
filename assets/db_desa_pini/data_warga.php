<?php
session_start();
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM warga");
$rowCount = ($query !== false) ? mysqli_num_rows($query) : 0;
$describe = ($query !== false) ? mysqli_query($conn, "DESCRIBE warga") : false;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="background:#f4f6f9;">
<div class="container mt-5">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white">

            <h4>
                Data Warga Desa Pini
            </h4>
        </div>
        <div class="card-body">


            <?php if(!empty($_SESSION['flash'])): ?>
                <?php $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
                <div class="alert alert-<?php echo ($f['type']=='success')? 'success':'danger'; ?>"><?php echo htmlspecialchars($f['msg']); ?></div>
            <?php endif; ?>

            <a href="tambah_warga.php" class="btn btn-success mb-3">
                Tambah Warga
            </a>

            <?php if($query === false): ?>
                <div class="alert alert-danger">Query error: <?php echo htmlspecialchars(mysqli_error($conn)); ?></div>
            <?php elseif(mysqli_num_rows($query) === 0): ?>
                <div class="alert alert-info">Belum ada data warga. Silakan tambah data.</div>
            <?php endif; ?>

            <!-- Debug info -->
            <?php if($query !== false): ?>
                <div class="mb-3">
                    <small class="text-muted">Jumlah baris (debug): <?php echo $rowCount; ?></small>
                </div>
                
            <?php endif; ?>

            <table class="table table-bordered table-hover">

                <tr class="table-dark">

                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>Rt</th>
                    <th>Rw</th>
                    <th>Aksi</th>

                </tr>
                <?php
                $no = 1;
                if($query !== false && mysqli_num_rows($query) > 0):
                    while($data = mysqli_fetch_array($query)):
                ?>

                <tr>

                    <td><?= $no++; ?></td>
                    <td><?php echo htmlspecialchars($data['nik']); ?></td>
                    <td><?php echo htmlspecialchars($data['nama']); ?></td>
                    <td><?php echo htmlspecialchars($data['jenis_kelamin']); ?></td>
                    <td><?php echo htmlspecialchars($data['alamat']); ?></td>
                    <td><?php echo htmlspecialchars(isset($data['rt']) ? $data['rt'] : '-'); ?></td>
                    <td><?php echo htmlspecialchars(isset($data['rw']) ? $data['rw'] : '-'); ?></td>

                    <td>
                        <a href="edit_warga.php?id_warga=<?php echo urlencode($data['id_warga']); ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus_warga.php?id_warga=<?php echo urlencode($data['id_warga']); ?>" class="btn btn-danger btn-sm">Hapus</a>
                    </td>

                </tr>

                <?php
                 endwhile;
                endif;
                ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>