<?php
session_start();
include 'koneksi.php';

$errors = [];
$success = '';
$old = [
    'nik' => '',
    'nama' => '',
    'jenis_kelamin' => '',
    'rt' => '',
    'rw' => '',
    'alamat' => ''
];

if(isset($_POST['daftar'])){
    $nik = trim($_POST['nik'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
    $rt = trim($_POST['rt'] ?? '');
    $rw = trim($_POST['rw'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    $old = [
        'nik' => $nik,
        'nama' => $nama,
        'jenis_kelamin' => $jenis_kelamin,
        'rt' => $rt,
        'rw' => $rw,
        'alamat' => $alamat
    ];

    if($nik === '' || !preg_match('/^[0-9]{16}$/', $nik)){
        $errors[] = 'NIK harus berisi 16 digit angka tanpa spasi.';
    }
    if($nama === ''){
        $errors[] = 'Nama tidak boleh kosong.';
    }
    if($jenis_kelamin !== 'Laki-Laki' && $jenis_kelamin !== 'Perempuan'){
        $errors[] = 'Jenis kelamin harus dipilih.';
    }
    if($rt === '' || !preg_match('/^[0-9]{1,3}$/', $rt)){
        $errors[] = 'RT harus diisi 1-3 digit angka.';
    }
    if($rw === '' || !preg_match('/^[0-9]{1,3}$/', $rw)){
        $errors[] = 'RW harus diisi 1-3 digit angka.';
    }
    if($alamat === ''){
        $errors[] = 'Alamat tidak boleh kosong.';
    }

    if(empty($errors)){
        $check = mysqli_prepare($conn, "SELECT COUNT(*) FROM warga WHERE nik = ?");
        mysqli_stmt_bind_param($check, 's', $nik);
        mysqli_stmt_execute($check);
        mysqli_stmt_bind_result($check, $countNik);
        mysqli_stmt_fetch($check);
        mysqli_stmt_close($check);

        if($countNik > 0){
            $errors[] = 'NIK sudah terdaftar. Silakan gunakan NIK lain.';
        }
    }

    if(empty($errors)){
        $insert = mysqli_prepare($conn, "INSERT INTO warga(nik, nama, jenis_kelamin, rt, rw, alamat) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($insert, 'ssssss', $nik, $nama, $jenis_kelamin, $rt, $rw, $alamat);
        if(mysqli_stmt_execute($insert)){
            $_SESSION['flash_warga'] = 'Registrasi berhasil. Data Anda akan tampil di dashboard admin setelah disimpan.';
            mysqli_stmt_close($insert);
            header('Location: login_warga.php');
            exit;
        }
        $errors[] = 'Gagal menyimpan data. Silakan coba lagi.';
        mysqli_stmt_close($insert);
    }
}

$flash = '';
if(isset($_SESSION['flash_warga'])){
    $flash = $_SESSION['flash_warga'];
    unset($_SESSION['flash_warga']);
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Warga Desa Pini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: #253f5f;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card-register{
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
            border: 1px solid #263b4f;
             align-items: center;
        
        
        }
        .card-register .card-header {
            background: transparent;
            border-bottom: none;
            padding: 1.2rem 1.4rem 0.6rem;
        }
        .card-register h3 {
            margin-bottom: 0.35rem;
        }
        .card-register p {
            margin-bottom: 0;
            color: #6b7280;
        }
        .form-control, .form-select {
            min-height: 20px;
            font-size: 0.6rem;
        }
        .btn-register {
            width: 100%;
            padding: 0.6rem;
        }
    </style>
</head>
<body>

<div class="card card-register">
    <div class="card-header text-center">
        <h4>Registrasi Warga</h4>
        <p>Isi data Anda untuk didaftarkan ke dashboard admin.</p>
    </div>
    <div class="card-body">
        <?php if($flash): ?>
            <div class="alert alert-success" role="alert"><?php echo htmlspecialchars($flash); ?></div>
        <?php endif; ?>
        <?php if(!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    <?php foreach($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-1">
                <label for="nik" class="form-label">NIK</label>
                <input type="text" name="nik" id="nik" class="form-control" maxlength="16" value="<?php echo htmlspecialchars($old['nik']); ?>" placeholder="Masukkan 16 digit NIK" required>
            </div>
            <div class="mb-1">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control" value="<?php echo htmlspecialchars($old['nama']); ?>" placeholder="Nama lengkap" required>
            </div>
            <div class="row g-3 mb-1">
                <div class="col-12 col-md-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-select" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-Laki" <?php echo ($old['jenis_kelamin']==='Laki-Laki') ? 'selected' : ''; ?>>Laki-Laki</option>
                        <option value="Perempuan" <?php echo ($old['jenis_kelamin']==='Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label for="rt" class="form-label">RT</label>
                    <input type="text" name="rt" id="rt" class="form-control" maxlength="3" value="<?php echo htmlspecialchars($old['rt']); ?>" placeholder="001" required>
                </div>
                <div class="col-6 col-md-3">
                    <label for="rw" class="form-label">RW</label>
                    <input type="text" name="rw" id="rw" class="form-control" maxlength="3" value="<?php echo htmlspecialchars($old['rw']); ?>" placeholder="001" required>
                </div>
            </div>
            <div class="mb-0">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea name="alamat" id="alamat" class="form-control" rows="3" placeholder="Alamat lengkap" required><?php echo htmlspecialchars($old['alamat']); ?></textarea>
            </div>
            <button type="submit" name="daftar" class="btn btn-dark btn-register">Daftar</button>
        </form>
        <div class="text-center mt-3">
            <a href="index.php" class="text-decoration-none">Kembali ke halaman utama</a>
        </div>
    </div>
</div>

</body>
</html>
