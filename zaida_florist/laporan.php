<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Cetak - Zaida Florist</title>

    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: 'Mulish', sans-serif;
            margin: 0;
            display: flex;
            background: #fdf2f8;
            color: #1e293b;
        }

        .main-content {
            margin-left: 280px;
            padding: 40px;
            width: calc(100% - 280px);
        }

        header {
            border-bottom: 2px solid #fbcfe8;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        header h1 {
            margin: 0;
            color: #9d174d;
            font-size: 30px;
            font-weight: 800;
        }

        .content-card {
            background: white;
            padding: 32px;
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(157, 23, 77, 0.12);
            border: 1px solid rgba(244, 114, 182, 0.18);
            max-width: 600px;
        }

        .content-card h3 {
            margin-top: 0;
            color: #be185d;
            border-bottom: 1px dashed #f3c6dc;
            padding-bottom: 14px;
            margin-bottom: 20px;
            font-weight: 800;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-weight: 800;
            margin-bottom: 8px;
            color: #475569;
        }

        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e9c5d8;
            border-radius: 12px;
            font-family: 'Mulish', sans-serif;
            outline: none;
        }

        select:focus {
            border-color: #db2777;
            box-shadow: 0 0 0 4px rgba(219,39,119,.12);
        }

        .btn-cetak {
            background: linear-gradient(135deg, #db2777, #be185d);
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 800;
            font-family: 'Mulish', sans-serif;
            box-shadow: 0 8px 18px rgba(219,39,119,.22);
        }

        .btn-cetak:hover {
            transform: translateY(-1px);
        }
    </style>
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <header>
        <h1><i class="fa-solid fa-print"></i> Laporan Cetak</h1>
    </header>

    <div class="content-card">
        <h3>Pilih Jenis Laporan</h3>

        <form method="POST" action="proses_cetak.php" target="_blank">
            <div class="form-group">
                <label>Jenis Laporan</label>
                <select name="jenis_laporan" required>
                    <option value="">-- Pilih Laporan --</option>
                    <option value="data_bunga">Laporan Data Bunga</option>
                    <option value="bobot_kriteria">Laporan Bobot Kriteria</option>
                    <option value="ranking">Laporan Hasil Ranking</option>
                </select>
            </div>

            <button type="submit" name="cetak" class="btn-cetak">
                <i class="fa-solid fa-print"></i> Cetak Laporan
            </button>
        </form>
    </div>
</div>

</body>
</html>