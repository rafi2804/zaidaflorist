<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM tb_kriteria WHERE id_kriteria='$id'");
    $_SESSION['notifikasi'] = "Data kriteria berhasil dihapus!";
    header("Location: data_kriteria.php"); exit;
}

if (isset($_POST['simpan'])) {
    $id = (int) ($_POST['id_kriteria'] ?? 0);
    $kode = mysqli_real_escape_string($koneksi, $_POST['kode_kriteria']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kriteria']);

    if ($id == 0) {
        mysqli_query($koneksi, "INSERT INTO tb_kriteria (kode_kriteria, nama_kriteria, bobot_kriteria) VALUES ('$kode','$nama',0)");
        $_SESSION['notifikasi'] = "Kriteria baru berhasil ditambahkan!";
    } else {
        mysqli_query($koneksi, "UPDATE tb_kriteria SET kode_kriteria='$kode', nama_kriteria='$nama' WHERE id_kriteria='$id'");
        $_SESSION['notifikasi'] = "Data kriteria berhasil diperbarui!";
    }

    header("Location: data_kriteria.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Kriteria - Zaida Florist</title>

<link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{font-family:'Mulish',sans-serif;margin:0;display:flex;background:#fdf2f8;color:#1e293b}
.main-content{margin-left:260px;padding:40px;width:100%}
header{border-bottom:2px solid #fbcfe8;padding-bottom:15px;margin-bottom:30px}
header h1{margin:0;color:#9d174d;font-size:28px}
.grid-container{display:grid;grid-template-columns:1fr 2fr;gap:30px}
.content-card{background:#fff;padding:30px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,.05);margin-bottom:30px}
.content-card h3{margin-top:0;color:#db2777;border-bottom:2px dashed #fce7f3;padding-bottom:10px}
.form-group{margin-bottom:15px}
.form-group label{display:block;font-weight:bold;margin-bottom:5px;color:#475569}
.form-group input{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;font-family:'Mulish';box-sizing:border-box}
.btn-submit{background:#db2777;color:#fff;padding:10px 20px;border:none;border-radius:6px;cursor:pointer;font-weight:bold;text-decoration:none;display:inline-block}
.btn-batal{background:#94a3b8;color:#fff;padding:10px 20px;border:none;border-radius:6px;cursor:pointer;font-weight:bold;text-decoration:none;display:inline-block}
.btn-small{background:#0284c7;color:#fff;padding:6px 10px;border:none;border-radius:6px;text-decoration:none;cursor:pointer}
.btn-danger{background:#ef4444;color:#fff;padding:6px 10px;border-radius:6px;text-decoration:none}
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
    <h1><i class="fa-solid fa-list-check"></i> Kelola Data Kriteria</h1>
</header>

<div class="grid-container">
    <div class="content-card">
        <h3 id="form_title">Tambah Kriteria</h3>

        <form method="POST">
            <input type="hidden" name="id_kriteria" id="id_kriteria">

            <div class="form-group">
                <label>Kode Kriteria</label>
                <input type="text" name="kode_kriteria" id="kode_kriteria" required placeholder="Contoh: C1">
            </div>

            <div class="form-group">
                <label>Nama Kriteria</label>
                <input type="text" name="nama_kriteria" id="nama_kriteria" required placeholder="Contoh: Harga">
            </div>

            <button type="submit" name="simpan" class="btn-submit" id="btn_simpan">Simpan Data</button>
            <a class="btn-batal" href="data_kriteria.php">Batal</a>
        </form>
    </div>

    <div class="content-card">
        <h3>Daftar Kriteria</h3>

        <table>
            <tr>
                <th>Kode</th>
                <th>Nama Kriteria</th>
                <th>Bobot</th>
                <th>Aksi</th>
            </tr>

            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM tb_kriteria ORDER BY kode_kriteria ASC");
            while ($d = mysqli_fetch_assoc($q)):
            ?>
            <tr>
                <td><strong><?= htmlspecialchars($d['kode_kriteria']) ?></strong></td>
                <td><?= htmlspecialchars($d['nama_kriteria']) ?></td>
                <td>
                    <span class="badge"><?= number_format((float)$d['bobot_kriteria'], 4, ',', '.') ?></span>
                </td>
                <td>
                    <button class="btn-small" onclick="editData(
                        '<?= $d['id_kriteria'] ?>',
                        '<?= htmlspecialchars($d['kode_kriteria'], ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($d['nama_kriteria'], ENT_QUOTES) ?>'
                    )">
                        <i class="fa-solid fa-pen"></i> Edit
                    </button>

                    <a class="btn-danger" onclick="return confirm('Hapus data ini?')" href="?hapus=<?= $d['id_kriteria'] ?>">
                        <i class="fa-solid fa-trash"></i> Hapus
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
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

<script>
function editData(id, kode, nama) {
    document.getElementById('id_kriteria').value = id;
    document.getElementById('kode_kriteria').value = kode;
    document.getElementById('nama_kriteria').value = nama;
    document.getElementById('form_title').innerHTML = 'Edit Kriteria';
    document.getElementById('btn_simpan').innerHTML = 'Update Data';
    window.scrollTo({top:0, behavior:'smooth'});
}
</script>

</div>
</body>
</html>