<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require_once "../config/Database.php";
$db = new Database();
$conn = $db->connect();

$nama_pengunjung = $_SESSION['user'];

// Ambil tiket terakhir berdasarkan user
$query = "SELECT * FROM tickets WHERE nama_pengunjung = :nama ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bindParam(':nama', $nama_pengunjung);
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_GET['id'])) {
    $query = "SELECT * FROM tickets WHERE id = :id AND nama_pengunjung = :nama";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->bindParam(':nama', $nama_pengunjung);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    // tetap tampilkan tiket terakhir jika tidak ada ID di URL
    $query = "SELECT * FROM tickets WHERE nama_pengunjung = :nama ORDER BY id DESC LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':nama', $nama_pengunjung);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Tiket - Taman Safari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f9f4;
            font-family: 'Poppins', sans-serif;
        }
        .invoice-box {
            max-width: 700px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 15px;
            background: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        h2 {
            color: #2e7d32;
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
        }
        th {
            background: #c8e6c9;
            padding: 10px;
        }
        td {
            padding: 10px;
        }
        .footer {
            margin-top: 25px;
            text-align: center;
            color: #555;
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <h2>Invoice Pemesanan Tiket</h2>
    <table class="table table-bordered">
        <tr>
            <th>ID Tiket</th>
            <td><?= $data['id'] ?></td>
        </tr>
        <tr>
            <th>Nama Pengunjung</th>
            <td><?= htmlspecialchars($data['nama_pengunjung']) ?></td>
        </tr>
        <tr>
            <th>Tanggal Kunjungan</th>
            <td><?= htmlspecialchars($data['tanggal_kunjungan']) ?></td>
        </tr>
        <tr>
            <th>Jumlah Tiket</th>
            <td><?= htmlspecialchars($data['jumlah_tiket']) ?></td>
        </tr>
        <tr>
            <th>Total Harga</th>
            <td>Rp <?= number_format($data['total_harga'], 0, ',', '.') ?></td>
        </tr>
    </table>

    <p class="text-center mt-3">
        <strong>Terima kasih, <?= htmlspecialchars($data['nama_pengunjung']) ?>!</strong><br>
        Pemesanan Anda telah kami terima dan sedang diproses.
    </p>

    <p class="text-center text-muted small">
        Setelah transfer, kirim bukti pembayaran ke WhatsApp admin:<br>
        <strong>0812-3456-7890</strong> untuk konfirmasi dan jadwal masuk kunjungan Anda.
    </p>

    <div class="text-center mt-4">
        <a href="pesan_tiket.php" class="btn btn-success">Pesan Lagi</a>
        <a href="dashboard.php" class="btn btn-danger">Kembali</a>
    </div>

    <div class="footer">
        <small>&copy; 2025 Taman Safari Indonesia</small>
    </div>
</div>

</body>
</html>
