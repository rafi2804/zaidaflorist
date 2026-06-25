<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

$query_k = mysqli_query($koneksi, "SELECT id_kriteria FROM tb_kriteria");
$jml_kriteria = mysqli_num_rows($query_k);
$query_s = mysqli_query($koneksi, "SELECT id_bunga FROM tb_bunga");
$jml_bunga = mysqli_num_rows($query_s);
$query_top = mysqli_query($koneksi, "SELECT nama_bunga, nilai_akhir FROM tb_bunga ORDER BY nilai_akhir DESC LIMIT 1");

if(mysqli_num_rows($query_top) > 0){
    $top = mysqli_fetch_assoc($query_top);
    $nama_terbaik = $top['nama_bunga'];
    $skor_terbaik = number_format($top['nilai_akhir'], 3, ',', '.');
} else { $nama_terbaik = "Belum dihitung"; $skor_terbaik = "-"; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Zaida Florist</title>
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Mulish', sans-serif; margin: 0; display: flex; background-color: #fdf2f8; color: #1e293b; }
        .sidebar { width: 260px; background-color: #db2777; color: white; height: 100vh; position: fixed; box-shadow: 4px 0 10px rgba(0,0,0,0.05); overflow-y: auto;}
        .sidebar-header { padding: 30px 20px; text-align: center; background-color: #be185d; }
        .sidebar-header i { font-size: 40px; margin-bottom: 10px; color: #fbcfe8; }
        .sidebar a { display: block; color: #fbcfe8; padding: 15px 25px; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background-color: #9d174d; color: white; border-left: 4px solid #f9a8d4; }
        .main-content { margin-left: 260px; padding: 40px; width: 100%; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .card-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); text-align: center; border-bottom: 4px solid #f472b6; transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .card i { font-size: 35px; color: #db2777; margin-bottom: 15px; }
        .card h3 { margin: 10px 0; font-size: 18px; color:#be185d; }
        .card .count { font-size: 26px; font-weight: bold; color: #db2777; margin: 5px 0; }
        .card .bunga-name { font-size: 18px; font-weight: bold; color: #831843; margin: 5px 0; background-color: #fce7f3; padding: 5px; border-radius: 5px;}
        .btn { display: inline-block; margin-top: 15px; padding: 10px 20px; background: #db2777; color: white; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px;}
        .btn:hover { background: #be185d; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <header>
            <div>
                <h1 style="margin:0; color: #9d174d;">Dashboard Utama</h1>
                <p style="color: #64748b;">SPK Pemilihan Bunga Karangan (AHP)</p>
            </div>
            <div style="background: #fce7f3; padding: 10px 20px; border-radius: 30px; color: #db2777; font-weight: bold;">
                <i class="fa-solid fa-user"></i> &nbsp; <?php echo $_SESSION['nama_lengkap']; ?>
            </div>
        </header>
        <div class="card-container">
            <div class="card"><i class="fa-solid fa-list-check"></i><h3>Kriteria Bunga</h3><div class="count"><?php echo $jml_kriteria; ?></div><a href="data_kriteria.php" class="btn">Kelola Kriteria</a></div>
            <div class="card"><i class="fa-solid fa-seedling"></i><h3>Total Alternatif</h3><div class="count"><?php echo $jml_bunga; ?></div><a href="data_bunga.php" class="btn">Kelola Bunga</a></div>
            <div class="card"><i class="fa-solid fa-scale-balanced"></i><h3>Matriks AHP</h3><div class="count"><i class="fa-solid fa-gears" style="font-size:24px; margin:0;"></i></div><a href="perbandingan_kriteria.php" class="btn">Hitung Bobot</a></div>
            <div class="card" style="border-bottom: 4px solid #f59e0b;"><i class="fa-solid fa-medal" style="color:#f59e0b;"></i><h3>Bunga Terbaik</h3><div class="bunga-name"><?php echo $nama_terbaik; ?></div><p style="font-size: 13px; color:#64748b;">Skor: <strong><?php echo $skor_terbaik; ?></strong></p><a href="ranking.php" class="btn" style="background:#f59e0b;">Lihat Klasemen</a></div>
        </div>
    </div>
</body>
</html>