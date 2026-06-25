<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || !isset($_POST['cetak'])) {
    header("Location: laporan.php");
    exit;
}

$jenis = $_POST['jenis_laporan'];

$bulan_id = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
$hari_id = [
    'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
];
$hari = $hari_id[date('l')];
$tgl  = date('j');
$bln  = $bulan_id[(int) date('n')];
$thn  = date('Y');

$tanggal_cetak = "Bekasi, $hari $tgl $bln $thn";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan - Zaida Florist</title>

    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: black;
            background: white;
            margin: 0;
            padding: 20px;
            line-height: 1.4;
        }

        .kop-surat {
            text-align: center;
            border-bottom: 3px double black;
            padding-bottom: 12px;
            margin-bottom: 25px;
        }

        .kop-surat h1 {
            margin: 0;
            font-size: 26px;
            text-transform: uppercase;
            color: #be185d;
            letter-spacing: 1px;
        }

        .kop-surat h2 {
            margin: 5px 0 2px 0;
            font-size: 16px;
            font-weight: bold;
        }

        .kop-surat p {
            margin: 0;
            font-size: 12px;
            font-style: italic;
            color: #475569;
        }

        .judul-dokumen {
            text-align: center;
            margin-bottom: 20px;
        }

        .judul-dokumen h3 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 12px;
        }

        th, td {
            border: 1px solid black;
            padding: 7px 8px;
        }

        th {
            background-color: #fbcfe8;
            text-align: center;
            font-weight: bold;
        }

        .ttd-container {
            width: 100%;
            margin-top: 35px;
        }

        .ttd-box {
            float: right;
            text-align: center;
            width: 260px;
            font-size: 14px;
        }

        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 75px;
        }

        @media print {
            @page {
                margin: 1.5cm;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body onload="window.print()">

<div class="kop-surat">
    <h1>Zaida Florist</h1>
    <h2>Pusat Rangkaian Bunga & Buket Premium</h2>
    <p>Kawasan Cikunir, Kota Bekasi, Jawa Barat</p>
</div>

<?php if ($jenis == 'data_bunga'): ?>

    <div class="judul-dokumen">
        <h3>Laporan Data Bunga</h3>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Bunga</th>
            <th>Keterangan / Jenis</th>
            <th>Harga</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM tb_bunga ORDER BY kode_bunga ASC");

        while ($d = mysqli_fetch_assoc($query)):
        ?>
        <tr>
            <td align="center"><?= $no++ ?></td>
            <td align="center"><?= htmlspecialchars($d['kode_bunga']) ?></td>
            <td><?= htmlspecialchars($d['nama_bunga']) ?></td>
            <td><?= htmlspecialchars($d['jenis_bunga']) ?></td>
            <td align="center">Rp <?= htmlspecialchars($d['harga']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="ttd-container">
        <div class="ttd-box">
            <p><?= $tanggal_cetak ?></p>
            <p>Pemilik Zaida Florist,</p>
            <div class="ttd-nama">Zaida</div>
            <p style="font-size:12px; margin-top:4px;">Pemilik</p>
        </div>
        <div style="clear:both;"></div>
    </div>

<?php endif; ?>