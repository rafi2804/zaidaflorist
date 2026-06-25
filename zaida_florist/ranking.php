<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

$kriteria = [];
$qk = mysqli_query($koneksi,"SELECT * FROM tb_kriteria ORDER BY kode_kriteria ASC");
while($k = mysqli_fetch_assoc($qk)) {
    $kriteria[] = $k;
}

$bunga = [];
$qb = mysqli_query($koneksi,"SELECT * FROM tb_bunga ORDER BY kode_bunga ASC");
while($b = mysqli_fetch_assoc($qb)) {
    $bunga[] = $b;
}

$max = [];
foreach($kriteria as $k) {
    $idk = $k['id_kriteria'];
    $r = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT MAX(nilai) AS maks FROM tb_penilaian WHERE id_kriteria='$idk'"));
    $max[$idk] = ($r && $r['maks'] > 0) ? (float)$r['maks'] : 1;
}

$hasil = [];

foreach($bunga as $b) {
    $total = 0;
    $detail = [];

    foreach($kriteria as $k) {
        $idb = $b['id_bunga'];
        $idk = $k['id_kriteria'];

        $r = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT nilai FROM tb_penilaian WHERE id_bunga='$idb' AND id_kriteria='$idk' LIMIT 1"));
        $nilai = $r ? (float)$r['nilai'] : 0;

        $normal = $nilai / $max[$idk];
        $skor = $normal * (float)$k['bobot_kriteria'];

        $detail[$idk] = $nilai;
        $total += $skor;
    }

    mysqli_query($koneksi,"UPDATE tb_bunga SET nilai_akhir='$total' WHERE id_bunga='".$b['id_bunga']."'");

    $b['nilai_akhir'] = $total;
    $b['detail'] = $detail;
    $hasil[] = $b;
}

usort($hasil, function($a, $b) {
    return $b['nilai_akhir'] <=> $a['nilai_akhir'];
});
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ranking - Zaida Florist</title>

<link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body{font-family:'Mulish',sans-serif;margin:0;display:flex;background:#fdf2f8;color:#1e293b}
.main-content{margin-left:260px;padding:40px;width:100%}
header{border-bottom:2px solid #fbcfe8;padding-bottom:15px;margin-bottom:30px}
header h1{margin:0;color:#9d174d;font-size:28px}
.content-card{background:#fff;padding:30px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,.05);margin-bottom:30px}
.alert{padding:12px;border-radius:8px;background:#fce7f3;color:#9d174d;margin-bottom:16px}
.badge{display:inline-block;padding:4px 8px;border-radius:999px;background:#fce7f3;color:#be185d;font-weight:bold}
table{width:100%;border-collapse:collapse;margin-top:15px;font-size:14px}
table th{background:#db2777;color:#fff;padding:12px;text-align:left}
table td{padding:12px;border-bottom:1px solid #e2e8f0}
tr:hover{background:#fff7fb}
</style>
</head>

<body>
<?php include 'sidebar.php'; ?>

<div class="main-content">
<header>
    <h1><i class="fa-solid fa-trophy"></i> Hasil Ranking Bunga</h1>
</header>

<div class="content-card">
    <div class="alert">
        Ranking dihitung dari nilai alternatif yang dinormalisasi lalu dikalikan bobot kriteria AHP.
    </div>

    <?php if(count($kriteria)==0 || count($bunga)==0): ?>
        <p>Data kriteria dan bunga belum lengkap.</p>
    <?php else: ?>

    <table>
        <tr>
            <th>Rank</th>
            <th>Kode</th>
            <th>Nama Bunga</th>
            <?php foreach($kriteria as $k): ?>
                <th><?= htmlspecialchars($k['kode_kriteria']) ?></th>
            <?php endforeach; ?>
            <th>Nilai Akhir</th>
        </tr>

        <?php $rank=1; foreach($hasil as $h): ?>
        <tr>
            <td><strong><?= $rank++ ?></strong></td>
            <td><?= htmlspecialchars($h['kode_bunga']) ?></td>
            <td><?= htmlspecialchars($h['nama_bunga']) ?></td>

            <?php foreach($kriteria as $k): ?>
                <td><?= number_format($h['detail'][$k['id_kriteria']] ?? 0, 2, ',', '.') ?></td>
            <?php endforeach; ?>

            <td>
                <span class="badge"><?= number_format($h['nilai_akhir'], 4, ',', '.') ?></span>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php endif; ?>
</div>
</div>
</body>
</html>