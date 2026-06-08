<?php
include 'koneksi.php';


$laki = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM warga WHERE jenis_kelamin='Laki-laki'"));

$perempuan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM warga WHERE jenis_kelamin='Perempuan'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Grafik Penduduk Desa Pini</title>
  
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body{
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        .container{
            max-width: 720px;
            width: 90%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        h2{
            text-align: center;
            color: darkblue;
            margin-bottom: 20px;
        }

        canvas{
            display: block;
            width: 100%;
            max-height: 280px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Grafik Jumlah Penduduk Desa Pini</h2>

    <canvas id="grafikPenduduk"></canvas>
</div>

<script>
const ctx = document.getElementById('grafikPenduduk');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Laki-laki', 'Perempuan'],
        datasets: [{
            label: 'Jumlah Penduduk',
            data: [<?php echo $laki; ?>, <?php echo $perempuan; ?>],
            backgroundColor: [
                'blue',
                'pink'
            ],
            borderWidth: 1
        }]
    },

    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
</body>
</html>