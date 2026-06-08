<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {

    $no_kk   = mysqli_real_escape_string($conn, $_POST['no_kk']);
    $kepala  = mysqli_real_escape_string($conn, $_POST['kepala_keluarga']);
    $alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);
    $rt      = mysqli_real_escape_string($conn, $_POST['rt'] ?? '');
    $rw      = mysqli_real_escape_string($conn, $_POST['rw'] ?? '');

    $query = mysqli_query($conn, "
        INSERT INTO kepala_keluarga(no_kk, nama_kepala, alamat, rt, rw)
        VALUES('$no_kk', '$kepala', '$alamat', '$rt', '$rw')
    ");

    if ($query) {
        echo "
        <script>
            alert('Data keluarga berhasil ditambahkan!');
            window.location='kepala_keluarga.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal disimpan!');
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Kartu Keluarga | Desa Pini</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        :root{
            --primary:#4f46e5;
            --secondary:#8b5cf6;
            --dark:#0f172a;
            --muted:#64748b;
            --light:#f8fafc;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            background:linear-gradient(180deg,#eef2ff 0%, #ffffff 100%);
            min-height:100vh;
            color:var(--dark);
        }

        /* ==================== LAYOUT ==================== */

        .app-shell{
            display:flex;
            min-height:100vh;
        }

        /* ==================== SIDEBAR ==================== */

        .sidebar{
            width:280px;
            background:linear-gradient(180deg,#1e293b 0%, #3b82f6 45%, #7c3aed 100%);
            color:white;
            padding:25px 18px;
            position:sticky;
            top:0;
            height:100vh;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:12px;
            padding-bottom:20px;
            margin-bottom:20px;
            border-bottom:1px solid rgba(255,255,255,.15);
        }

        .brand-icon{
            width:50px;
            height:50px;
            border-radius:14px;
            background:rgba(255,255,255,.15);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:22px;
        }

        .brand h3{
            margin:0;
            font-size:1.1rem;
            font-weight:700;
        }

        .brand p{
            margin:0;
            font-size:.85rem;
            opacity:.8;
        }

        .nav-link{
            display:flex;
            align-items:center;
            gap:12px;
            padding:13px 15px;
            border-radius:14px;
            color:rgba(255,255,255,.9);
            text-decoration:none;
            transition:.3s;
            font-weight:500;
        }

        .nav-link:hover,
        .nav-link.active{
            background:rgba(255,255,255,.15);
            color:white;
            transform:translateX(3px);
        }

        /* ==================== MAIN CONTENT ==================== */

        .main-content{
            flex:1;
            padding:30px;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:15px;
            margin-bottom:25px;
        }

        .topbar h1{
            font-size:1.8rem;
            font-weight:800;
            margin-bottom:5px;
        }

        .topbar p{
            color:var(--muted);
            margin:0;
        }

        /* ==================== CARD ==================== */

        .card-panel{
            background:white;
            border-radius:24px;
            padding:28px;
            box-shadow:0 15px 35px rgba(0,0,0,.08);
            border:1px solid rgba(0,0,0,.05);
        }

        .card-panel h5{
            font-weight:700;
        }

        /* ==================== FORM ==================== */

        .form-label{
            font-weight:600;
            margin-bottom:7px;
        }

        .form-control{
            border-radius:14px;
            padding:12px 14px;
            border:1px solid #dbeafe;
            background:#f8fafc;
        }

        .form-control:focus{
            border-color:var(--primary);
            box-shadow:0 0 0 .2rem rgba(79,70,229,.15);
        }

        textarea{
            min-height:120px;
            resize:vertical;
        }

        /* ==================== BUTTON ==================== */

        .btn-primary-custom{
            background:linear-gradient(135deg,var(--primary),var(--secondary));
            color:white;
            border:none;
            padding:11px 20px;
            border-radius:999px;
            font-weight:600;
            transition:.3s;
            text-decoration:none;
        }

        .btn-primary-custom:hover{
            transform:translateY(-2px);
            color:white;
        }

        .btn-soft{
            background:#eef2ff;
            border:1px solid rgba(79,70,229,.2);
            color:var(--dark);
            padding:11px 20px;
            border-radius:999px;
            text-decoration:none;
            font-weight:600;
            transition:.3s;
        }

        .btn-soft:hover{
            background:#e0e7ff;
            transform:translateY(-2px);
        }

        /* ==================== RESPONSIVE ==================== */

        @media(max-width:992px){

            .app-shell{
                flex-direction:column;
            }

            .sidebar{
                width:100%;
                height:auto;
                position:relative;
            }

            .main-content{
                padding:20px;
            }

        }

    </style>
</head>

<body>

<div class="app-shell">

    <!-- SIDEBAR -->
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
                <i class="bi bi-diagram-3-fill"></i>
                <span>Kepala Keluarga</span>
            </a>

            <a href="grafik.php" class="nav-link">
                <i class="bi bi-bar-chart-fill"></i>
                <span>Grafik</span>
            </a>

        </nav>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <div>
                <h1>Tambah Kartu Keluarga</h1>
                <p>Masukkan data keluarga baru dengan lengkap dan benar.</p>
            </div>

            <a href="kepala_keluarga.php" class="btn-soft">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

        </div>

        <!-- CARD -->
        <section class="card-panel">

            <div class="mb-4">
                <h5 class="mb-1">Form Tambah KK</h5>
                <p class="text-muted mb-0">
                    Pastikan nomor KK, nama kepala keluarga, dan alamat sudah sesuai.
                </p>
            </div>

            <!-- FORM -->
            <form method="POST">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nomor KK</label>
                        <input 
                            type="text"
                            name="no_kk"
                            class="form-control"
                            placeholder="Masukkan nomor KK"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kepala Keluarga</label>
                        <input 
                            type="text"
                            name="kepala_keluarga"
                            class="form-control"
                            placeholder="Nama kepala keluarga"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">RT</label>
                        <input
                            type="text"
                            name="rt"
                            class="form-control"
                            placeholder="001"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">RW</label>
                        <input
                            type="text"
                            name="rw"
                            class="form-control"
                            placeholder="001"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat Lengkap</label>

                        <textarea 
                            name="alamat"
                            class="form-control"
                            placeholder="Masukkan alamat lengkap keluarga"
                            required
                        ></textarea>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 mt-4">

                        <a href="kepala_keluarga.php" class="btn-soft">
                            Batal
                        </a>

                        <button type="submit" name="simpan" class="btn-primary-custom">
                            <i class="bi bi-save"></i> Simpan Data
                        </button>

                    </div>

                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>