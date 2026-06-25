<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

if (isset($_POST['submit_nilai'])) {
    $id_bunga = $_POST['id_bunga'];
    foreach ($_POST['nilai'] as $id_kriteria => $nilai) {
        $cek = mysqli_query($koneksi, "SELECT * FROM tb_penilaian WHERE id_bunga='$id_bunga' AND id_kriteria='$id_kriteria'");
        if (mysqli_num_rows($cek) > 0) {
            mysqli_query($koneksi, "UPDATE tb_penilaian SET nilai='$nilai' WHERE id_bunga='$id_bunga' AND id_kriteria='$id_kriteria'");
        } else {
            mysqli_query($koneksi, "INSERT INTO tb_penilaian (id_bunga, id_kriteria, nilai) VALUES ('$id_bunga', '$id_kriteria', '$nilai')");
        }
    }
    $_SESSION['notifikasi'] = "Nilai berhasil disimpan!"; header("Location: input_nilai.php?id_bunga=$id_bunga"); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Nilai - Zaida Florist</title>
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Mulish', sans-serif; margin: 0; display: flex; background-color: #fdf2f8; color: #1e293b; }
        .sidebar { width: 260px; background-color: #db2777; color: white; height: 100vh; position: fixed;}
        .sidebar-header { padding: 30px 20px; text-align: center; background-color: #be185d; }
        .sidebar-header i { font-size: 40px; margin-bottom: 10px; color: #fbcfe8; }
        .sidebar a { display: block; color: #fbcfe8; padding: 15px 25px; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background-color: #9d174d; color: white; border-left: 4px solid #f9a8d4; }
        .main-content { margin-left: 260px; padding: 40px; width: 100%; }
        header { border-bottom: 2px solid #fbcfe8; padding-bottom: 15px; margin-bottom: 30px; }
        header h1 { margin: 0; color: #9d174d; font-size: 28px; }
        .content-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .content-card h3 { margin-top: 0; color: #db2777; border-bottom: 2px dashed #e2e8f0; padding-bottom: 10px; }
        .form-group select, .form-group input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;}
        .btn-submit { background: #db2777; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table th { background-color: #db2777; color: white; padding: 12px; text-align: center; }
        table td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: center; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <header><h1><i class="fa-solid fa-pen-to-square"></i> Input Nilai Bunga</h1></header>
        <div class="content-card">
            <h3>Pilih Alternatif Bunga</h3>
            <form method="GET">
                <select name="id_bunga" class="form-group" onchange="this.form.submit()" style="padding:10px; width:100%;">
                    <option value="">-- Pilih Bunga --</option>
                    <?php
                    $supps = mysqli_query($koneksi, "SELECT * FROM tb_bunga");
                    while ($s = mysqli_fetch_array($supps)) {
                        $sel = (isset($_GET['id_bunga']) && $_GET['id_bunga'] == $s['id_bunga']) ? 'selected' : '';
                        echo "<option value='".$s['id_bunga']."' $sel>".$s['nama_bunga']."</option>";
                    }
                    ?>
                </select>
            </form>
        </div>
        <?php if (isset($_GET['id_bunga']) && $_GET['id_bunga'] != ""): ?>
        <div class="content-card">
            <form method="POST">
                <input type="hidden" name="id_bunga" value="<?php echo $_GET['id_bunga']; ?>">
                <table>
                    <tr><th>Kriteria</th><th>Nilai (0-100)</th></tr>
                    <?php
                    $krits = mysqli_query($koneksi, "SELECT * FROM tb_kriteria");
                    while ($k = mysqli_fetch_array($krits)) {
                        $val = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai FROM tb_penilaian WHERE id_bunga='".$_GET['id_bunga']."' AND id_kriteria='".$k['id_kriteria']."'"));
                        $nilai = $val ? $val['nilai'] : '';
                        echo "<tr><td style='text-align:left;'>".$k['nama_kriteria']."</td><td><input type='number' name='nilai[".$k['id_kriteria']."]' value='$nilai' required></td></tr>";
                    }
                    ?>
                </table><br>
                <button type="submit" name="submit_nilai" class="btn-submit">Simpan Penilaian</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>