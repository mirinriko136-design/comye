<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Pini</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{

            height:100vh;
            background-image:url('assets/image.jpeg');
            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;
        }

        /* Overlay gelap */
        .overlay{

            width:100%;
            height:100vh;
            background:rgba(0,0,0,0.6);
            display:flex;
            justify-content:center;
            align-items:center;
        }

        /* Card */
        .card-home{

            width:500px;
            backdrop-filter:blur(4px);
            border-radius:25px;
            padding:40px;
            text-align:center;
            color:white;
            box-shadow:0 10px 30px rgba(0,0,0,0.4);
        }

        /* Logo kecil */
        .logo{

            width:120px;
            height:120px;
            border-radius:50%;
            object-fit:cover;
            border:4px solid white;
            margin-bottom:20px;
        }

        h1{

            font-size:35px;
            margin-bottom:20px;
            font-weight:bold;
        }

        p{

            font-size:18px;
            line-height:30px;
            color:#f1f1f1;
        }

        /* Tombol */
        .btn-login{
            margin-top:30px;
            display:flex;
            justify-content:center;
            gap:20px;
            flex-wrap:wrap;
        }

        .btn-custom{
            text-decoration:none;
            background:#00b894;
            color:white;
            padding:14px 30px;
            border-radius:12px;
            font-size:18px;
            transition:0.3s;
        }

        .btn-custom:hover{
            background:#0984e3;
            color:white;
            transform:translateY(-3px);
        }

        /* Responsive */
        @media(max-width:768px){
            .card-home{
                width:90%;
                padding:25px;
            }

            h1{
                font-size:28px;
            }

            p{
                font-size:16px;
            }

        }

    </style>
</head>
<body>

<div class="overlay">

    <div class="card-home">

        <!-- Logo -->
        <img src="assets/image.jpeg"
        alt="Logo Desa"
        class="logo">

        <h1>
            SISTEM INFORMASI DATA WARGA DESA PINI
        </h1>

        <p>
            Sistem informasi ini dibuat untuk membantu pemerintah Desa Pini
            dalam mengelola data penduduk secara digital agar lebih cepat,
            aman, dan efisien.
        </p>

        <!-- Tombol -->
        <div class="btn-login">
            <a href="login_admin.php" class="btn-custom">
                <i class="bi bi-person-lock"></i>
                Login Admin

            </a>

            <a href="login_warga.php" class="btn-custom">
                <i class="bi bi-people-fill"></i>
                Login Warga
            </a>
        </div>
    </div>
</div>
</body>
</html>