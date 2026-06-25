<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

if(isset($_POST['simpan'])){
    mysqli_query($koneksi,"TRUNCATE TABLE tb_perbandingan");

    if(isset($_POST['nilai'])){
        foreach($_POST['nilai'] as $k1=>$arr){
            foreach($arr as $k2=>$nilai){
                $k1 = (int)$k1;
                $k2 = (int)$k2;
                $nilai = (float)$nilai;

                mysqli_query($koneksi,"INSERT INTO tb_perbandingan (kriteria_1,kriteria_2,nilai) VALUES ('$k1','$k2','$nilai')");
            }
        }
    }

    $_SESSION['notifikasi']='Nilai perbandingan berhasil disimpan!';
    header('Location: perbandingan_kriteria.php'); exit;
}

$kriteria = [];
$q = mysqli_query($koneksi,"SELECT * FROM tb_kriteria ORDER BY kode_kriteria ASC");
while($d = mysqli_fetch_assoc($q)) {
    $kriteria[] = $d;
}

function get_nilai($koneksi, $a, $b) {
    $q = mysqli_query($koneksi,"SELECT nilai FROM tb_perbandingan WHERE kriteria_1='$a' AND kriteria_2='$b' LIMIT 1");
    if($q && mysqli_num_rows($q)>0) {
        return (float)mysqli_fetch_assoc($q)['nilai'];
    }
    return 1;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Perbandingan Kriteria - Zaida Florist</title>

<link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{font-family:'Mulish',sans-serif;margin:0;display:flex;background:#fdf2f8;color:#1e293b}
.main-content{margin-left:260px;padding:40px;width:100%}
header{border-bottom:2px solid #fbcfe8;padding-bottom:15px;margin-bottom:30px}
header h1{margin:0;color:#9d174d;font-size:28px}
.content-card{background:#fff;padding:30px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,.05);margin-bottom:30px}
.alert{padding:12px;border-radius:8px;background:#fce7f3;color:#9d174d;margin-bottom:16px}
.btn-submit{background:#db2777;color:#fff;padding:10px 20px;border:none;border-radius:6px;cursor:pointer;font-weight:bold;text-decoration:none;display:inline-block}
.btn-batal{background:#94a3b8;color:#fff;padding:10px 20px;border:none;border-radius:6px;cursor:pointer;font-weight:bold;text-decoration:none;display:inline-block}
table{width:100%;border-collapse:collapse;margin-top:15px;font-size:14px}
table th{background:#db2777;color:#fff;padding:12px;text-align:left}
table td{padding:12px;border-bottom:1px solid #e2e8f0}
select{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px}
tr:hover{background:#fff7fb}
</style>
</head>

<body>
<?php include 'sidebar.php'; ?>

<div class="main-content">
<header>
    <h1><i class="fa-solid fa-scale-balanced"></i> Nilai Perbandingan Kriteria</h1>
</header>

<div class="content-card">
    <div class="alert">
        <strong>Petunjuk:</strong> Skala AHP: 
        1 = sama penting, 3 = sedikit lebih penting, 5 = lebih penting, 
        7 = sangat penting, 9 = mutlak lebih penting.
    </div>

    <?php if(count($kriteria)<2): ?>
        <p>Minimal masukkan 2 kriteria terlebih dahulu.</p>
    <?php else: ?>

    <form method="POST">
        <table>
            <tr>
                <th>Kriteria 1</th>
                <th>Dibanding Kriteria 2</th>
                <th>Nilai</th>
            </tr>

            <?php for($i=0; $i<count($kriteria); $i++): ?>
                <?php for($j=$i+1; $j<count($kriteria); $j++): ?>
                    <?php
                    $k1 = $kriteria[$i];
                    $k2 = $kriteria[$j];
                    $val = get_nilai($koneksi, $k1['id_kriteria'], $k2['id_kriteria']);
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($k1['kode_kriteria'].' - '.$k1['nama_kriteria']) ?></td>
                        <td><?= htmlspecialchars($k2['kode_kriteria'].' - '.$k2['nama_kriteria']) ?></td>
                        <td>
                            <select name="nilai[<?= $k1['id_kriteria'] ?>][<?= $k2['id_kriteria'] ?>]">
                                <?php for($x=1; $x<=9; $x++): ?>
                                    <option value="<?= $x ?>" <?= $val==$x?'selected':'' ?>><?= $x ?></option>
                                <?php endfor; ?>
                            </select>
                        </td>
                    </tr>
                <?php endfor; ?>
            <?php endfor; ?>
        </table>

        <br>
        <button type="submit" name="simpan" class="btn-submit">Simpan Perbandingan</button>
        <a href="hitung_kriteria.php" class="btn-batal">Lanjut Hitung Bobot</a>
    </form>
    <?php endif; ?>
</div>

<?php if(isset($_SESSION['notifikasi'])): ?>
<script>
Swal.fire({
    icon:'success',
    title:'Berhasil!',
    text:'<?= $_SESSION['notifikasi'] ?>',
    timer:1600,
    showConfirmButton:false
});
</script>
<?php unset($_SESSION['notifikasi']); endif; ?>

</div>
</body>
</html>