<?php
// dashboard.php
session_start();

// Jika belum login, redirect ke login.php
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Ambil username dari session
$username = $_SESSION['username'];
$username_safe = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard AEZY</title>
  <link rel="stylesheet" href="web.css">
</head>
<body>
  <h2 style="text-align:center;margin-top:40px;">Selamat datang, <?php echo $username_safe; ?>!</h2>

  <div style="max-width:800px;margin:20px auto;text-align:center;">
    <p>Ini adalah dashboard sederhana — hanya untuk memenuhi syarat tugas.</p>
    <p>
      <a href="index.php">Lihat Produk</a> |
      <a href="logout.php">Logout</a>
    </p>
  </div>
</body>
</html>
