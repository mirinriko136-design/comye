<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM admin 
    WHERE username='$username' 
    AND password='$password'");

    $cek = mysqli_num_rows($query);

    if($cek > 0){
        $_SESSION['admin'] = $username;
        header("Location: dashboard_admin.php");

    }else{
        echo "<script>
        alert('Username atau Password Salah');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin Desa Pini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            background: linear-gradient(135deg,#394C68,#7E57BD);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: rgba(69, 28, 28, 0.5);
        }

        .card-login{
            width: 300px;
            border: none;
            border-radius: 20px;
            box-shadow: 0px 10px 30px;
            
        }

        .logo{
            width: 112px;
            height: 112px;
            object-fit: cover;
            border-radius: 100%;
            display: inline-block;
            padding: 1px;
        }
         
    </style>
</head>
<body>
<div>
</div>
<div class="card card-login p-2">
    <div class="text-center mb-2">
        <img src="assets/image1.png" alt="Logo" class="logo">
        

        <h3 class="mt-2">Admin Desa Pini</h2>
        <p class="text-muted">
            Sistem Informasi Data Warga
        </p>
    </div>
    <form method="POST">

        <div class="mb-3">
            <label>Username</label>
            <input type="text" 
            name="username"
            class="form-control"
            placeholder="Masukkan Username"
            required>
        </div>

        <div class="mb-3">
            <label>Password</label>

            <input type="password"
            name="password"
            class="form-control"
            placeholder="Masukkan Password"
            required>
        </div>

        <button type="submit"
        name="login"
        class="btn btn-primary w-100">
        <i class="bi bi-box-arrow-in-right"></i>
        Login

        </button>
    </form>
</div>
</body>
</html>