<?php
session_start();
if(!isset($_SESSION['admin'])){
    header('Location: login_admin.php');
    exit;
}

include 'koneksi.php';

function pdf_escape($text) {
    return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
}

function build_pdf($rows) {
    $lines = [];
    $lines[] = sprintf("%-4s %-18s %-22s %-12s %-32s %-3s %-3s", 'No', 'NIK', 'Nama', 'JK', 'Alamat', 'RT', 'RW');
    $lines[] = str_repeat('-', 100);
    foreach ($rows as $index => $row) {
        $no = $index + 1;
        $nik = substr($row['nik'], 0, 18);
        $nama = substr($row['nama'], 0, 22);
        $jk = substr($row['jenis_kelamin'], 0, 12);
        $alamat = substr($row['alamat'], 0, 32);
        $rt = substr($row['rt'], 0, 3);
        $rw = substr($row['rw'], 0, 3);
        $lines[] = sprintf("%-4s %-18s %-22s %-12s %-32s %-3s %-3s", $no, $nik, $nama, $jk, $alamat, $rt, $rw);
    }

    $content = "BT /F1 14 Tf 40 820 Td (Data Warga Desa Pini) Tj T* ";
    $content .= "/F1 10 Tf (No  NIK               Nama                   JK          Alamat                          RT RW) Tj T* ";
    $content .= "(----------------------------------------------------------------------------------------------------) Tj T* ";
    foreach ($lines as $line) {
        $content .= '(' . pdf_escape($line) . ') Tj T* ';
    }
    $content .= 'ET';

    $pdf = "%PDF-1.3\n";
    $objects = [];
    $offsets = [];
    $pdf .= "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
    $offsets[1] = strlen($pdf) - strlen("1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n");
    $pdf .= "2 0 obj\n<< /Type /Pages /Kids [4 0 R] /Count 1 >>\nendobj\n";
    $offsets[2] = strlen($pdf) - strlen("2 0 obj\n<< /Type /Pages /Kids [4 0 R] /Count 1 >>\nendobj\n");
    $pdf .= "3 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>\nendobj\n";
    $offsets[3] = strlen($pdf) - strlen("3 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>\nendobj\n");
    $stream = "<< /Length " . strlen($content) . " >>\nstream\n" . $content . "\nendstream\n";
    $pdf .= "5 0 obj\n" . $stream . "endobj\n";
    $offsets[5] = strlen($pdf) - strlen("5 0 obj\n" . $stream . "endobj\n");
    $pdf .= "4 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents 5 0 R >>\nendobj\n";
    $offsets[4] = strlen($pdf) - strlen("4 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents 5 0 R >>\nendobj\n");

    $xrefPos = strlen($pdf);
    $pdf .= "xref\n0 6\n0000000000 65535 f \n";
    for ($i = 1; $i <= 5; $i++) {
        $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
    }
    $pdf .= "trailer << /Size 6 /Root 1 0 R >>\nstartxref\n" . $xrefPos . "\n%%EOF";

    return $pdf;
}

if(isset($_GET['download']) && $_GET['download'] === 'pdf'){
    $query = mysqli_query($conn, "SELECT nik, nama, jenis_kelamin, alamat, rt, rw FROM warga ORDER BY id_warga ASC");
    if($query === false){
        die('Gagal mengambil data: ' . mysqli_error($conn));
    }
    $rows = [];
    while($row = mysqli_fetch_assoc($query)){
        $rows[] = $row;
    }
    $pdf = build_pdf($rows);
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename=data_warga.pdf');
    header('Content-Length: ' . strlen($pdf));
    echo $pdf;
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM warga ORDER BY id_warga ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Output Data Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6f9;">
<div class="container py-5">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Output Data Warga</h4>
                <small>Hasil input data warga Desa Pini</small>
            </div>
            <div>
                <a href="dashboard_admin.php" class="btn btn-light btn-sm me-2">Kembali Dashboard</a>
                <a href="autput_data.php?download=pdf" class="btn btn-success btn-sm">Download PDF</a>
            </div>
        </div>
        <div class="card-body">
            <?php if($query === false): ?>
                <div class="alert alert-danger">Query error: <?php echo htmlspecialchars(mysqli_error($conn)); ?></div>
            <?php elseif(mysqli_num_rows($query) === 0): ?>
                <div class="alert alert-info">Belum ada data warga. Silakan input data terlebih dahulu.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>Alamat</th>
                                <th>RT</th>
                                <th>RW</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['nik']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td><?php echo htmlspecialchars($row['jenis_kelamin']); ?></td>
                                <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                <td><?php echo htmlspecialchars($row['rt']); ?></td>
                                <td><?php echo htmlspecialchars($row['rw']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
