<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

$kriteria = [];
$q = mysqli_query($koneksi,"SELECT * FROM tb_kriteria ORDER BY kode_kriteria ASC");
while($d = mysqli_fetch_assoc($q)) {
    $kriteria[] = $d;
}

$n = count($kriteria);

function nilai_pair($koneksi, $a, $b) {
    if($a == $b) return 1;

    $q = mysqli_query($koneksi,"SELECT nilai FROM tb_perbandingan WHERE kriteria_1='$a' AND kriteria_2='$b' LIMIT 1");
    if($q && mysqli_num_rows($q)>0) {
        return (float)mysqli_fetch_assoc($q)['nilai'];
    }

    $q = mysqli_query($koneksi,"SELECT nilai FROM tb_perbandingan WHERE kriteria_1='$b' AND kriteria_2='$a' LIMIT 1");
    if($q && mysqli_num_rows($q)>0) {
        $v = (float)mysqli_fetch_assoc($q)['nilai'];
        return $v == 0 ? 1 : (1/$v);
    }

    return 1;
}

$matrix = [];
$colsum = array_fill(0, max($n,1), 0);
$normal = [];
$bobot = [];
$lambda = 0;
$ci = 0;
$cr = 0;

if($n > 0) {
    for($i=0; $i<$n; $i++) {
        for($j=0; $j<$n; $j++) {
            $matrix[$i][$j] = nilai_pair($koneksi, $kriteria[$i]['id_kriteria'], $kriteria[$j]['id_kriteria']);
            $colsum[$j] += $matrix[$i][$j];
        }
    }

    for($i=0; $i<$n; $i++) {
        $sumrow = 0;

        for($j=0; $j<$n; $j++) {
            $normal[$i][$j] = $colsum[$j] == 0 ? 0 : $matrix[$i][$j] / $colsum[$j];
            $sumrow += $normal[$i][$j];
        }

        $bobot[$i] = $n == 0 ? 0 : $sumrow / $n;

        mysqli_query($koneksi,"UPDATE tb_kriteria SET bobot_kriteria='".$bobot[$i]."' WHERE id_kriteria='".$kriteria[$i]['id_kriteria']."'");
    }

    for($j=0; $j<$n; $j++) {
        $lambda += $colsum[$j] * ($bobot[$j] ?? 0);
    }

    $ci = $n > 1 ? ($lambda - $n) / ($n - 1) : 0;

    $ri_list = [0, 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];
    $ri = $ri_list[$n-1] ?? 1.49;
    $cr = $ri == 0 ? 0 : $ci / $ri;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hitung Kriteria - Zaida Florist</title>

<link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body{font-family:'Mulish',sans-serif;margin:0;display:flex;background:#fdf2f8;color:#1e293b}
.main-content{margin-left:260px;padding:40px;width:100%}
header{border-bottom:2px solid #fbcfe8;padding-bottom:15px;margin-bottom:30px}
header h1{margin:0;color:#9d174d;font-size:28px}
.content-card{background:#fff;padding:30px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,.05);margin-bottom:30px}
.alert{padding:12px;border-radius:8px;background:#fce7f3;color:#9d174d;margin-bottom:16px}
.btn-submit{background:#db2777;color:#fff;padding:10px 20px;border:none;border-radius:6px;cursor:pointer;font-weight:bold;text-decoration:none;display:inline-block}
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
    <h1><i class="fa-solid fa-calculator"></i> Hasil Bobot Kriteria AHP</h1>
</header>

<div class="content-card">
<?php if($n < 2): ?>
    <p>Minimal 2 kriteria diperlukan untuk menghitung bobot.</p>
<?php else: ?>

<h3>Matriks Perbandingan</h3>
<table>
    <tr>
        <th>Kriteria</th>
        <?php foreach($kriteria as $k): ?>
            <th><?= htmlspecialchars($k['kode_kriteria']) ?></th>
        <?php endforeach; ?>
    </tr>

    <?php for($i=0; $i<$n; $i++): ?>
    <tr>
        <td><strong><?= htmlspecialchars($kriteria[$i]['kode_kriteria']) ?></strong></td>
        <?php for($j=0; $j<$n; $j++): ?>
            <td><?= number_format($matrix[$i][$j], 3, ',', '.') ?></td>
        <?php endfor; ?>
    </tr>
    <?php endfor; ?>
</table>

<h3>Bobot Prioritas</h3>
<table>
    <tr>
        <th>Kode</th>
        <th>Nama Kriteria</th>
        <th>Bobot</th>
    </tr>

    <?php for($i=0; $i<$n; $i++): ?>
    <tr>
        <td><?= htmlspecialchars($kriteria[$i]['kode_kriteria']) ?></td>
        <td><?= htmlspecialchars($kriteria[$i]['nama_kriteria']) ?></td>
        <td><strong><?= number_format($bobot[$i], 4, ',', '.') ?></strong></td>
    </tr>
    <?php endfor; ?>
</table>

<div class="alert">
    <strong>Uji Konsistensi:</strong>
    λ maks = <?= number_format($lambda, 4, ',', '.') ?>,
    CI = <?= number_format($ci, 4, ',', '.') ?>,
    CR = <?= number_format($cr, 4, ',', '.') ?>.
    <?= $cr <= 0.1 ? 'Perbandingan konsisten.' : 'Perbandingan belum konsisten, cek kembali nilai perbandingan.' ?>
</div>

<a href="ranking.php" class="btn-submit">Lanjut Hasil Ranking</a>

<?php endif; ?>
</div>
</div>
</body>
</html>