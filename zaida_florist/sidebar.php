<?php
$halaman_sekarang = basename($_SERVER['PHP_SELF']);

$is_kriteria_active = in_array($halaman_sekarang, [
    'data_kriteria.php',
    'perbandingan_kriteria.php',
    'hitung_kriteria.php'
]);
?>

<link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root {
        --pink: #db2777;
        --pink-dark: #9d174d;
        --pink-soft: #fce7f3;
        --pink-light: #fbcfe8;
        --white: #ffffff;
        --text: #1e293b;
        --muted: #64748b;
        --border: #f3d1e3;
        --shadow: 0 10px 30px rgba(157, 23, 77, 0.12);
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Mulish', sans-serif !important;
        margin: 0 !important;
        background: linear-gradient(135deg, #fff7fb 0%, #fdf2f8 45%, #fff 100%) !important;
        color: var(--text);
    }

    .sidebar {
        width: 280px !important;
        height: 100vh !important;
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        background: linear-gradient(180deg, #be185d 0%, #9d174d 100%) !important;
        color: white !important;
        overflow-y: auto !important;
        box-shadow: 8px 0 28px rgba(157, 23, 77, 0.25) !important;
        z-index: 999 !important;
        padding-bottom: 25px;
    }

    /* HEADER LOGO DI ATAS TULISAN */
    .sidebar-header {
        padding: 28px 18px 24px !important;
        border-bottom: 1px solid rgba(255,255,255,0.18);
        background: rgba(255,255,255,0.06) !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 10px !important;
        text-align: center !important;
    }

    .logo-box {
        width: 95px;
        height: 95px;
        background: transparent;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: none;
        overflow: hidden;
    }

    .logo-box img {
        width: 93px;
        height: 93px;
        object-fit: contain;
        display: block;
    }

    .brand-text h2 {
        margin: 0 !important;
        font-size: 20px !important;
        font-weight: 800 !important;
        letter-spacing: 1px;
        color: white !important;
        line-height: 1.15;
        text-align: center;
    }

    .brand-text p {
        margin: 6px 0 0;
        font-size: 12px;
        color: #fbcfe8;
        font-weight: 600;
        text-align: center;
    }

    .sidebar-menu {
        padding: 18px 14px;
    }

    .sidebar a,
    .dropdown-btn {
        width: 100%;
        display: flex !important;
        align-items: center;
        gap: 12px;
        padding: 13px 16px !important;
        margin-bottom: 8px;
        border-radius: 14px;
        color: #ffe4f1 !important;
        text-decoration: none !important;
        font-size: 15px !important;
        font-weight: 700;
        border: none;
        background: transparent;
        cursor: pointer;
        transition: all .22s ease;
        font-family: 'Mulish', sans-serif;
        text-align: left;
    }

    .sidebar a i,
    .dropdown-btn i {
        width: 20px;
        text-align: center;
        font-size: 15px;
    }

    .sidebar a:hover,
    .sidebar a.active,
    .dropdown-btn:hover,
    .dropdown-btn.active-dropdown {
        background: rgba(255,255,255,0.16) !important;
        color: white !important;
        transform: translateX(4px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.08);
    }

    .dropdown-btn .caret {
        margin-left: auto;
        transition: transform .2s ease;
    }

    .dropdown-btn.active-dropdown .caret {
        transform: rotate(180deg);
    }

    .dropdown-container {
        display: none;
        margin: 0 0 10px 0;
        padding: 6px 0 6px 18px;
        border-left: 1px solid rgba(255,255,255,0.18);
    }

    .dropdown-container a {
        padding: 10px 14px !important;
        margin-bottom: 5px;
        font-size: 13px !important;
        border-radius: 12px;
        color: #ffd9ea !important;
        background: transparent !important;
    }

    .dropdown-container a:hover,
    .dropdown-container a.active {
        background: rgba(255,255,255,0.15) !important;
        color: white !important;
    }

    .logout-link {
        margin-top: 18px !important;
        background: rgba(239, 68, 68, 0.14) !important;
        color: #fecaca !important;
    }

    .logout-link:hover {
        background: rgba(239, 68, 68, 0.25) !important;
        color: white !important;
    }

    .main-content {
        margin-left: 280px !important;
        padding: 38px 44px !important;
        min-height: 100vh;
        width: calc(100% - 280px) !important;
    }

    header {
        border-bottom: 1px solid #f3c6dc !important;
        padding-bottom: 18px !important;
        margin-bottom: 28px !important;
    }

    header h1 {
        margin: 0 !important;
        color: #9d174d !important;
        font-size: 30px !important;
        font-weight: 800 !important;
        letter-spacing: -0.5px;
    }

    .content-card {
        background: rgba(255,255,255,0.95) !important;
        border: 1px solid rgba(244, 114, 182, 0.18) !important;
        border-radius: 22px !important;
        box-shadow: var(--shadow) !important;
        padding: 28px !important;
    }

    .content-card h3 {
        color: #be185d !important;
        font-size: 18px;
        font-weight: 800;
        border-bottom: 1px dashed #f3c6dc !important;
        padding-bottom: 14px !important;
        margin-bottom: 18px !important;
    }

    .grid-container {
        gap: 28px !important;
    }

    input,
    textarea,
    select {
        border-radius: 12px !important;
        border: 1px solid #e9c5d8 !important;
        padding: 12px 14px !important;
        outline: none !important;
        transition: .2s;
    }

    input:focus,
    textarea:focus,
    select:focus {
        border-color: #db2777 !important;
        box-shadow: 0 0 0 4px rgba(219,39,119,.12) !important;
    }

    .btn-submit {
        background: linear-gradient(135deg, #db2777, #be185d) !important;
        border-radius: 12px !important;
        padding: 11px 18px !important;
        box-shadow: 0 8px 18px rgba(219,39,119,.22);
    }

    .btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 22px rgba(219,39,119,.28);
    }

    .btn-batal {
        background: #94a3b8 !important;
        border-radius: 12px !important;
        padding: 11px 18px !important;
    }

    .btn-small {
        background: #0284c7 !important;
        color: white !important;
        border-radius: 10px !important;
        padding: 8px 10px !important;
        display: inline-block;
        margin-bottom: 4px;
    }

    .btn-danger {
        background: #ef4444 !important;
        color: white !important;
        border-radius: 10px !important;
        padding: 8px 10px !important;
        display: inline-block;
    }

    table {
        border-collapse: separate !important;
        border-spacing: 0 8px !important;
        width: 100% !important;
        font-size: 14px !important;
    }

    table th {
        background: linear-gradient(135deg, #db2777, #be185d) !important;
        color: white !important;
        padding: 14px !important;
        font-weight: 800 !important;
    }

    table th:first-child {
        border-radius: 14px 0 0 14px;
    }

    table th:last-child {
        border-radius: 0 14px 14px 0;
    }

    table td {
        background: white !important;
        padding: 14px !important;
        border-bottom: 1px solid #f7d8e7 !important;
        vertical-align: middle;
    }

    table tr:hover td {
        background: #fff7fb !important;
    }

    .badge {
        background: #fce7f3 !important;
        color: #be185d !important;
        padding: 6px 10px !important;
        border-radius: 999px !important;
        font-weight: 800 !important;
    }

    @media (max-width: 900px) {
        .sidebar {
            width: 230px !important;
        }

        .main-content {
            margin-left: 230px !important;
            width: calc(100% - 230px) !important;
            padding: 28px !important;
        }

        .grid-container {
            grid-template-columns: 1fr !important;
        }

        .logo-box {
            width: 80px;
            height: 80px;
        }

        .logo-box img {
            width: 80px;
            height: 80px;
        }

        .brand-text h2 {
            font-size: 17px !important;
        }

        .brand-text p {
            font-size: 10px;
        }
    }
</style>

<div class="sidebar">
    <div class="sidebar-header">
        <div class="logo-box">
            <img src="zaidalogo.png" alt="Logo Zaida Florist">
        </div>

        <div class="brand-text">
            <h2>ZAIDA FLORIST</h2>
            <p>SPK Pemilihan Bunga</p>
        </div>
    </div>

    <div class="sidebar-menu">
        <a href="index.php" class="<?= $halaman_sekarang == 'index.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard</span>
        </a>

        <button class="dropdown-btn <?= $is_kriteria_active ? 'active-dropdown' : '' ?>" type="button">
            <i class="fa-solid fa-list-check"></i>
            <span>Kelola Kriteria</span>
            <i class="fa-solid fa-chevron-down caret"></i>
        </button>

        <div class="dropdown-container" style="<?= $is_kriteria_active ? 'display:block;' : '' ?>">
            <a href="data_kriteria.php" class="<?= $halaman_sekarang == 'data_kriteria.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-circle-dot"></i>
                <span>Data Kriteria</span>
            </a>

            <a href="perbandingan_kriteria.php" class="<?= $halaman_sekarang == 'perbandingan_kriteria.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-circle-dot"></i>
                <span>Nilai Perbandingan</span>
            </a>

            <a href="hitung_kriteria.php" class="<?= $halaman_sekarang == 'hitung_kriteria.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-circle-dot"></i>
                <span>Bobot Kriteria</span>
            </a>
        </div>

        <a href="data_bunga.php" class="<?= $halaman_sekarang == 'data_bunga.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-leaf"></i>
            <span>Data Bunga</span>
        </a>

        <a href="input_nilai.php" class="<?= $halaman_sekarang == 'input_nilai.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-pen-to-square"></i>
            <span>Input Nilai</span>
        </a>

        <a href="ranking.php" class="<?= $halaman_sekarang == 'ranking.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-trophy"></i>
            <span>Hasil Ranking</span>
        </a>

        <a href="laporan.php" class="<?= $halaman_sekarang == 'laporan.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-print"></i>
            <span>Laporan Cetak</span>
        </a>

        <a href="javascript:void(0)" onclick="konfirmasiLogout()" class="logout-link">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Keluar</span>
        </a>
    </div>
</div>

<script>
    const dropdownBtn = document.querySelector(".dropdown-btn");
    const dropdownContainer = document.querySelector(".dropdown-container");

    if (dropdownBtn && dropdownContainer) {
        dropdownBtn.addEventListener("click", function() {
            this.classList.toggle("active-dropdown");

            if (dropdownContainer.style.display === "block") {
                dropdownContainer.style.display = "none";
            } else {
                dropdownContainer.style.display = "block";
            }
        });
    }

    function konfirmasiLogout() {
        Swal.fire({
            title: 'Keluar dari Sistem?',
            text: 'Pastikan data sudah tersimpan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#db2777',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Keluar',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = 'logout.php';
            }
        });
    }
</script>