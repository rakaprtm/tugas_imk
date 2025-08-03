<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - <?= $_SESSION['role'] ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
    }
    .navbar-custom {
      background-color: #0a0547;
    }
    .card-custom {
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-4">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">Sistem Minat & Bakat</span>
    <div class="d-flex text-white">
      👤 <?= $_SESSION['username'] ?> (<?= ucfirst($_SESSION['role']) ?>)
      <a href="logout.php" class="btn btn-outline-light btn-sm ms-3">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="card card-custom p-4">
    <h3 class="mb-3">Selamat Datang, <?= $_SESSION['username'] ?>!</h3>
    <p class="mb-4">Anda login sebagai <strong><?= ucfirst($_SESSION['role']) ?></strong>.</p>

    <?php if ($_SESSION['role'] == 'admin'): ?>
      <div class="d-grid gap-3">
        <a href="siswa/index.php" class="btn btn-primary">📋 Kelola Data Siswa</a>
        <a href="minat/index.php" class="btn btn-success">🎯 Kelola Data Minat</a>
        <a href="bakat/index.php" class="btn btn-warning text-dark">💡 Kelola Data Bakat</a>
        <a href="penelusuran/index.php" class="btn btn-info">🔎 Penelusuran Minat & Bakat</a>
      </div>
    <?php else: ?>
      <a href="penelusuran/index.php" class="btn btn-outline-primary">🔍 Lihat Hasil Penelusuran Saya</a>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
