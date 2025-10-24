<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

require_once "../config/Database.php";
$db = new Database();
$conn = $db->connect();

$username = $_SESSION['user'];

// Ambil semua pesanan berdasarkan user login
$query = "SELECT * FROM tickets  WHERE nama_pengunjung = :nama ORDER BY id DESC";
$stmt = $conn->prepare($query);
$stmt->bindParam(':nama', $username);
$stmt->execute();
$pesanan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pesanan Saya - Taman Safari</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #f4f9f4;
    font-family: 'Poppins', sans-serif;
}
.container {
    margin-top: 60px;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
h2 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 30px;
}
.table th {
    background-color: #c8e6c9;
}
</style>
</head>
<body>

<div class="container">
    <h2>🧾 Daftar Pesanan Saya</h2>

    <?php if (count($pesanan) > 0): ?>
    <table class="table table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>ID Tiket</th>
                <th>Tanggal Kunjungan</th>
                <th>Jumlah Tiket</th>
                <th>Total Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pesanan as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_kunjungan']) ?></td>
                <td><?= htmlspecialchars($row['jumlah_tiket']) ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                <td>
                    <a href="invoice.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Lihat Invoice</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <div class="alert alert-warning text-center">Belum ada pesanan tiket.</div>
    <?php endif; ?>

    <div class="text-center mt-3">
        <a href="dashboard.php" class="btn btn-secondary">⬅ Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
