<?php
session_start();
session_unset();
session_destroy();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Logout</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
Swal.fire({
  icon: 'success',
  title: 'Logout berhasil!',
  text: 'Sampai jumpa.',
  showConfirmButton: false,
  timer: 1400,
  timerProgressBar: true
}).then(() => {
  window.location.href = 'login.php';
});
</script>

</body>
</html>