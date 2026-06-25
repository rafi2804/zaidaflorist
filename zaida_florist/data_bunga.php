<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Hapus data bunga
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    mysqli_query($koneksi, "DELETE FROM tb_bunga WHERE id_bunga='$id'");

    $_SESSION['notifikasi'] = "Data bunga berhasil dihapus!";
    header("Location: data_bunga.php");
    exit;
}

// Tambah / Edit data bunga
if (isset($_POST['simpan'])) {
    $id    = (int) ($_POST['id_bunga'] ?? 0);
    $kode  = mysqli_real_escape_string($koneksi, $_POST['kode_bunga']);
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_bunga']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_bunga']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);

    if ($id == 0) {
        mysqli_query($koneksi, "INSERT INTO tb_bunga 
            (kode_bunga, nama_bunga, jenis_bunga, harga, nilai_akhir) 
            VALUES 
            ('$kode', '$nama', '$jenis', '$harga', 0)
        ");

        $_SESSION['notifikasi'] = "Data bunga berhasil ditambahkan!";
    } else {
        mysqli_query($koneksi, "UPDATE tb_bunga SET 
            kode_bunga='$kode',
            nama_bunga='$nama',
            jenis_bunga='$jenis',
            harga='$harga'
            WHERE id_bunga='$id'
        ");

        $_SESSION['notifikasi'] = "Data bunga berhasil diperbarui!";
    }

    header("Location: data_bunga.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Bunga - Zaida Florist</title>

    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        .grid-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
        }

        .content-card {
            background: white;
            padding: 30px;
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(157, 23, 77, 0.12);
            border: 1px solid rgba(244, 114, 182, 0.18);
        }

        .content-card h3 {
            margin-top: 0;
            color: #be185d;
            border-bottom: 1px dashed #f3c6dc;
            padding-bottom: 14px;
            margin-bottom: 18px;
            font-weight: 800;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            margin-bottom: 6px;
            color: #475569;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e9c5d8;
            border-radius: 12px;
            font-family: 'Mulish', sans-serif;
            box-sizing: border-box;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #db2777;
            box-shadow: 0 0 0 4px rgba(219,39,119,.12);
        }

        .btn-submit {
            background: linear-gradient(135deg, #db2777, #be185d);
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 800;
            box-shadow: 0 8px 18px rgba(219,39,119,.22);
        }

        .btn-batal {
            background: #94a3b8;
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 800;
            text-decoration: none;
            display: inline-block;
            margin-left: 5px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
            margin-top: 15px;
            font-size: 14px;
        }

        table th {
            background: linear-gradient(135deg, #db2777, #be185d);
            color: white;
            padding: 14px;
            text-align: left;
            font-weight: 800;
        }

        table th:first-child {
            border-radius: 14px 0 0 14px;
        }

        table th:last-child {
            border-radius: 0 14px 14px 0;
        }

        table td {
            background: white;
            padding: 14px;
            border-bottom: 1px solid #f7d8e7;
            vertical-align: middle;
        }

        table tr:hover td {
            background: #fff7fb;
        }

        .btn-edit {
            background: #0284c7;
            color: white;
            padding: 8px 10px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 5px;
        }

        .btn-hapus {
            background: #ef4444;
            color: white;
            padding: 8px 10px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            display: inline-block;
        }

        @media (max-width: 900px) {
            .grid-container {
                grid-template-columns: 1fr;
            }

            .main-content {
                margin-left: 230px;
                width: calc(100% - 230px);
                padding: 28px;
            }
        }
    </style>
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <header>
        <h1><i class="fa-solid fa-leaf"></i> Kelola Data Alternatif Bunga</h1>
    </header>

    <div class="grid-container">
        <div class="content-card">
            <h3 id="form_title">Tambah Bunga Baru</h3>

            <form method="POST">
                <input type="hidden" name="id_bunga" id="id_bunga">

                <div class="form-group">
                    <label>Kode Bunga</label>
                    <input type="text" name="kode_bunga" id="kode_bunga" required placeholder="Contoh: A1">
                </div>

                <div class="form-group">
                    <label>Nama Bunga</label>
                    <input type="text" name="nama_bunga" id="nama_bunga" required placeholder="Contoh: Buket Mawar Pink">
                </div>

                <div class="form-group">
                    <label>Keterangan / Jenis Warna</label>
                    <textarea name="jenis_bunga" id="jenis_bunga" rows="3" required placeholder="Contoh: Mawar pink, baby breath, wrapping premium"></textarea>
                </div>

                <div class="form-group">
                    <label>Harga Estimasi</label>
                    <input type="text" name="harga" id="harga" required placeholder="Contoh: 150000">
                </div>

                <button type="submit" name="simpan" id="btn_simpan" class="btn-submit">
                    Simpan Data
                </button>

                <a href="data_bunga.php" class="btn-batal">
                    Batal
                </a>
            </form>
        </div>

        <div class="content-card">
            <h3>Daftar Bunga</h3>

            <table>
                <tr>
                    <th>Kode</th>
                    <th>Nama Bunga</th>
                    <th>Keterangan</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM tb_bunga ORDER BY kode_bunga ASC");

                while ($data = mysqli_fetch_assoc($query)):
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($data['kode_bunga']) ?></strong></td>
                    <td><?= htmlspecialchars($data['nama_bunga']) ?></td>
                    <td><?= htmlspecialchars($data['jenis_bunga']) ?></td>
                    <td>Rp <?= htmlspecialchars($data['harga']) ?></td>
                    <td>
                        <button class="btn-edit" onclick="editData(
                            '<?= $data['id_bunga'] ?>',
                            '<?= htmlspecialchars($data['kode_bunga'], ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($data['nama_bunga'], ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($data['jenis_bunga'], ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($data['harga'], ENT_QUOTES) ?>'
                        )">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </button>

                        <br>

                        <a href="?hapus=<?= $data['id_bunga'] ?>" 
                           class="btn-hapus"
                           onclick="return confirm('Yakin ingin menghapus data bunga ini?')">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['notifikasi'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= $_SESSION['notifikasi']; ?>',
    timer: 1800,
    showConfirmButton: false
});
</script>
<?php unset($_SESSION['notifikasi']); endif; ?>

<script>
function editData(id, kode, nama, jenis, harga) {
    document.getElementById('id_bunga').value = id;
    document.getElementById('kode_bunga').value = kode;
    document.getElementById('nama_bunga').value = nama;
    document.getElementById('jenis_bunga').value = jenis;
    document.getElementById('harga').value = harga;

    document.getElementById('form_title').innerHTML = 'Edit Data Bunga';
    document.getElementById('btn_simpan').innerHTML = 'Update Data';

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}
</script>

</body>
</html>