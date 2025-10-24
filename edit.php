<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once "../config/Database.php";
$db = new Database();
$conn = $db->connect();

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];

// Ambil data tiket
$stmt = $conn->prepare("SELECT * FROM tickets WHERE id = ?");
$stmt->execute([$id]);
$tiket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tiket) {
    echo "Data tidak ditemukan!";
    exit;
}

// Update data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];
    $total = $_POST['total'];

    $update = $conn->prepare("UPDATE tickets SET tanggal_kunjungan=?, jumlah_tiket=?, total_harga=? WHERE id=?");
    $update->execute([$tanggal, $jumlah, $total, $id]);

    echo "<script>alert('Data berhasil diperbarui!'); window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pemesanan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3>Edit Data Pemesanan</h3>
        <form method="POST">
            <div class="mb-3">
                <label>Tanggal Kunjungan</label>
                <input type="date" name="tanggal" value="<?= $tiket['tanggal_kunjungan']; ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Jumlah Tiket</label>
                <input type="number" name="jumlah" value="<?= $tiket['jumlah_tiket']; ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Total Harga</label>
                <input type="number" name="total" value="<?= $tiket['total_harga']; ?>" class="form-control" required>
            </div>
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>
