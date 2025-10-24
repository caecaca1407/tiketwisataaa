<?php
session_start();

// ===== CEK LOGIN DAN ROLE =====
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Pemesanan Tiket Taman Safari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-success">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Dashboard Admin</span>
            <div>
                <span class="text-white me-3">Halo, <?= htmlspecialchars($_SESSION['user']); ?> 👋</span>
                <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="text-center mb-4">
            <h2>Selamat Datang di Halaman Admin</h2>
            <p class="text-muted">Kelola data pemesanan dan pengguna di sini.</p>
        </div>

        <div class="row">
            <!-- CARD DATA USER -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Data Pengguna</h5>
                        <p class="card-text">Lihat dan kelola semua akun pengguna.</p>
                        <a href="users.php" class="btn btn-success">Kelola</a>
                    </div>
                </div>
            </div>

            <!-- CARD PEMESANAN -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Data Pemesanan</h5>
                        <p class="card-text">Lihat semua tiket yang telah dipesan.</p>
                        <a href="orders.php" class="btn btn-success">Lihat</a>
                    </div>
                </div>
            </div>

            <!-- CARD LAPORAN -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Laporan</h5>
                        <p class="card-text">Generate laporan penjualan tiket.</p>
                        <a href="laporan.php" class="btn btn-success">Buka</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
