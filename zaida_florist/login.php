<?php
session_start();
include 'koneksi.php';

// Kalau sudah login, langsung masuk dashboard
if (isset($_SESSION['username'])) {
  header("Location: index.php");
  exit;
}

$status_login = ""; // sukses / gagal

if (isset($_POST['login'])) {
  $username = mysqli_real_escape_string($koneksi, $_POST['username']);
  $password = mysqli_real_escape_string($koneksi, $_POST['password']);

  // SESUAI STRUKTUR TABEL KAMU: tb_pengguna
  $q = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE username='$username' AND password='$password' LIMIT 1");

  if (mysqli_num_rows($q) > 0) {
    $data = mysqli_fetch_assoc($q);

    $_SESSION['id_pengguna']  = $data['id_pengguna'];
    $_SESSION['username']     = $data['username'];
    $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
    $_SESSION['level']        = $data['level'];

    $status_login = "sukses";
  } else {
    $status_login = "gagal";
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Zaida Florist</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root{
      --pink:#db2777;
      --pink2:#be185d;
      --border:#e2e8f0;
      --text:#0f172a;
      --muted:#64748b;
    }
    *{box-sizing:border-box;margin:0;padding:0}

    body{
      font-family:'Poppins',sans-serif;
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:18px;
      background:
        linear-gradient(rgba(15, 23, 42, 0.35), rgba(219, 39, 119, 0.35)),
        url('https://images.unsplash.com/photo-1563241527-3004b7be0ffd?q=80&w=2069&auto=format&fit=crop')
        center/cover no-repeat;
    }

    .card{
      width: 380px;
      max-width: 92vw;
      background: rgba(255,255,255,.92);
      border-radius: 18px;
      box-shadow: 0 22px 50px rgba(0,0,0,.28);
      padding: 22px 22px 16px;
      backdrop-filter: blur(4px);
      animation: fadeIn .6s ease-out;
    }

    .brand{ text-align:center; padding: 4px 8px 14px; }
    .brand img{
      width: 90px; /* ubah 70px kalau mau lebih kecil */
      height:auto;
      display:block;
      margin: 0 auto 10px;
      opacity:.95;
      filter: drop-shadow(0 0 10px rgba(0,0,0,.08));
    }
    .brand h1{
      font-size: 18px;
      letter-spacing: .8px;
      color: var(--pink2);
      font-weight: 900;
      margin-bottom: 6px;
    }
    .brand p{
      font-size: 10.8px;
      color: #475569;
      line-height: 1.45;
    }

    .form-group{ margin-top: 12px; }
    .form-group label{
      display:block;
      font-size: 11px;
      font-weight: 900;
      color: #475569;
      text-transform: uppercase;
      letter-spacing: .6px;
      margin-bottom: 8px;
    }

    .input-wrap{ position:relative; }
    .input-wrap i{
      position:absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color:#94a3b8;
      font-size: 16px;
      pointer-events:none;
      transition:.2s;
    }

    .form-control{
      width:100%;
      padding: 12px 14px 12px 42px;
      border: 1.8px solid var(--border);
      border-radius: 10px;
      background: #fff;
      outline:none;
      transition: .2s;
      font-size: 14px;
      color: var(--text);
    }
    .input-wrap:focus-within i{ color: var(--pink); }
    .form-control:focus{
      border-color: var(--pink);
      box-shadow: 0 0 0 4px rgba(219,39,119,.12);
    }

    .row-actions{
      display:flex;
      justify-content:flex-end;
      margin-top: 8px;
    }
    .forgot{
      font-size: 12px;
      font-weight: 900;
      color: var(--pink2);
      text-decoration: none;
    }
    .forgot:hover{ text-decoration: underline; }

    .btn{
      width:100%;
      border:none;
      border-radius: 10px;
      padding: 12px 14px;
      margin-top: 14px;
      background: linear-gradient(135deg, var(--pink), var(--pink2));
      color:#fff;
      font-weight: 900;
      cursor:pointer;
      transition: .2s;
      letter-spacing:.3px;
    }
    .btn:hover{
      transform: translateY(-1px);
      box-shadow: 0 12px 18px rgba(219,39,119,.30);
    }

    .footer{
      text-align:center;
      font-size: 11px;
      color: var(--muted);
      margin-top: 14px;
      padding-top: 12px;
      border-top: 1px solid rgba(226,232,240,.9);
    }
    .footer i{ color: var(--pink2); }

    @keyframes fadeIn{
      from{opacity:0; transform: translateY(10px)}
      to{opacity:1; transform: translateY(0)}
    }
  </style>
</head>
<body>

  <div class="card">
    <div class="brand">
      <!-- logo sesuai permintaan -->
      <img src="zaidalogo.png" alt="Logo Zaida Florist">
      <h1>ZAIDA FLORIST</h1>
      <p>
        Sistem Pendukung Keputusan Pemilihan Bunga<br>
        Metode AHP
      </p>
    </div>

    <form method="POST" action="">
      <div class="form-group">
        <label>Username</label>
        <div class="input-wrap">
          <i class="fa-solid fa-user"></i>
          <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
        </div>
      </div>

      <div class="form-group">
        <label>Password</label>
        <div class="input-wrap">
          <i class="fa-solid fa-lock"></i>
          <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <div class="row-actions">
          <a class="forgot" href="lupa_password.php">Lupa password?</a>
        </div>
      </div>

      <button type="submit" name="login" class="btn">MASUK</button>
    </form>

    <div class="footer">
      <i class=></i> 🌸 Khusus Admin Zaida 🌸
    </div>
  </div>

<?php if ($status_login == "sukses") : ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Akses Diterima!',
  showConfirmButton: false,
  timer: 1200
}).then(() => window.location = 'index.php');
</script>
<?php elseif ($status_login == "gagal") : ?>
<script>
Swal.fire({
  icon: 'error',
  title: 'Gagal!',
  text: 'Username atau Password salah.',
  confirmButtonColor: '#db2777'
});
</script>
<?php endif; ?>

</body>
</html>